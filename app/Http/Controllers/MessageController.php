<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Conversation;
use App\Models\ConversationMember;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\MessageRead;
use App\Models\MessageStar;
use App\Models\UserPresence;
use App\Models\User;
use App\Models\Direction;
use App\Models\Division;
use App\Models\AuditLog;
use Carbon\Carbon;

class MessageController extends Controller
{
    /**
     * Render the main WhatsApp Web interface
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Update current user's presence to online
        UserPresence::updateOrCreate(
            ['user_id' => $user->id],
            [
                'status' => 'online',
                'last_seen_at' => now(),
            ]
        );

        $directions = Direction::where('is_active', true)->with('divisions')->get();
        $totalUnread = $user->unreadMessagesCount();

        return view('messages.index', compact('user', 'directions', 'totalUnread'));
    }

    /**
     * Get list of conversations for current user
     */
    public function getConversations(Request $request)
    {
        $user = Auth::user();
        $tab = $request->query('tab', 'inbox'); // inbox, sent, groups, archived, starred
        $search = trim($request->query('search', ''));

        $memberQuery = ConversationMember::where('user_id', $user->id)
            ->with(['conversation.lastMessage.sender', 'conversation.members.user.presence']);

        if ($tab === 'archived') {
            $memberQuery->where('is_archived', true);
        } else {
            $memberQuery->where('is_archived', false);
        }

        $members = $memberQuery->get();

        $conversationData = [];

        foreach ($members as $m) {
            $conv = $m->conversation;
            if (!$conv) continue;

            if ($tab === 'groups' && !$conv->isGroup()) {
                continue;
            }

            $displayName = $conv->getDisplayName($user);
            $displayAvatar = $conv->getDisplayAvatar($user);
            $displaySubtitle = $conv->getDisplaySubtitle($user);

            // Filter by search query if provided
            if ($search !== '') {
                if (stripos($displayName, $search) === false && stripos($displaySubtitle, $search) === false) {
                    continue;
                }
            }

            $lastMsg = $conv->lastMessage;
            $unreadCount = $conv->unreadCountForUser($user->id);

            // Other user presence for direct chats
            $otherUser = $conv->getOtherUser($user);
            $isOnline = false;
            $lastSeenText = '';

            if ($otherUser && $otherUser->presence) {
                $isOnline = $otherUser->presence->isOnline();
                if (!$isOnline && $otherUser->presence->last_seen_at) {
                    $lastSeenText = 'Vistu ikus: ' . $otherUser->presence->last_seen_at->diffForHumans();
                } elseif ($isOnline) {
                    $lastSeenText = 'Online';
                }
            }

            $conversationData[] = [
                'id' => $conv->id,
                'type' => $conv->type,
                'title' => $displayName,
                'subtitle' => $displaySubtitle,
                'avatar' => $displayAvatar,
                'is_group' => $conv->isGroup(),
                'is_pinned' => (bool)$m->is_pinned,
                'is_muted' => (bool)$m->is_muted,
                'is_archived' => (bool)$m->is_archived,
                'role' => $m->role,
                'unread_count' => $unreadCount,
                'is_online' => $isOnline,
                'last_seen' => $lastSeenText,
                'last_message' => $lastMsg ? [
                    'id' => $lastMsg->id,
                    'body' => $lastMsg->is_deleted_for_everyone ? 'Mensajen ne\'e apaga ona' : ($lastMsg->body ?: ($lastMsg->attachments()->exists() ? '📎 Arkivu anexu' : '')),
                    'sender_name' => $lastMsg->sender ? ($lastMsg->sender->id === $user->id ? 'Ita' : $lastMsg->sender->name) : '',
                    'time' => $lastMsg->created_at ? $lastMsg->created_at->format('H:i') : '',
                    'date' => $lastMsg->created_at ? ($lastMsg->created_at->isToday() ? $lastMsg->created_at->format('H:i') : $lastMsg->created_at->format('d/m/Y')) : '',
                    'status' => $lastMsg->sender_id === $user->id ? $lastMsg->getReadStatus() : null,
                ] : null,
                'last_message_at' => $conv->last_message_at ? $conv->last_message_at->toIso8601String() : $conv->created_at->toIso8601String(),
            ];
        }

        // Sort: Pinned first, then by latest message desc
        usort($conversationData, function ($a, $b) {
            if ($a['is_pinned'] !== $b['is_pinned']) {
                return $b['is_pinned'] <=> $a['is_pinned'];
            }
            return strcmp($b['last_message_at'], $a['last_message_at']);
        });

        return response()->json([
            'success' => true,
            'conversations' => $conversationData,
            'total_unread' => $user->unreadMessagesCount(),
        ]);
    }

    /**
     * Get system contacts (all institutional users grouped by Direction/Division)
     */
    public function getContacts(Request $request)
    {
        $viewer = Auth::user();
        $search = trim($request->query('search', ''));
        $directionId = $request->query('direction_id');
        $divisionId = $request->query('division_id');

        $query = User::where('id', '!=', $viewer->id)
            ->where('status', 'active')
            ->with(['direction', 'division', 'role', 'presence']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($directionId) {
            $query->where('direction_id', $directionId);
        }

        if ($divisionId) {
            $query->where('division_id', $divisionId);
        }

        $users = $query->orderBy('name')->get();

        $contacts = $users->map(function ($u) {
            $isOnline = $u->presence ? $u->presence->isOnline() : false;
            $statusText = $isOnline ? 'Online' : ($u->presence && $u->presence->last_seen_at ? 'Vistu: ' . $u->presence->last_seen_at->diffForHumans() : 'Offline');

            return [
                'id' => $u->id,
                'name' => $u->name,
                'username' => $u->username,
                'email' => $u->email,
                'role' => $u->role ? $u->role->label : 'Utilizador',
                'direction' => $u->direction ? $u->direction->name : 'Geral',
                'division' => $u->division ? $u->division->name : '',
                'avatar' => $u->avatar_url,
                'is_online' => $isOnline,
                'status_text' => $statusText,
            ];
        });

        return response()->json([
            'success' => true,
            'contacts' => $contacts,
        ]);
    }

    /**
     * Start or switch to a direct 1-on-1 chat
     */
    public function startDirectChat(Request $request)
    {
        $viewer = Auth::user();
        $targetUserId = (int)$request->input('user_id');

        if (!$targetUserId || $targetUserId === $viewer->id) {
            return response()->json(['success' => false, 'message' => 'Utilizador la válidu.'], 422);
        }

        $targetUser = User::find($targetUserId);
        if (!$targetUser) {
            return response()->json(['success' => false, 'message' => 'Utilizador la hetan.'], 404);
        }

        // Find existing direct conversation between viewer and target
        $existingConv = Conversation::where('type', 'direct')
            ->whereHas('members', function ($q) use ($viewer) {
                $q->where('user_id', $viewer->id);
            })
            ->whereHas('members', function ($q) use ($targetUserId) {
                $q->where('user_id', $targetUserId);
            })
            ->first();

        if ($existingConv) {
            return response()->json([
                'success' => true,
                'conversation_id' => $existingConv->id,
            ]);
        }

        // Create new direct conversation
        DB::beginTransaction();
        try {
            $conv = Conversation::create([
                'type' => 'direct',
                'created_by' => $viewer->id,
                'last_message_at' => now(),
            ]);

            ConversationMember::create([
                'conversation_id' => $conv->id,
                'user_id' => $viewer->id,
                'role' => 'member',
                'joined_at' => now(),
            ]);

            ConversationMember::create([
                'conversation_id' => $conv->id,
                'user_id' => $targetUserId,
                'role' => 'member',
                'joined_at' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'conversation_id' => $conv->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Falla kria konversasaun: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Create a new Group Chat
     */
    public function createGroup(Request $request)
    {
        $viewer = Auth::user();

        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'member_ids' => 'required|array|min:1',
            'member_ids.*' => 'exists:users,id',
            'direction_id' => 'nullable|exists:directions,id',
            'division_id' => 'nullable|exists:divisions,id',
            'avatar' => 'nullable|image|max:2048', // 2MB max for avatar
        ]);

        DB::beginTransaction();
        try {
            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $avatarPath = $request->file('avatar')->store('group_avatars', 'public');
            }

            $conv = Conversation::create([
                'type' => 'group',
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'avatar' => $avatarPath,
                'created_by' => $viewer->id,
                'direction_id' => $validated['direction_id'] ?? null,
                'division_id' => $validated['division_id'] ?? null,
                'last_message_at' => now(),
            ]);

            // Add creator as admin
            ConversationMember::create([
                'conversation_id' => $conv->id,
                'user_id' => $viewer->id,
                'role' => 'admin',
                'joined_at' => now(),
            ]);

            // Add selected members
            $memberIds = array_unique($validated['member_ids']);
            foreach ($memberIds as $mId) {
                if ($mId == $viewer->id) continue;
                ConversationMember::create([
                    'conversation_id' => $conv->id,
                    'user_id' => $mId,
                    'role' => 'member',
                    'joined_at' => now(),
                ]);
            }

            // Create initial system message
            $msg = Message::create([
                'conversation_id' => $conv->id,
                'sender_id' => $viewer->id,
                'body' => "{$viewer->name} kria ona grupu \"{$conv->title}\"",
                'type' => 'system',
            ]);

            $conv->update(['last_message_id' => $msg->id]);

            AuditLog::create([
                'table_name' => 'conversations',
                'record_id' => $conv->id,
                'action' => 'CREATE',
                'column_name' => 'title',
                'old_value' => null,
                'new_value' => $conv->title,
                'reason' => 'Kria grupu mensajen internu foun',
                'ip_address' => $request->ip(),
                'user_id' => $viewer->id,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'conversation_id' => $conv->id,
                'message' => 'Grupu konsege kria ho susesu!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Erru: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get messages for a conversation
     */
    public function getMessages(Request $request, $conversationId)
    {
        $viewer = Auth::user();
        $conversation = Conversation::with(['members.user'])->findOrFail($conversationId);

        // Security check: Must be a member
        $membership = $conversation->members()->where('user_id', $viewer->id)->first();
        if (!$membership) {
            return response()->json(['success' => false, 'message' => 'La iha autorizasaun ba konversasaun ne\'e.'], 403);
        }

        // Fetch messages with relations
        $messages = Message::where('conversation_id', $conversationId)
            ->with([
                'sender.role',
                'attachments',
                'parent.sender',
                'forwardedFrom.sender',
                'reads',
                'stars' => function ($q) use ($viewer) {
                    $q->where('user_id', $viewer->id);
                }
            ])
            ->orderBy('id', 'asc')
            ->limit(200)
            ->get();

        // Mark unread messages as read
        $lastMessage = $messages->last();
        if ($lastMessage && $lastMessage->id > ($membership->last_read_message_id ?? 0)) {
            $membership->update([
                'last_read_message_id' => $lastMessage->id,
                'last_read_at' => now(),
            ]);

            // Add read receipt records
            foreach ($messages as $msg) {
                if ($msg->sender_id !== $viewer->id) {
                    MessageRead::firstOrCreate([
                        'message_id' => $msg->id,
                        'user_id' => $viewer->id,
                    ], [
                        'read_at' => now(),
                    ]);
                }
            }
        }

        $formattedMessages = $messages->map(function ($m) use ($viewer) {
            $isMine = $m->sender_id === $viewer->id;
            return [
                'id' => $m->id,
                'conversation_id' => $m->conversation_id,
                'sender_id' => $m->sender_id,
                'sender_name' => $m->sender ? $m->sender->name : 'Sistema',
                'sender_avatar' => $m->sender ? $m->sender->avatar_url : asset('assets/img/default-avatar.svg'),
                'is_mine' => $isMine,
                'type' => $m->type,
                'body' => $m->is_deleted_for_everyone ? 'Mensajen ne\'e apaga ona' : $m->body,
                'is_edited' => (bool)$m->is_edited,
                'is_deleted' => (bool)$m->is_deleted_for_everyone,
                'is_starred' => $m->stars->isNotEmpty(),
                'status' => $isMine ? $m->getReadStatus() : null,
                'time' => $m->created_at->format('H:i'),
                'date' => $m->created_at->format('d/m/Y'),
                'is_today' => $m->created_at->isToday(),
                'parent' => $m->parent ? [
                    'id' => $m->parent->id,
                    'sender_name' => $m->parent->sender ? ($m->parent->sender->id === $viewer->id ? 'Ita' : $m->parent->sender->name) : 'Sistema',
                    'body' => $m->parent->body ?: ($m->parent->attachments()->exists() ? '📎 Arkivu anexu' : ''),
                ] : null,
                'attachments' => $m->attachments->map(function ($att) {
                    return [
                        'id' => $att->id,
                        'file_name' => $att->file_name,
                        'file_type' => $att->file_type,
                        'file_size' => $att->formatted_size,
                        'file_extension' => $att->file_extension,
                        'is_image' => $att->isImage(),
                        'is_pdf' => $att->isPdf(),
                        'icon' => $att->getFileIcon(),
                        'download_url' => $att->getDownloadUrl(),
                        'preview_url' => $att->getPreviewUrl(),
                    ];
                }),
            ];
        });

        // Other party information
        $otherUser = $conversation->getOtherUser($viewer);
        $headerData = [
            'id' => $conversation->id,
            'title' => $conversation->getDisplayName($viewer),
            'subtitle' => $conversation->getDisplaySubtitle($viewer),
            'avatar' => $conversation->getDisplayAvatar($viewer),
            'is_group' => $conversation->isGroup(),
            'description' => $conversation->description,
            'is_online' => $otherUser && $otherUser->presence ? $otherUser->presence->isOnline() : false,
            'is_typing' => $otherUser && $otherUser->presence ? $otherUser->presence->isTypingIn($conversation->id) : false,
            'members' => $conversation->isGroup() ? $conversation->members->map(function ($mem) {
                return [
                    'id' => $mem->user->id,
                    'name' => $mem->user->name,
                    'role' => $mem->role,
                    'avatar' => $mem->user->avatar_url,
                    'is_online' => $mem->user->presence ? $mem->user->presence->isOnline() : false,
                ];
            }) : [],
        ];

        return response()->json([
            'success' => true,
            'header' => $headerData,
            'messages' => $formattedMessages,
        ]);
    }

    /**
     * Send a new message (text and/or file attachments up to 10MB)
     */
    public function sendMessage(Request $request, $conversationId)
    {
        $viewer = Auth::user();
        $conversation = Conversation::findOrFail($conversationId);

        // Security check: Must be a member
        $membership = $conversation->members()->where('user_id', $viewer->id)->first();
        if (!$membership) {
            return response()->json(['success' => false, 'message' => 'Aksesu la autoriza.'], 403);
        }

        $validated = $request->validate([
            'body' => 'nullable|string|max:5000',
            'parent_id' => 'nullable|exists:messages,id',
            'forwarded_from_id' => 'nullable|exists:messages,id',
            'attachment' => 'nullable|file|max:10240', // 10MB max limit strictly enforced
        ], [
            'attachment.max' => 'Arkivu labele liu 10MB.',
        ]);

        if (empty($validated['body']) && !$request->hasFile('attachment')) {
            return response()->json(['success' => false, 'message' => 'Favor hatama mensajen ka anexa arkivu.'], 422);
        }

        DB::beginTransaction();
        try {
            $msgType = $request->hasFile('attachment') ? 'file' : 'text';

            if ($request->hasFile('attachment')) {
                $ext = strtolower($request->file('attachment')->getClientOriginalExtension());
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                    $msgType = 'image';
                }
            }

            $message = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $viewer->id,
                'parent_id' => $validated['parent_id'] ?? null,
                'forwarded_from_id' => $validated['forwarded_from_id'] ?? null,
                'body' => $validated['body'] ?? null,
                'type' => $msgType,
            ]);

            // Handle file attachment
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $originalName = $file->getClientOriginalName();
                $extension = strtolower($file->getClientOriginalExtension());
                $mimeType = $file->getMimeType();
                $size = $file->getSize();

                // Store securely in storage/app/public/message_attachments
                $storedPath = $file->store('message_attachments', 'public');

                MessageAttachment::create([
                    'message_id' => $message->id,
                    'file_name' => $originalName,
                    'file_path' => $storedPath,
                    'file_type' => $mimeType,
                    'file_size' => $size,
                    'file_extension' => $extension,
                ]);
            }

            // Update conversation recency
            $conversation->update([
                'last_message_at' => now(),
                'last_message_id' => $message->id,
            ]);

            // Mark for sender as read immediately
            $membership->update([
                'last_read_message_id' => $message->id,
                'last_read_at' => now(),
            ]);

            // Update sender presence
            UserPresence::updateOrCreate(
                ['user_id' => $viewer->id],
                [
                    'status' => 'online',
                    'last_seen_at' => now(),
                    'is_typing_in_conversation_id' => null,
                    'typing_until' => null,
                ]
            );

            DB::commit();

            // Load relations for response
            $message->load(['sender', 'attachments', 'parent.sender']);

            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->id,
                    'conversation_id' => $message->conversation_id,
                    'sender_id' => $message->sender_id,
                    'sender_name' => $message->sender->name,
                    'sender_avatar' => $message->sender->avatar_url,
                    'is_mine' => true,
                    'type' => $message->type,
                    'body' => $message->body,
                    'is_edited' => false,
                    'is_deleted' => false,
                    'is_starred' => false,
                    'status' => 'sent',
                    'time' => $message->created_at->format('H:i'),
                    'date' => $message->created_at->format('d/m/Y'),
                    'is_today' => true,
                    'parent' => $message->parent ? [
                        'id' => $message->parent->id,
                        'sender_name' => $message->parent->sender ? ($message->parent->sender->id === $viewer->id ? 'Ita' : $message->parent->sender->name) : '',
                        'body' => $message->parent->body,
                    ] : null,
                    'attachments' => $message->attachments->map(function ($att) {
                        return [
                            'id' => $att->id,
                            'file_name' => $att->file_name,
                            'file_type' => $att->file_type,
                            'file_size' => $att->formatted_size,
                            'file_extension' => $att->file_extension,
                            'is_image' => $att->isImage(),
                            'is_pdf' => $att->isPdf(),
                            'icon' => $att->getFileIcon(),
                            'download_url' => $att->getDownloadUrl(),
                            'preview_url' => $att->getPreviewUrl(),
                        ];
                    }),
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Falla haruka mensajen: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Download attachment securely with permission check
     */
    public function downloadAttachment($attachmentId)
    {
        $viewer = Auth::user();
        $attachment = MessageAttachment::with('message.conversation.members')->findOrFail($attachmentId);

        // Security check: Must be member of conversation
        $isMember = $attachment->message->conversation->members->contains('user_id', $viewer->id);
        if (!$isMember) {
            abort(403, 'Aksesu arkivu la autoriza.');
        }

        $filePath = storage_path('app/public/' . $attachment->file_path);
        if (!file_exists($filePath)) {
            abort(404, 'Arkivu la hetan iha servidor.');
        }

        $attachment->increment('download_count');

        return response()->download($filePath, $attachment->file_name);
    }

    /**
     * Preview attachment (image or PDF) inline
     */
    public function previewAttachment($attachmentId)
    {
        $viewer = Auth::user();
        $attachment = MessageAttachment::with('message.conversation.members')->findOrFail($attachmentId);

        // Security check: Must be member of conversation
        $isMember = $attachment->message->conversation->members->contains('user_id', $viewer->id);
        if (!$isMember) {
            abort(403, 'Aksesu preview la autoriza.');
        }

        $filePath = storage_path('app/public/' . $attachment->file_path);
        if (!file_exists($filePath)) {
            abort(404, 'Arkivu la hetan.');
        }

        return response()->file($filePath);
    }

    /**
     * Toggle Star (Favoritu) on a message
     */
    public function toggleStarMessage($messageId)
    {
        $viewer = Auth::user();
        $message = Message::with('conversation.members')->findOrFail($messageId);

        if (!$message->conversation->members->contains('user_id', $viewer->id)) {
            return response()->json(['success' => false, 'message' => 'La iha autorizasaun.'], 403);
        }

        $existing = MessageStar::where('message_id', $messageId)
            ->where('user_id', $viewer->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['success' => true, 'is_starred' => false]);
        } else {
            MessageStar::create([
                'message_id' => $messageId,
                'user_id' => $viewer->id,
            ]);
            return response()->json(['success' => true, 'is_starred' => true]);
        }
    }

    /**
     * Edit own message
     */
    public function editMessage(Request $request, $messageId)
    {
        $viewer = Auth::user();
        $message = Message::findOrFail($messageId);

        if ($message->sender_id !== $viewer->id) {
            return response()->json(['success' => false, 'message' => 'Ita bele edita de\'it mensajen rasik.'], 403);
        }

        if ($message->is_deleted_for_everyone) {
            return response()->json(['success' => false, 'message' => 'Mensajen ne\'e apaga ona.'], 422);
        }

        $validated = $request->validate([
            'body' => 'required|string|max:5000',
        ]);

        $message->update([
            'body' => $validated['body'],
            'is_edited' => true,
        ]);

        return response()->json([
            'success' => true,
            'body' => $message->body,
            'is_edited' => true,
        ]);
    }

    /**
     * Delete message (for everyone or for me)
     */
    public function deleteMessage(Request $request, $messageId)
    {
        $viewer = Auth::user();
        $message = Message::with('conversation.members')->findOrFail($messageId);

        $isSender = $message->sender_id === $viewer->id;
        $isAdmin = $viewer->isAdmin() || $message->conversation->members()->where('user_id', $viewer->id)->where('role', 'admin')->exists();

        if (!$isSender && !$isAdmin) {
            return response()->json(['success' => false, 'message' => 'Ita la iha autorizasaun atu apaga mensajen ne\'e.'], 403);
        }

        $message->update([
            'is_deleted_for_everyone' => true,
            'deleted_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mensajen konsege apaga ona.',
        ]);
    }

    /**
     * Heartbeat & Typing Status update
     */
    public function heartbeat(Request $request)
    {
        $viewer = Auth::user();
        $convId = $request->input('conversation_id');
        $isTyping = $request->boolean('is_typing');

        UserPresence::updateOrCreate(
            ['user_id' => $viewer->id],
            [
                'status' => 'online',
                'last_seen_at' => now(),
                'is_typing_in_conversation_id' => $isTyping ? $convId : null,
                'typing_until' => $isTyping ? now()->addSeconds(5) : null,
            ]
        );

        return response()->json([
            'success' => true,
            'total_unread' => $viewer->unreadMessagesCount(),
        ]);
    }

    /**
     * High-speed Polling / Real-time Sync Updates
     */
    public function syncUpdates(Request $request)
    {
        $viewer = Auth::user();
        $activeConvId = (int)$request->input('active_conversation_id', 0);
        $lastMsgId = (int)$request->input('last_message_id', 0);

        // Keep presence alive
        UserPresence::updateOrCreate(
            ['user_id' => $viewer->id],
            [
                'status' => 'online',
                'last_seen_at' => now(),
            ]
        );

        $newMessages = [];
        $isOtherTyping = false;
        $otherStatusText = '';

        if ($activeConvId > 0) {
            $conversation = Conversation::find($activeConvId);
            if ($conversation && $conversation->members()->where('user_id', $viewer->id)->exists()) {
                // Check if any new message arrived
                $rawNew = Message::where('conversation_id', $activeConvId)
                    ->where('id', '>', $lastMsgId)
                    ->with(['sender', 'attachments', 'parent.sender', 'reads'])
                    ->orderBy('id', 'asc')
                    ->get();

                if ($rawNew->isNotEmpty()) {
                    // Mark as read immediately
                    $membership = $conversation->members()->where('user_id', $viewer->id)->first();
                    if ($membership) {
                        $membership->update([
                            'last_read_message_id' => $rawNew->last()->id,
                            'last_read_at' => now(),
                        ]);

                        foreach ($rawNew as $m) {
                            if ($m->sender_id !== $viewer->id) {
                                MessageRead::firstOrCreate([
                                    'message_id' => $m->id,
                                    'user_id' => $viewer->id,
                                ], ['read_at' => now()]);
                            }
                        }
                    }

                    $newMessages = $rawNew->map(function ($m) use ($viewer) {
                        $isMine = $m->sender_id === $viewer->id;
                        return [
                            'id' => $m->id,
                            'conversation_id' => $m->conversation_id,
                            'sender_id' => $m->sender_id,
                            'sender_name' => $m->sender ? $m->sender->name : 'Sistema',
                            'sender_avatar' => $m->sender ? $m->sender->avatar_url : asset('assets/img/default-avatar.svg'),
                            'is_mine' => $isMine,
                            'type' => $m->type,
                            'body' => $m->is_deleted_for_everyone ? 'Mensajen ne\'e apaga ona' : $m->body,
                            'is_edited' => (bool)$m->is_edited,
                            'is_deleted' => (bool)$m->is_deleted_for_everyone,
                            'status' => $isMine ? $m->getReadStatus() : null,
                            'time' => $m->created_at->format('H:i'),
                            'date' => $m->created_at->format('d/m/Y'),
                            'is_today' => $m->created_at->isToday(),
                            'parent' => $m->parent ? [
                                'id' => $m->parent->id,
                                'sender_name' => $m->parent->sender ? ($m->parent->sender->id === $viewer->id ? 'Ita' : $m->parent->sender->name) : '',
                                'body' => $m->parent->body,
                            ] : null,
                            'attachments' => $m->attachments->map(function ($att) {
                                return [
                                    'id' => $att->id,
                                    'file_name' => $att->file_name,
                                    'file_size' => $att->formatted_size,
                                    'file_extension' => $att->file_extension,
                                    'is_image' => $att->isImage(),
                                    'is_pdf' => $att->isPdf(),
                                    'icon' => $att->getFileIcon(),
                                    'download_url' => $att->getDownloadUrl(),
                                    'preview_url' => $att->getPreviewUrl(),
                                ];
                            }),
                        ];
                    });
                }

                // Check other user typing in this conversation
                $typingUser = UserPresence::where('is_typing_in_conversation_id', $activeConvId)
                    ->where('user_id', '!=', $viewer->id)
                    ->where('typing_until', '>=', now())
                    ->with('user')
                    ->first();

                if ($typingUser && $typingUser->user) {
                    $isOtherTyping = true;
                    $otherStatusText = $conversation->isGroup() ? "{$typingUser->user->name} hakerek daudaun..." : "hakerek daudaun...";
                } else {
                    $otherUser = $conversation->getOtherUser($viewer);
                    if ($otherUser && $otherUser->presence) {
                        $isOnline = $otherUser->presence->isOnline();
                        $otherStatusText = $isOnline ? 'Online' : ($otherUser->presence->last_seen_at ? 'Vistu ikus: ' . $otherUser->presence->last_seen_at->diffForHumans() : 'Offline');
                    }
                }
            }
        }

        return response()->json([
            'success' => true,
            'new_messages' => $newMessages,
            'is_typing' => $isOtherTyping,
            'status_text' => $otherStatusText,
            'total_unread' => $viewer->unreadMessagesCount(),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Notice;
use App\Models\NoticeCategory;
use App\Models\NoticeAttachment;
use App\Models\NoticeRead;
use App\Models\Direction;
use App\Models\Division;
use App\Models\AuditLog;

class NoticeController extends Controller
{
    /**
     * Display full Notice Board listing
     */
    public function index(Request $request)
    {
        $viewer = Auth::user();
        $tab = $request->query('tab', 'active'); // active, all, expired, draft
        $search = trim($request->query('search', ''));
        $categoryId = $request->query('category_id');
        $importance = $request->query('importance');
        $directionId = $request->query('direction_id');

        $query = Notice::with(['category', 'author', 'direction', 'attachments', 'reads' => function ($q) use ($viewer) {
            $q->where('user_id', $viewer->id);
        }]);

        // Filter by tab
        $today = now()->toDateString();
        if ($tab === 'active') {
            $query->where('status', 'published')
                  ->where(function ($q) use ($today) {
                      $q->whereNull('valid_until')->orWhere('valid_until', '>=', $today);
                  });
        } elseif ($tab === 'expired') {
            $query->where('status', 'published')
                  ->whereNotNull('valid_until')
                  ->where('valid_until', '<', $today);
        } elseif ($tab === 'draft') {
            if (!$viewer->isAdmin()) {
                abort(403, 'Aksesu la autoriza ba rascunhu.');
            }
            $query->where('status', 'draft');
        } else { // 'all'
            if (!$viewer->isAdmin()) {
                $query->where('status', 'published');
            }
        }

        // Search filter
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%")
                  ->orWhere('author_name', 'like', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($importance) {
            $query->where('importance', $importance);
        }

        if ($directionId) {
            $query->where('direction_id', $directionId);
        }

        // Sorting: Pinned first, importance order, then published_at desc
        $notices = $query->orderBy('is_pinned', 'desc')
            ->orderByRaw("FIELD(importance, 'critical', 'urgent', 'important', 'normal')")
            ->orderBy('published_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        $categories = NoticeCategory::where('is_active', true)->get();
        $directions = Direction::where('is_active', true)->get();

        // Statistics
        $totalActive = Notice::active()->count();
        $totalCritical = Notice::active()->whereIn('importance', ['critical', 'urgent'])->count();
        $totalExpiringSoon = Notice::active()->whereNotNull('valid_until')
            ->where('valid_until', '<=', now()->addDays(3)->toDateString())
            ->count();
        $totalDrafts = $viewer->isAdmin() ? Notice::where('status', 'draft')->count() : 0;

        return view('notices.index', compact(
            'notices',
            'categories',
            'directions',
            'tab',
            'totalActive',
            'totalCritical',
            'totalExpiringSoon',
            'totalDrafts'
        ));
    }

    /**
     * Show detail of a notice (Web view & AJAX modal)
     */
    public function show(Request $request, $id)
    {
        $viewer = Auth::user();
        $notice = Notice::with(['category', 'author', 'direction', 'division', 'attachments'])->findOrFail($id);

        // Security check for draft
        if ($notice->status === 'draft' && !$viewer->isAdmin()) {
            abort(403, 'Informasaun ida-ne\'e sei iha faze rascunhu.');
        }

        // Increment views count and mark as read
        $notice->increment('views_count');
        NoticeRead::firstOrCreate([
            'notice_id' => $notice->id,
            'user_id' => $viewer->id,
        ], [
            'read_at' => now(),
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'notice' => [
                    'id' => $notice->id,
                    'title' => $notice->title,
                    'category_name' => $notice->category ? $notice->category->name : 'Geral',
                    'category_icon' => $notice->category ? $notice->category->icon : 'bi-info-circle',
                    'category_color' => $notice->category ? $notice->category->color : 'primary',
                    'author_name' => $notice->author_name,
                    'author_department' => $notice->author_department ?: ($notice->direction ? $notice->direction->name : 'Administrasaun DGFO'),
                    'importance' => $notice->getImportanceBadge(),
                    'published_at' => $notice->published_at ? $notice->published_at->format('d/m/Y H:i') : $notice->created_at->format('d/m/Y H:i'),
                    'valid_until' => $notice->valid_until ? $notice->valid_until->format('d/m/Y') : 'Sem Limite',
                    'is_expired' => $notice->isExpired(),
                    'is_new' => $notice->isNew(),
                    'summary' => $notice->summary,
                    'content' => nl2br(e($notice->content)),
                    'image_url' => $notice->image_url,
                    'views_count' => $notice->views_count,
                    'attachments' => $notice->attachments->map(function ($att) {
                        return [
                            'id' => $att->id,
                            'name' => $att->file_name,
                            'size' => $att->formatted_size,
                            'extension' => strtoupper($att->file_extension),
                            'icon' => $att->getFileIcon(),
                            'is_image' => $att->isImage(),
                            'is_pdf' => $att->isPdf(),
                            'download_url' => $att->getDownloadUrl(),
                            'preview_url' => $att->getPreviewUrl(),
                        ];
                    }),
                ]
            ]);
        }

        return view('notices.show', compact('notice'));
    }

    /**
     * Show create form (Admin only)
     */
    public function create()
    {
        $viewer = Auth::user();
        if (!$viewer->isAdmin()) {
            abort(403, 'Apenas Administrador mak bele kria informasaun foun.');
        }

        $categories = NoticeCategory::where('is_active', true)->get();
        $directions = Direction::where('is_active', true)->get();
        $divisions = Division::where('is_active', true)->get();

        return view('notices.create', compact('categories', 'directions', 'divisions'));
    }

    /**
     * Store newly created notice (Admin only)
     */
    public function store(Request $request)
    {
        $viewer = Auth::user();
        if (!$viewer->isAdmin()) {
            abort(403, 'Aksesu la autoriza.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:notice_categories,id',
            'direction_id' => 'nullable|exists:directions,id',
            'division_id' => 'nullable|exists:divisions,id',
            'author_name' => 'required|string|max:255',
            'author_department' => 'nullable|string|max:255',
            'summary' => 'nullable|string|max:500',
            'content' => 'required|string',
            'importance' => 'required|in:normal,important,urgent,critical',
            'status' => 'required|in:draft,published,archived',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'is_pinned' => 'nullable|boolean',
            'image' => 'nullable|image|max:5120', // 5MB max for banner image
            'attachments.*' => 'nullable|file|max:10240', // 10MB max per attachment
        ], [
            'title.required' => 'Favor hatama títulu informasaun.',
            'category_id.required' => 'Favor hili kategoria informasaun.',
            'content.required' => 'Favor hakerek konteúdu informasaun.',
            'attachments.*.max' => 'Arkivu labele liu 10MB.',
            'valid_until.after_or_equal' => 'Data remata tenke depois ka hanesan ho data hahú.',
        ]);

        DB::beginTransaction();
        try {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('notice_images', 'public');
            }

            $publishedAt = $validated['status'] === 'published' ? now() : null;

            $notice = Notice::create([
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']) . '-' . time(),
                'category_id' => $validated['category_id'],
                'user_id' => $viewer->id,
                'direction_id' => $validated['direction_id'] ?? null,
                'division_id' => $validated['division_id'] ?? null,
                'author_name' => $validated['author_name'],
                'author_department' => $validated['author_department'] ?? ($viewer->direction ? $viewer->direction->name : 'DGFO'),
                'summary' => $validated['summary'] ?? Str::limit(strip_tags($validated['content']), 180),
                'content' => $validated['content'],
                'importance' => $validated['importance'],
                'status' => $validated['status'],
                'published_at' => $publishedAt,
                'valid_from' => $validated['valid_from'] ?? now()->toDateString(),
                'valid_until' => $validated['valid_until'] ?? null,
                'image_path' => $imagePath,
                'is_pinned' => $request->boolean('is_pinned'),
            ]);

            // Save attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $stored = $file->store('notice_attachments', 'public');
                    NoticeAttachment::create([
                        'notice_id' => $notice->id,
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $stored,
                        'file_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                        'file_extension' => strtolower($file->getClientOriginalExtension()),
                    ]);
                }
            }

            AuditLog::create([
                'table_name' => 'notices',
                'record_id' => $notice->id,
                'action' => 'CREATE',
                'column_name' => 'title',
                'old_value' => null,
                'new_value' => $notice->title,
                'reason' => 'Publika informasaun foun iha Quadro Digital',
                'ip_address' => $request->ip(),
                'user_id' => $viewer->id,
            ]);

            DB::commit();

            return redirect()->route('notices.index')->with('success', 'Informasaun konsege publika ho susesu!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Erru publika informasaun: ' . $e->getMessage());
        }
    }

    /**
     * Show edit form (Admin only)
     */
    public function edit($id)
    {
        $viewer = Auth::user();
        if (!$viewer->isAdmin()) {
            abort(403, 'Aksesu la autoriza.');
        }

        $notice = Notice::with('attachments')->findOrFail($id);
        $categories = NoticeCategory::where('is_active', true)->get();
        $directions = Direction::where('is_active', true)->get();
        $divisions = Division::where('is_active', true)->get();

        return view('notices.edit', compact('notice', 'categories', 'directions', 'divisions'));
    }

    /**
     * Update notice (Admin only)
     */
    public function update(Request $request, $id)
    {
        $viewer = Auth::user();
        if (!$viewer->isAdmin()) {
            abort(403, 'Aksesu la autoriza.');
        }

        $notice = Notice::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:notice_categories,id',
            'direction_id' => 'nullable|exists:directions,id',
            'division_id' => 'nullable|exists:divisions,id',
            'author_name' => 'required|string|max:255',
            'author_department' => 'nullable|string|max:255',
            'summary' => 'nullable|string|max:500',
            'content' => 'required|string',
            'importance' => 'required|in:normal,important,urgent,critical',
            'status' => 'required|in:draft,published,archived',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'is_pinned' => 'nullable|boolean',
            'image' => 'nullable|image|max:5120',
            'attachments.*' => 'nullable|file|max:10240',
        ]);

        DB::beginTransaction();
        try {
            if ($request->hasFile('image')) {
                $validated['image_path'] = $request->file('image')->store('notice_images', 'public');
            }

            if ($validated['status'] === 'published' && !$notice->published_at) {
                $validated['published_at'] = now();
            }

            $validated['is_pinned'] = $request->boolean('is_pinned');
            $validated['summary'] = $validated['summary'] ?? Str::limit(strip_tags($validated['content']), 180);

            $notice->update($validated);

            // Add new attachments if uploaded
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $stored = $file->store('notice_attachments', 'public');
                    NoticeAttachment::create([
                        'notice_id' => $notice->id,
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $stored,
                        'file_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                        'file_extension' => strtolower($file->getClientOriginalExtension()),
                    ]);
                }
            }

            AuditLog::create([
                'table_name' => 'notices',
                'record_id' => $notice->id,
                'action' => 'UPDATE',
                'column_name' => 'title',
                'old_value' => $notice->getOriginal('title'),
                'new_value' => $notice->title,
                'reason' => 'Atualiza informasaun iha Quadro Digital',
                'ip_address' => $request->ip(),
                'user_id' => $viewer->id,
            ]);

            DB::commit();

            return redirect()->route('notices.index')->with('success', 'Informasaun konsege atualiza ho susesu!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Erru atualiza: ' . $e->getMessage());
        }
    }

    /**
     * Delete notice (Admin only)
     */
    public function destroy(Request $request, $id)
    {
        $viewer = Auth::user();
        if (!$viewer->isAdmin()) {
            abort(403, 'Aksesu la autoriza.');
        }

        $notice = Notice::findOrFail($id);

        AuditLog::create([
            'table_name' => 'notices',
            'record_id' => $notice->id,
            'action' => 'DELETE',
            'column_name' => 'all',
            'old_value' => $notice->title,
            'new_value' => null,
            'reason' => 'Hamoos informasaun husi Quadro Digital',
            'ip_address' => $request->ip(),
            'user_id' => $viewer->id,
        ]);

        $notice->delete();

        return redirect()->route('notices.index')->with('success', 'Informasaun konsege hamoos ona!');
    }

    /**
     * Download attachment
     */
    public function downloadAttachment($attachmentId)
    {
        $attachment = NoticeAttachment::with('notice')->findOrFail($attachmentId);

        $filePath = storage_path('app/public/' . $attachment->file_path);
        if (!file_exists($filePath)) {
            abort(404, 'Arkivu la hetan iha servidor.');
        }

        $attachment->increment('download_count');

        return response()->download($filePath, $attachment->file_name);
    }

    /**
     * Preview attachment (image or PDF)
     */
    public function previewAttachment($attachmentId)
    {
        $attachment = NoticeAttachment::findOrFail($attachmentId);

        $filePath = storage_path('app/public/' . $attachment->file_path);
        if (!file_exists($filePath)) {
            abort(404, 'Arkivu la hetan.');
        }

        return response()->file($filePath);
    }
}

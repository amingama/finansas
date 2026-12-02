<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'parent_id',
        'forwarded_from_id',
        'body',
        'type',
        'is_edited',
        'is_deleted_for_everyone',
        'deleted_at',
    ];

    protected $casts = [
        'is_edited' => 'boolean',
        'is_deleted_for_everyone' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function parent()
    {
        return $this->belongsTo(Message::class, 'parent_id');
    }

    public function forwardedFrom()
    {
        return $this->belongsTo(Message::class, 'forwarded_from_id');
    }

    public function attachments()
    {
        return $this->hasMany(MessageAttachment::class);
    }

    public function reads()
    {
        return $this->hasMany(MessageRead::class);
    }

    public function stars()
    {
        return $this->hasMany(MessageStar::class);
    }

    public function isReadBy(int $userId): bool
    {
        return $this->reads()->where('user_id', $userId)->exists();
    }

    public function isStarredBy(int $userId): bool
    {
        return $this->stars()->where('user_id', $userId)->exists();
    }

    public function getReadStatus(): string
    {
        // For 1-on-1:
        // if reads exists for other user -> 'read' (double blue tick)
        // if delivered -> 'delivered' (double grey tick)
        // default -> 'sent' (single grey tick)
        $conversation = $this->conversation;
        if (!$conversation) return 'sent';

        $totalMembers = $conversation->members()->count();
        $otherMembersCount = max(1, $totalMembers - 1);
        $readCount = $this->reads()->where('user_id', '!=', $this->sender_id)->count();

        if ($readCount >= $otherMembersCount) {
            return 'read'; // double blue ticks
        } elseif ($readCount > 0) {
            return 'delivered'; // double grey ticks
        }
        return 'sent'; // single grey tick
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPresence extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'last_seen_at',
        'is_typing_in_conversation_id',
        'typing_until',
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
        'typing_until' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isOnline(): bool
    {
        if ($this->status === 'offline') {
            return false;
        }
        return $this->last_seen_at && $this->last_seen_at->greaterThanOrEqualTo(now()->subMinutes(3));
    }

    public function isTypingIn(int $conversationId): bool
    {
        return $this->is_typing_in_conversation_id == $conversationId &&
               $this->typing_until &&
               $this->typing_until->greaterThanOrEqualTo(now());
    }
}

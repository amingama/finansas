<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'description',
        'avatar',
        'created_by',
        'direction_id',
        'division_id',
        'last_message_at',
        'last_message_id',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function direction()
    {
        return $this->belongsTo(Direction::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function members()
    {
        return $this->hasMany(ConversationMember::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'conversation_members')
                    ->withPivot(['role', 'is_muted', 'is_pinned', 'is_archived', 'last_read_message_id', 'last_read_at'])
                    ->withTimestamps();
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function lastMessage()
    {
        return $this->belongsTo(Message::class, 'last_message_id');
    }

    public function isGroup(): bool
    {
        return $this->type === 'group';
    }

    public function getOtherUser(User $viewer): ?User
    {
        if ($this->isGroup()) {
            return null;
        }
        return $this->users()->where('users.id', '!=', $viewer->id)->first();
    }

    public function getDisplayName(User $viewer): string
    {
        if ($this->isGroup()) {
            return $this->title ?? 'Grupu Mensajen';
        }
        $other = $this->getOtherUser($viewer);
        return $other ? $other->name : 'Utilizador';
    }

    public function getDisplayAvatar(User $viewer): string
    {
        if ($this->isGroup()) {
            if ($this->avatar && file_exists(public_path('storage/' . $this->avatar))) {
                return asset('storage/' . $this->avatar);
            }
            return asset('assets/img/group-avatar.svg');
        }
        $other = $this->getOtherUser($viewer);
        return $other ? $other->avatar_url : asset('assets/img/default-avatar.svg');
    }

    public function getDisplaySubtitle(User $viewer): string
    {
        if ($this->isGroup()) {
            $count = $this->members()->count();
            return "{$count} membru";
        }
        $other = $this->getOtherUser($viewer);
        if (!$other) return '';

        $dir = $other->direction ? $other->direction->name : '';
        $role = $other->role ? $other->role->label : '';
        return $dir ? "{$dir} • {$role}" : $role;
    }

    public function unreadCountForUser(int $userId): int
    {
        $member = $this->members()->where('user_id', $userId)->first();
        if (!$member) return 0;

        $lastReadId = $member->last_read_message_id ?? 0;
        return $this->messages()
            ->where('id', '>', $lastReadId)
            ->where('sender_id', '!=', $userId)
            ->whereNull('deleted_at')
            ->count();
    }
}

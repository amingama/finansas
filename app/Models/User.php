<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role_id',
        'direction_id',
        'division_id',
        'phone',
        'avatar',
        'status',
    ];

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            if (file_exists(public_path('storage/' . $this->avatar)) || file_exists(storage_path('app/public/' . $this->avatar))) {
                return asset('storage/' . $this->avatar);
            }
            if (file_exists(public_path($this->avatar))) {
                return asset($this->avatar);
            }
        }
        return asset('assets/img/default-avatar.svg');
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function direction()
    {
        return $this->belongsTo(Direction::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role && $this->role->name === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return $this->role && in_array($this->role->name, ['superadmin', 'admin']);
    }

    public function isUser(): bool
    {
        return $this->role && $this->role->name === 'user';
    }

    public function hasRole(string|array $roles): bool
    {
        if (!$this->role) return false;
        if (is_array($roles)) {
            return in_array($this->role->name, $roles);
        }
        return $this->role->name === $roles;
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isSuperAdmin()) return true;
        if (!$this->role) return false;
        return $this->role->permissions()->where('name', $permission)->exists();
    }

    public function presence()
    {
        return $this->hasOne(UserPresence::class);
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_members')
                    ->withPivot(['role', 'is_muted', 'is_pinned', 'is_archived', 'last_read_message_id', 'last_read_at'])
                    ->withTimestamps();
    }

    public function isOnline(): bool
    {
        return $this->presence && $this->presence->isOnline();
    }

    public function unreadMessagesCount(): int
    {
        $conversationIds = ConversationMember::where('user_id', $this->id)->pluck('conversation_id');
        if ($conversationIds->isEmpty()) return 0;

        $members = ConversationMember::where('user_id', $this->id)->get()->keyBy('conversation_id');
        $unread = 0;

        foreach ($members as $convId => $member) {
            $lastReadId = $member->last_read_message_id ?? 0;
            $count = Message::where('conversation_id', $convId)
                ->where('id', '>', $lastReadId)
                ->where('sender_id', '!=', $this->id)
                ->whereNull('deleted_at')
                ->count();
            $unread += $count;
        }

        return $unread;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Notice extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'user_id',
        'direction_id',
        'division_id',
        'author_name',
        'author_department',
        'summary',
        'content',
        'importance',
        'status',
        'published_at',
        'valid_from',
        'valid_until',
        'image_path',
        'views_count',
        'is_pinned',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'is_pinned' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(NoticeCategory::class, 'category_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function direction()
    {
        return $this->belongsTo(Direction::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function attachments()
    {
        return $this->hasMany(NoticeAttachment::class);
    }

    public function reads()
    {
        return $this->hasMany(NoticeRead::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeActive($query)
    {
        $today = now()->toDateString();
        return $query->where('status', 'published')
            ->where(function ($q) use ($today) {
                $q->whereNull('valid_until')
                  ->orWhere('valid_until', '>=', $today);
            });
    }

    public function scopeExpired($query)
    {
        $today = now()->toDateString();
        return $query->where('status', 'published')
            ->whereNotNull('valid_until')
            ->where('valid_until', '<', $today);
    }

    public function isNew(): bool
    {
        return $this->published_at && $this->published_at->greaterThanOrEqualTo(now()->subDays(3));
    }

    public function isExpired(): bool
    {
        return $this->valid_until && $this->valid_until->isPast() && !$this->valid_until->isToday();
    }

    public function isExpiringSoon(): bool
    {
        if (!$this->valid_until) return false;
        $diff = now()->startOfDay()->diffInDays($this->valid_until->startOfDay(), false);
        return $diff >= 0 && $diff <= 2;
    }

    public function isReadBy(int $userId): bool
    {
        return $this->reads()->where('user_id', $userId)->exists();
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image_path && file_exists(public_path('storage/' . $this->image_path))) {
            return asset('storage/' . $this->image_path);
        }
        return null;
    }

    public function getImportanceBadge(): array
    {
        return match ($this->importance) {
            'critical' => [
                'label' => 'KRÍTIKU',
                'class' => 'bg-danger text-white',
                'icon' => 'bi-shield-fill-exclamation',
                'border' => 'border-danger border-2',
            ],
            'urgent' => [
                'label' => 'URJENTE',
                'class' => 'bg-warning text-dark font-weight-bold',
                'icon' => 'bi-exclamation-triangle-fill',
                'border' => 'border-warning border-2',
            ],
            'important' => [
                'label' => 'IMPORTANTE',
                'class' => 'bg-primary text-white',
                'icon' => 'bi-star-fill',
                'border' => 'border-primary',
            ],
            default => [
                'label' => 'NORMAL',
                'class' => 'bg-secondary bg-opacity-25 text-dark',
                'icon' => 'bi-info-circle',
                'border' => 'border-light',
            ],
        };
    }
}

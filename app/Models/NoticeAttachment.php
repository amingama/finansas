<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoticeAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'notice_id',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'file_extension',
        'download_count',
    ];

    public function notice()
    {
        return $this->belongsTo(Notice::class);
    }

    public function isImage(): bool
    {
        return in_array(strtolower($this->file_extension), ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']);
    }

    public function isPdf(): bool
    {
        return strtolower($this->file_extension) === 'pdf';
    }

    public function getFileIcon(): string
    {
        if ($this->isImage()) return 'bi-file-earmark-image text-success';
        if ($this->isPdf()) return 'bi-file-earmark-pdf text-danger';
        if (in_array(strtolower($this->file_extension), ['xls', 'xlsx', 'csv'])) return 'bi-file-earmark-excel text-success';
        if (in_array(strtolower($this->file_extension), ['doc', 'docx'])) return 'bi-file-earmark-word text-primary';
        if (in_array(strtolower($this->file_extension), ['ppt', 'pptx'])) return 'bi-file-earmark-ppt text-warning';
        if (in_array(strtolower($this->file_extension), ['zip', 'rar', '7z'])) return 'bi-file-earmark-zip text-secondary';
        return 'bi-file-earmark-text text-dark';
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }

    public function getDownloadUrl(): string
    {
        return route('notices.attachments.download', $this->id);
    }

    public function getPreviewUrl(): string
    {
        return route('notices.attachments.preview', $this->id);
    }
}

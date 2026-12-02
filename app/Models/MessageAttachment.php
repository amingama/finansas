<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'message_id',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'file_extension',
        'download_count',
    ];

    public function message()
    {
        return $this->belongsTo(Message::class);
    }

    public function isImage(): bool
    {
        return in_array(strtolower($this->file_extension), ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']);
    }

    public function isPdf(): bool
    {
        return strtolower($this->file_extension) === 'pdf';
    }

    public function isExcel(): bool
    {
        return in_array(strtolower($this->file_extension), ['xls', 'xlsx', 'csv']);
    }

    public function isWord(): bool
    {
        return in_array(strtolower($this->file_extension), ['doc', 'docx']);
    }

    public function isPowerPoint(): bool
    {
        return in_array(strtolower($this->file_extension), ['ppt', 'pptx']);
    }

    public function isZip(): bool
    {
        return in_array(strtolower($this->file_extension), ['zip', 'rar', '7z', 'tar', 'gz']);
    }

    public function getFileIcon(): string
    {
        if ($this->isImage()) return 'bi-file-earmark-image text-primary';
        if ($this->isPdf()) return 'bi-file-earmark-pdf text-danger';
        if ($this->isExcel()) return 'bi-file-earmark-excel text-success';
        if ($this->isWord()) return 'bi-file-earmark-word text-primary';
        if ($this->isPowerPoint()) return 'bi-file-earmark-ppt text-warning';
        if ($this->isZip()) return 'bi-file-earmark-zip text-secondary';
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
        return route('messages.attachments.download', $this->id);
    }

    public function getPreviewUrl(): string
    {
        return route('messages.attachments.preview', $this->id);
    }
}

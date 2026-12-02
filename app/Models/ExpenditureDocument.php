<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenditureDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'expenditure_id',
        'document_type',
        'document_number',
        'file_name',
        'file_path',
        'file_size',
        'uploaded_by',
    ];

    public function expenditure()
    {
        return $this->belongsTo(Expenditure::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}

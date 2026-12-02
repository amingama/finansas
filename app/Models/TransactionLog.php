<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'budget_id',
        'transaction_type',
        'reference_type',
        'reference_id',
        'amount_before',
        'amount_change',
        'amount_after',
        'notes',
        'user_id',
    ];

    protected $casts = [
        'amount_before' => 'decimal:2',
        'amount_change' => 'decimal:2',
        'amount_after' => 'decimal:2',
    ];

    public function budget()
    {
        return $this->belongsTo(Budget::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

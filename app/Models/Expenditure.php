<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expenditure extends Model
{
    use HasFactory;

    protected $fillable = [
        'budget_id',
        'obligation_id',
        'commitment_id',
        'voucher_number',
        'payment_type',
        'amount',
        'payment_date',
        'recipient_name',
        'description',
        'payment_method',
        'status',
        'reversal_reason',
        'created_by',
        'approved_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function budget()
    {
        return $this->belongsTo(Budget::class);
    }

    public function obligation()
    {
        return $this->belongsTo(Obligation::class);
    }

    public function commitment()
    {
        return $this->belongsTo(Commitment::class);
    }

    public function documents()
    {
        return $this->hasMany(ExpenditureDocument::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}

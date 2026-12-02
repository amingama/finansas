<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obligation extends Model
{
    use HasFactory;

    protected $fillable = [
        'budget_id',
        'commitment_id',
        'obligation_number',
        'contract_reference',
        'amount',
        'obligation_date',
        'description',
        'status',
        'created_by',
        'approved_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'obligation_date' => 'date',
    ];

    public function budget()
    {
        return $this->belongsTo(Budget::class);
    }

    public function commitment()
    {
        return $this->belongsTo(Commitment::class);
    }

    public function expenditures()
    {
        return $this->hasMany(Expenditure::class);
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

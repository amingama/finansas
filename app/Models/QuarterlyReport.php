<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuarterlyReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'fiscal_year_id',
        'quarter',
        'total_allocation',
        'total_commitment',
        'total_obligation',
        'total_expenditure',
        'execution_rate',
        'achievements_summary',
        'challenges_summary',
        'recommendations',
        'generated_by',
    ];

    protected $casts = [
        'total_allocation' => 'decimal:2',
        'total_commitment' => 'decimal:2',
        'total_obligation' => 'decimal:2',
        'total_expenditure' => 'decimal:2',
        'execution_rate' => 'decimal:4',
    ];

    public function fiscalYear()
    {
        return $this->belongsTo(FiscalYear::class);
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetSubRubric extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['budget_rubric_id', 'code', 'name', 'full_name', 'description', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function rubric()
    {
        return $this->belongsTo(BudgetRubric::class, 'budget_rubric_id');
    }

    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }
}

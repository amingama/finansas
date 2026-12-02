<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetRubric extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['budget_category_id', 'code', 'name', 'full_name', 'description', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(BudgetCategory::class, 'budget_category_id');
    }

    public function subRubrics()
    {
        return $this->hasMany(BudgetSubRubric::class);
    }

    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }
}

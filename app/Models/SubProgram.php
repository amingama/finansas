<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubProgram extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['program_id', 'code', 'name', 'full_name', 'description', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Division extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['direction_id', 'code', 'name', 'full_name', 'description', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function direction()
    {
        return $this->belongsTo(Direction::class);
    }

    public function programs()
    {
        return $this->hasMany(Program::class);
    }

    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}

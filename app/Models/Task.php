<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'is_completed'
    ];

    protected $casts=[
        'is_completed'=>'boolean',
    ];


    public function scopeCompleted(Builder $query): Builder{
        return $query->where('is_completed', true);
    }

    public function scopePending(Builder $query): Builder{
        return $query->where('is_completed', false);
    }
}

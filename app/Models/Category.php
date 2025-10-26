<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'color', 'user_id'];

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Scope a query to only include categories available to the current user.
     * (Global categories and categories created by the user).
     */
    public function scopeForCurrentUser(Builder $query): Builder
    {
        return $query->whereNull('user_id')->orWhere('user_id', auth()->id());
    }
}
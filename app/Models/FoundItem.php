<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoundItem extends Model
{
    protected $fillable = ['admin_id', 'title', 'category', 'color', 'description', 'location', 'latitude', 'longitude', 'date', 'image', 'status'];

    protected $casts = ['date' => 'date'];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function matchResults()
    {
        return $this->hasMany(MatchResult::class);
    }

    public function claims()
    {
        return $this->hasMany(Claim::class);
    }
}

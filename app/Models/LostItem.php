<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LostItem extends Model
{
    protected $fillable = ['user_id', 'title', 'category', 'color', 'description', 'location', 'latitude', 'longitude', 'date', 'image', 'status'];

    protected $casts = ['date' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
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

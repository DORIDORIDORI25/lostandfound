<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchResult extends Model
{
    protected $fillable = ['lost_item_id', 'found_item_id', 'similarity', 'status', 'ai_details'];

    protected $casts = ['similarity' => 'decimal:2'];

    public function lostItem()
    {
        return $this->belongsTo(LostItem::class);
    }

    public function foundItem()
    {
        return $this->belongsTo(FoundItem::class);
    }
}

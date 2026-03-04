<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(TourCategory::class, 'category_id');
    }


    public function subDestinations()
    {
        return $this->hasMany(TourSubDestination::class, 'tour_id');
    }
    public function destinations()
    {
        return $this->hasMany(TourDestinationStore::class, 'tour_id');
    }
}

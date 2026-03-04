<?php

namespace App\Models;

use App\Http\Controllers\Backend\TourAttributesController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourAttributes extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function terms()
    {
        return $this->hasMany(TourAttributesTerms::class, 'tour_attribute_id');
    }
}
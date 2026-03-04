<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelAttributes extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function terms()
    {
        return $this->hasMany(HotelAttributesTerms::class, 'hotel_attribute_id');
    }
}

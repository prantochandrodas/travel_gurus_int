<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivitiesAttributes extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function terms()
    {
        return $this->hasMany(ActivitiesAttributesTerms::class, 'attribute_id');
    }
}

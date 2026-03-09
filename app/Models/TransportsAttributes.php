<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportsAttributes extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function terms()
    {
        return $this->hasMany(TransportAttributesTerms::class, 'transport_attribute_id');
    }
}

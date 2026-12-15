<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Locations extends Model
{
    protected $primaryKey = 'location_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'location_id', 'record_id', 'municipality_city',
        'municipalities_cities_addtl', 'full_address', 'latitude', 'longitude',
    ];

    protected $casts = [
        'latitude'  => 'float',
        'longitude' => 'float',
    ];

    public function record()
    {
        return $this->belongsTo(Records::class, 'record_id', 'record_id');
    }
}

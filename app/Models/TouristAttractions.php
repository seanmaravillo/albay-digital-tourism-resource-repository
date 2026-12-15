<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TouristAttractions extends Model
{
    protected $primaryKey = 'attraction_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'attraction_id', 'record_id', 'attraction_description', 'geographic_scope',
        'adult_entrance_fee', 'child_entrance_fee', 'sc_pwd_entrance_fee',
        'monday_operating_hours', 'tuesday_operating_hours', 'wednesday_operating_hours',
        'thursday_operating_hours', 'friday_operating_hours', 'saturday_operating_hours',
        'sunday_operating_hours', 'facilities', 'services', 'accessibility',
        'best_season', 'denr_protected_area', 'official_contact_number',
        'official_email', 'official_fb_url', 'remarks',
    ];

    protected $casts = [
        'adult_entrance_fee'  => 'decimal:2',
        'child_entrance_fee'  => 'decimal:2',
        'sc_pwd_entrance_fee' => 'decimal:2',
    ];

    public function record()
    {
        return $this->belongsTo(Records::class, 'record_id', 'record_id');
    }
}

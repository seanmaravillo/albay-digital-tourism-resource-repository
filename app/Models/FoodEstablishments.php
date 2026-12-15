<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodEstablishments extends Model
{
    protected $primaryKey = 'food_establishment_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'food_establishment_id', 'record_id', 'food_establishment_name',
        'cuisine_type', 'specialties',
        'monday_operating_hours', 'tuesday_operating_hours', 'wednesday_operating_hours',
        'thursday_operating_hours', 'friday_operating_hours', 'saturday_operating_hours',
        'sunday_operating_hours', 'service_mode', 'date_established', 'owner',
        'has_dot_accreditation', 'dot_accreditation_num', 'accreditation_validity',
        'official_contact_number', 'official_landline_number', 'official_email',
        'official_fb_url', 'official_website', 'remarks',
    ];

    protected $casts = [
        'has_dot_accreditation' => 'boolean',
        'date_established'      => 'date:Y-m-d',
        'accreditation_validity' => 'date:Y-m-d',
    ];

    public function record()
    {
        return $this->belongsTo(Record::class, 'record_id', 'record_id');
    }
}

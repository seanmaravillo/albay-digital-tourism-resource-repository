<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasalubongCenters extends Model
{
    protected $primaryKey = 'pasalubong_center_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'pasalubong_center_id', 'record_id', 'business_name', 'trade_name_brand',
        'establishment_type', 'food_or_non_food', 'home_based_or_commercial',
        'operating_status', 'year_established', 'owner_manager_name',
        'monday_operating_hours', 'tuesday_operating_hours', 'wednesday_operating_hours',
        'thursday_operating_hours', 'friday_operating_hours', 'saturday_operating_hours',
        'sunday_operating_hours', 'days_closed_holidays', 'seasonal_changes_in_hours',
        'contact_person', 'official_contact_number', 'official_landline_number',
        'official_email', 'official_fb_url', 'remarks',
    ];

    public function record()
    {
        return $this->belongsTo(Records::class, 'record_id', 'record_id');
    }
}

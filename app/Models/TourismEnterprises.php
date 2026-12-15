<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourismEnterprises extends Model
{
    protected $primaryKey = 'tourism_enterprise_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'tourism_enterprise_id', 'record_id', 'business_enterprise_name',
        'trade_name_brand', 'enterprise_sector', 'subtype_category',
        'ownership_type', 'operating_status', 'year_established',
        'owner_manager_name', 'map_link', 'nearest_landmark_attraction',
        'contact_person', 'official_email', 'official_contact_number',
        'official_landline_number', 'website', 'facebook_page_url',
        'monday_operating_hours', 'tuesday_operating_hours', 'wednesday_operating_hours',
        'thursday_operating_hours', 'friday_operating_hours', 'saturday_operating_hours',
        'sunday_operating_hours', 'by_appointment_on_call_only',
        'days_closed_holidays', 'seasonal_changes_in_hours',
        'accreditation_status', 'accrediting_listing_body',
        'accreditation_certificate_number', 'classification_star_rating',
        'date_issued', 'validity_check',
    ];

    protected $casts = [
        'by_appointment_on_call_only' => 'boolean',
        'date_issued' => 'date:Y-m-d',
    ];

    public function record()
    {
        return $this->belongsTo(Records::class, 'record_id', 'record_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourismActivities extends Model
{
    protected $table = 'tourism_activities';

    protected $primaryKey = 'tourism_activity_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'tourism_activity_id', 'record_id', 'activity_name', 'local_alternate_name',
        'activity_description', 'primary_category', 'secondary_tags', 'duration',
        'difficulty', 'day_and_hours', 'seasonality_event_dates', 'fees',
        'operator_organization', 'organization_type', 'cbt_community_role',
        'contact_person', 'booking_channel', 'safety_info_found_online',
        'hazard_advisory_noted', 'rating', 'number_of_reviews', 'operating_status',
        'official_email', 'official_contact_number', 'official_landline_number',
        'official_fb_url', 'official_website', 'remarks',
    ];

    protected $casts = [
        'safety_info_found_online' => 'boolean',
        'rating' => 'decimal:2',
    ];

    public function record()
    {
        return $this->belongsTo(Record::class, 'record_id', 'record_id');
    }
}

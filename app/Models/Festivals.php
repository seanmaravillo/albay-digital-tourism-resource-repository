<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Festivals extends Model
{
    protected $primaryKey = 'festival_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'festival_id', 'record_id', 'festival_name', 'local_name',
        'geographic_scope', 'festival_type', 'recurrence_rule', 'patron_saint',
        'product_or_livelihood_celebrated', 'year_started',
        'historical_significance', 'cultural_value', 'major_activities',
        'distinctive_traditions', 'managing_lgu_office',
        'official_contact_number', 'official_email', 'official_fb_url', 'remarks',
    ];

    public function record()
    {
        return $this->belongsTo(Record::class, 'record_id', 'record_id');
    }
}

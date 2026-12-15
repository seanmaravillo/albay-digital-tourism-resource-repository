<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fiestas extends Model
{
    protected $primaryKey = 'fiesta_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'fiesta_id', 'record_id', 'geographic_scope', 'start_date', 'end_date',
        'recurrence_rule', 'patron_saint_or_theme', 'distinctive_traditions',
        'cultural_significance', 'historical_significance', 'year_started',
        'chapel_or_parish', 'official_contact_number', 'official_email',
        'official_fb_url', 'remarks',
    ];

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date'   => 'date:Y-m-d',
    ];

    public function record()
    {
        return $this->belongsTo(Record::class, 'record_id', 'record_id');
    }
}

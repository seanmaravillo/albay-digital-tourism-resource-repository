<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntangibleCulturalHeritage extends Model
{
    protected $table = 'intangible_cultural_heritages';

    protected $primaryKey = 'practice_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'practice_id', 'record_id', 'precup_heritage_type',
        'associated_community', 'historical_origin', 'cultural_significance',
        'occasion_or_season', 'materials_or_instruments',
        'transmission_method', 'practice_status', 'remarks',
    ];

    public function record()
    {
        return $this->belongsTo(Records::class, 'record_id', 'record_id');
    }
}

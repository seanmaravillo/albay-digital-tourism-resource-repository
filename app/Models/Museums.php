<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Museums extends Model
{
    protected $primaryKey = 'museum_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'museum_id', 'record_id', 'museum_type', 'collection_theme',
        'notable_collections', 'permanent_exhibitions', 'temporary_exhibitions',
        'managing_organization', 'official_contact_number', 'official_email',
        'official_fb_url', 'remarks',
    ];

    public function record()
    {
        return $this->belongsTo(Records::class, 'record_id', 'record_id');
    }
}

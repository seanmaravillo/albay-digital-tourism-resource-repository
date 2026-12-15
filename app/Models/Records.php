<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Records extends Model
{
    protected $primaryKey = 'record_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'record_id', 'official_name', 'alternative_names',
        'resource_type', 'validation_status',
    ];

    public function attractions()
    {
        return $this->hasMany(TouristAttractions::class, 'record_id', 'record_id');
    }

    public function foodEstablishments()
    {
        return $this->hasMany(FoodEstablishments::class, 'record_id', 'record_id');
    }

    public function tourismEnterprises()
    {
        return $this->hasMany(TourismEnterprises::class, 'record_id', 'record_id');
    }

    public function festivals()
    {
        return $this->hasMany(Festivals::class, 'record_id', 'record_id');
    }

    public function fiestas()
    {
        return $this->hasMany(Fiestas::class, 'record_id', 'record_id');
    }

    public function museums()
    {
        return $this->hasMany(Museums::class, 'record_id', 'record_id');
    }

    public function culturalSites()
    {
        return $this->hasMany(CulturalSites::class, 'record_id', 'record_id');
    }

    public function intangibleCulturalHeritage()
    {
        return $this->hasMany(IntangibleCulturalHeritage::class, 'record_id', 'record_id');
    }

    public function tourismActivities()
    {
        return $this->hasMany(TourismActivities::class, 'record_id', 'record_id');
    }

    public function pasalubongCenters()
    {
        return $this->hasMany(PasalubongCenters::class, 'record_id', 'record_id');
    }

    public function locations()
    {
        return $this->hasMany(Locations::class, 'record_id', 'record_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Studies extends Model
{
    protected $fillable = ['last_updated', 'study_name', 'study_short_desc', 'rows', 'columns'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
        'title',
        'status',
        'content',
        'survey_count',
        'negotiation_count',
        'tranmission_count',
        'inquiry_details',

    ];
}

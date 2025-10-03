<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
        'user_id',
        'company_id',
        'title',
        'status',
        'content',
        'survey_count',
        'negotiation_count',
        'tranmission_count',
        'inquiry_details',

    ];
    public function submitter()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function landingPage()
    {
        return $this->hasOne(LandingPage::class);
    }
}

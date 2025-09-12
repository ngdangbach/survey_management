<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;
    protected $fillable = [
        'submitter_id',
        'company_name',
        'manager_first_name',
        'manager_last_name',
        'manager_first_name_furigana',
        'manager_last_name_furigana',
        'phone_number',
        'email',
    ];
    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitter_id');
    }
}

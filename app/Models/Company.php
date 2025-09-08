<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'person_in_charge',
        'email',
        'address',
        'phone_number',
    ];
}

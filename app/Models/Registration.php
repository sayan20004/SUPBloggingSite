<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $table = 'registration'; // Replace 'registration' with your actual table name
    protected $fillable = [
        'name',
        'email',
        'dob',
        'mobile',
        'address',
        'password',
    ];
    public $timestamps = false; // If your table doesn't have created_at and updated_at columns
}

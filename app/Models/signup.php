<?php

namespace App\Models;

// use database\migration\signup;
use Illuminate\Database\Eloquent\Model;

class signup extends Model
{
    protected $table = 'signup'; 
    protected $primary_key = 'id';
    // protected $fillable = ['name', 'email', 'password', 'remember_me'];
}

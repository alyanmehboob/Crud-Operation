<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class userform extends Model
{
    use HasFactory;
    protected $table = 'userform';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'email', 'address'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['nom', 'prenom', 'email', 'telephone', 'formation', 'date_inscription'];
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = [
        'title',
        'description',
        'ingredient',
        'prep_time',
        'cook_time',
        'serving',
        'foto'
    ];
}

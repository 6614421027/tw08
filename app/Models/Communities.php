<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Communities extends Model
{
    //
    protected $table = "Communities";
    protected $fillable = [
    'name',
    'lat',
    'long',
    'district',
    'province',
];

}
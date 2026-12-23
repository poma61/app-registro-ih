<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ElectoralPrecinct extends Model
{

  use HasUuids;
    protected $fillable = [
        'uuid',
        'recinto',
        'distrito',
        'macrodistrito'
    ];


} // class

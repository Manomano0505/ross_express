<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourierApplication extends Model
{
    /** @use HasFactory<\Database\Factories\CourierApplicationFactory> */
    use HasFactory;

    protected $guarded=[];

    protected $casts = [
        'birthday' =>'date:Y-m-d',
    ];
}

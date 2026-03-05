<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable =[
        'acc_type',
        'acc_number',
        'acc_name',
    ];
}

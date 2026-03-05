<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentHistory extends Model
{
    protected $fillable =[
        'user_id',
        'phone',
        'address',
        'payslip_img',
        'payment_method',
        'order_code',
        'total_amount',
    ];
}

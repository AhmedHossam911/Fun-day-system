<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'action',
        'ip_address',
        'device_info',
    ];

    public function order()
    {
        return $this->belongsTo(HoodieOrder::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

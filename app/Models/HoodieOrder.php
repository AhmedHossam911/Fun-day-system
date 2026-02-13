<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HoodieOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'mobile_number',
        'email',
        'hoodie_id',
        'custom_size_length',
        'custom_size_width',
        'printed_name',
        'payment_proof_url',
        'status',
        // 'qr_token', // Removed
        'delivered_at',
        'delivered_by',
        'email_status',
        'email_sent_at',
    ];

    protected $casts = [
        'delivered_at' => 'datetime',
    ];

    public function hoodie()
    {
        return $this->belongsTo(Hoodie::class);
    }

    public function deliverer()
    {
        return $this->belongsTo(User::class, 'delivered_by');
    }
}

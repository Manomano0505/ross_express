<?php

namespace App\Models;

use App\Models\User;
use App\Models\OtpCode;
use App\Models\Delivery;
use App\Models\DeliveryStatusHistory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Delivery extends Model
{
    /** @use HasFactory<\Database\Factories\DeliveryFactory> */
    use HasFactory;

    protected $fillable = [
        'reference','client_id','courier_id',
        'pickup_address','pickup_lat','pickup_lng',
        'dropoff_address','dropoff_lat','dropoff_lng',
        'package_type','package_description',
        'sender_name','sender_phone','sender_address','sender_email',
        'recipient_name','recipient_phone','recipient_address','recipient_email',
        'payer','payment_status','payment_reference',
        'reason','status',
    ];

    public function client()  { 
        return $this->belongsTo(User::class, 'client_id'); 
    }
    public function courier() { 
        return $this->belongsTo(User::class, 'courier_id'); 
    }

    public function otp() { 
        return $this->hasOne(OtpCode::class); 
    }
    public function history() { 
        
        return $this->hasMany(DeliveryStatusHistory::class); 
    }
}

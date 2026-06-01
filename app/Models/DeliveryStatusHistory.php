<?php

namespace App\Models;

use App\Models\Delivery;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeliveryStatusHistory extends Model
{
    /** @use HasFactory<\Database\Factories\DeliveryStatusHistoryFactory> */
    use HasFactory;

    protected $guarded =[];

    public function delivery()
    {
        return $this->belongsTo(Delivery::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'changed_at' => 'datetime',
        ];
    }

}

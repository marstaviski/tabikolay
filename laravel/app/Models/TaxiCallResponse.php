<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaxiCallResponse extends Model
{
    use HasFactory;

    protected \$fillable = [
        'taxi_call_id',
        'delivery_man_id',
        'status',
    ];

    public function taxiCall()
    {
        return \$this->belongsTo(TaxiCall::class);
    }

    public function deliveryMan()
    {
        return \$this->belongsTo(DeliveryMan::class);
    }
}

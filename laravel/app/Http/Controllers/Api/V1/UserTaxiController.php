<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\TaxiCall;
use App\Events\TaxiCallRequested;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserTaxiController extends Controller
{
    public function create_taxi_call(Request \$request)
    {
        \$validator = Validator::make(\$request->all(), [
            'pickup_latitude' => 'required',
            'pickup_longitude' => 'required',
            'pickup_address' => 'required',
        ]);

        if (\$validator->fails()) {
            return response()->json(['errors' => \$validator->errors()], 403);
        }

        \$taxiCall = TaxiCall::create([
            'user_id' => \$request->user()->id,
            'pickup_latitude' => \$request->pickup_latitude,
            'pickup_longitude' => \$request->pickup_longitude,
            'pickup_address' => \$request->pickup_address,
            'destination_latitude' => \$request->destination_latitude,
            'destination_longitude' => \$request->destination_longitude,
            'destination_address' => \$request->destination_address,
        ]);

        event(new TaxiCallRequested(\$taxiCall));

        return response()->json(['message' => 'Taxi call created successfully', 'taxi_call' => \$taxiCall], 201);
    }

    public function get_taxi_call_status(\$id)
    {
        \$taxiCall = TaxiCall::with('deliveryMan')->find(\$id);

        if (\$taxiCall) {
            return response()->json(\$taxiCall, 200);
        }

        return response()->json(['message' => 'Taxi call not found'], 404);
    }

    public function cancel_taxi_call(Request \$request)
    {
        \$taxiCall = TaxiCall::find(\$request->id);

        if (\$taxiCall && \$taxiCall->user_id == \$request->user()->id) {
            \$taxiCall->update(['status' => 'cancelled']);
            return response()->json(['message' => 'Taxi call cancelled successfully'], 200);
        }

        return response()->json(['message' => 'Taxi call not found or unauthorized'], 404);
    }
}

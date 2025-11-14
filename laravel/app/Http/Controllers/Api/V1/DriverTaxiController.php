<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\TaxiCall;
use App\Models\TaxiCallResponse;
use App\Models\DriverLocation;
use App\Models\DriverSubscription;
use App\Events\DriverAssigned;
use App\Events\DriverLocationUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DriverTaxiController extends Controller
{
    public function respond_to_taxi_call(Request \$request)
    {
        \$validator = Validator::make(\$request->all(), [
            'taxi_call_id' => 'required|exists:taxi_calls,id',
            'status' => 'required|in:accepted,rejected',
        ]);

        if (\$validator->fails()) {
            return response()->json(['errors' => \$validator->errors()], 403);
        }

        \$subscription = DriverSubscription::where('delivery_man_id', \$request->user()->id)
            ->where('is_active', true)
            ->where('end_date', '>', now())
            ->first();

        if (!\$subscription) {
            return response()->json(['message' => 'No active subscription found'], 403);
        }

        \$taxiCall = TaxiCall::find(\$request->taxi_call_id);

        if (\$taxiCall->status !== 'requested') {
            return response()->json(['message' => 'This taxi call is no longer available'], 409);
        }

        \$response = TaxiCallResponse::create([
            'taxi_call_id' => \$taxiCall->id,
            'delivery_man_id' => \$request->user()->id,
            'status' => \$request->status,
        ]);

        if (\$request->status == 'accepted') {
            \$taxiCall->update([
                'delivery_man_id' => \$request->user()->id,
                'status' => 'assigned',
            ]);
            event(new DriverAssigned(\$taxiCall));
        }

        return response()->json(['message' => 'Response submitted successfully', 'response' => \$response], 201);
    }

    public function update_trip_status(Request \$request)
    {
        \$validator = Validator::make(\$request->all(), [
            'taxi_call_id' => 'required|exists:taxi_calls,id',
            'status' => 'required|in:arriving,in_trip,completed',
        ]);

        if (\$validator->fails()) {
            return response()->json(['errors' => \$validator->errors()], 403);
        }

        \$taxiCall = TaxiCall::where('id', \$request->taxi_call_id)
            ->where('delivery_man_id', \$request->user()->id)
            ->first();

        if (\$taxiCall) {
            \$taxiCall->update(['status' => \$request->status]);
            return response()->json(['message' => 'Trip status updated successfully'], 200);
        }

        return response()->json(['message' => 'Taxi call not found or unauthorized'], 404);
    }

    public function update_location(Request \$request)
    {
        \$validator = Validator::make(\$request->all(), [
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        if (\$validator->fails()) {
            return response()->json(['errors' => \$validator->errors()], 403);
        }

        \$location = DriverLocation::updateOrCreate(
            ['delivery_man_id' => \$request->user()->id],
            [
                'latitude' => \$request->latitude,
                'longitude' => \$request->longitude,
            ]
        );

        event(new DriverLocationUpdated(\$location));

        return response()->json(['message' => 'Location updated successfully'], 200);
    }
}

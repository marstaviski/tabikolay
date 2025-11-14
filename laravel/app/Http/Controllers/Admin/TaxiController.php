<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DriverLocation;
use Illuminate\Http\Request;

class TaxiController extends Controller
{
    public function get_driver_locations()
    {
        \$locations = DriverLocation::with('deliveryMan')->get();
        return response()->json(\$locations);
    }
}

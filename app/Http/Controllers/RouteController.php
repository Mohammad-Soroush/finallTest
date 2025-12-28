<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'fleet_id' => 'required|exists:fleets,id',
            'origin' => 'required',
            'destination' => 'required'
        ]);

        $fleet = Fleet::findOrFail($request->fleet_id);

        if ($fleet->age > 10) {
            return response()->json(['error' => 'این ناوگان فرسوده است (بالای ۱۰ سال) و امکان ثبت مسیر ندارد'], 400);
        }

        $route = Route::create($request->all());
        return response()->json($route);
    }
}

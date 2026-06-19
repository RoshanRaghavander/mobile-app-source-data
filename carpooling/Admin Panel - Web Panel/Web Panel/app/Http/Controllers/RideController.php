<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class RideController extends Controller
{
    public function index(): View
    {
        return view('pages.ride');
    }
    public function show($id, Request $request)
    {
        $matchedPickupLocationIndex = $request->query('pickupIndex');
        $matchedDropLocationIndex = $request->query('dropIndex');
        $pickupDistance = $request->query('pickupDistance');
        $dropDistance = $request->query('dropDistance');
        $seatsNeeded = $request->query('seatsNeeded');
        return view('rides.show', compact(
            'id',
            'matchedPickupLocationIndex',
            'matchedDropLocationIndex',
            'pickupDistance',
            'dropDistance',
            'seatsNeeded'
        ));
    }
     public function bookedRideDetails($id, Request $request)
    {
        return view('rides.bookedRideDetails', compact(
            'id'
        ));
    }
      public function cancelledRideDetails($id, Request $request)
    {
        return view('rides.cancelledRideDetails', compact(
            'id'
        ));
    }
        public function publishedRideDetails($id, Request $request)
    {
        return view('rides.publishedRideDetails', compact(
            'id'
        ));
    }
}

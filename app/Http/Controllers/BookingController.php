<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GeneralCleaning;
use App\Services\DeepCleaning;

class BookingController extends Controller
{
    public function index()
    {
        return view('booking');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'housing' => 'required|in:Rumah,Apartemen,Kost',
            'area' => 'required|numeric|min:1|max:1000',
            'package' => 'required|in:general,deep',
            'cleaners' => 'required|integer|min:1|max:10',
            'schedule' => 'required|date|after_or_equal:today',
        ]);

        if ($validated['package'] === 'general') {
            $cleaning = new GeneralCleaning();
        } else {
            $cleaning = new DeepCleaning();
        }

        $total = $cleaning->calculatePrice(
            (float) $validated['area'],
            (int) $validated['cleaners']
        );

        return view('booking', [
            'booking' => $validated,
            'packageName' => $cleaning->getPackageName(),
            'total' => $total,
        ]);
    }
}
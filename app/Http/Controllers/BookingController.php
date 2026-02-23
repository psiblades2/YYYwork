<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Skate;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'hours' => 'required|in:1,2,3,4',
            'with_skates' => 'boolean',
            'skate_id' => 'nullable|exists:skates,id'
        ]);

        $totalPrice = 300 + ($request->hours * 150);

        $booking = Booking::create([
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'hours' => $request->hours,
            'with_skates' => $request->with_skates ?? false,
            'skate_id' => $request->skate_id,
            'total_price' => $totalPrice,
            'is_paid' => true
        ]);

        if ($request->with_skates && $request->skate_id) {
            Skate::where('id', $request->skate_id)->decrement('quantity');
        }

        return response()->json([
            'success' => true,
            'message' => 'Бронирование успешно оформлено!'
        ]);
    }
}
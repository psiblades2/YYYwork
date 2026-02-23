<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        Ticket::create([
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'price' => 300,
            'is_paid' => true
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Билет успешно оплачен!'
        ]);
    }
}
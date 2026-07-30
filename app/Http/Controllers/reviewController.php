<?php

namespace App\Http\Controllers;

use App\Models\review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class reviewControllers extends Controller
{
    public function store(Request $request, $event)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        review::create([
            'user_id' => Auth::id(),
            'event_id' => $event,
            'organizer_id' => $request->organizer_id,
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return redirect()->back()->with('success', 'Review berhasil dikirim.');
    }
}

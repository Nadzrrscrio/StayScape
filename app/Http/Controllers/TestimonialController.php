<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    public function index()
    {
        return response()->json(Testimonial::latest()->take(10)->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:400',
            'rating' => 'required|integer|min:1|max:5'
        ]);

        $user = Auth::user();
        $testimonial = Testimonial::create([
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => $user->email,
            'message' => $validated['message'],
            'rating'  => $validated['rating'],
        ]);

        return response()->json(['message' => 'Terima kasih atas ulasan Anda!', 'data' => $testimonial], 201);
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $testimonial = Testimonial::findOrFail($id);
        $testimonial->delete();

        return response()->json(['message' => 'Testimoni berhasil dihapus']);
    }

}

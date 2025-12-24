<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::query();

        if ($s = $request->input('search')) {
            $query->where('customer_name', 'like', "%$s%")
                  ->orWhere('room_type', 'like', "%$s%");
        }

        $sortField = $request->input('sortBy', 'created_at');
        $sortDirection = $request->input('orderBy', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $limit = $request->input('limit', 10);
        return response()->json($query->paginate($limit));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'room_number'   => 'required|string|max:10',
            'room_type'     => 'required|in:standard,deluxe,suite',
            'price'         => 'required|integer',
            'additional_services' => 'nullable|string',
            'check_in'      => 'required|date',
            'check_out'     => 'required|date|after:check_in',
            'image'         => 'required|image|mimes:jpg,jpeg,png|max:5120'
        ]);

        // upload file
        if ($request->hasFile('image')) {
            $validated['file_path'] =
                $request->file('image')->store('bookings', 'public');
        }

        $booking = Booking::create($validated);

        return response()->json([
            'message' => 'Pemesanan berhasil dibuat',
            'data' => $booking
        ], 201);
    }

    public function show($id)
    {
        $booking = Booking::find($id);
        if (!$booking) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($booking);
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::find($id);
        if (!$booking) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'customer_name' => 'sometimes|string|max:150',
            'room_number'   => 'sometimes|string|max:10',
            'room_type'     => 'sometimes|in:standard,deluxe,suite',
            'price'         => 'sometimes|integer',
            'additional_services' => 'nullable|string',
            'check_in'      => 'sometimes|date',
            'check_out'     => 'sometimes|date|after:check_in',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:5120'
        ]);

        if ($request->hasFile('image')) {
            if ($booking->file_path) {
                Storage::disk('public')->delete($booking->file_path);
            }

            $validated['file_path'] =
                $request->file('image')->store('bookings', 'public');
        }

        $booking->update($validated);

        return response()->json([
            'message' => 'Data pemesanan berhasil diperbarui',
            'data' => $booking
        ]);
    }

    public function destroy($id)
    {
        $booking = Booking::find($id);
        if (!$booking) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $booking->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}

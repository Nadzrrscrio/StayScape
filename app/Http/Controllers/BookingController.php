<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingController extends Controller
{
    // 1. Menampilkan Form Booking
    public function create(Room $room)
    {
        return view('bookings.create', compact('room'));
    }

    // 2. [PERBAIKAN] History User (Sesuai route 'my.bookings')
    public function myBookings()
    {
        $bookings = Booking::with(['room'])
                    ->where('user_id', Auth::id())
                    ->latest()
                    ->get();

        return view('user.bookings', compact('bookings'));
    }

    // 3. [PERBAIKAN] History Admin (Sesuai route 'admin.bookings.index')
    public function allBookings()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $bookings = Booking::with(['room', 'user'])->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    // 4. Proses Simpan Booking
    public function store(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'customer_name' => 'required|string',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'additional_services' => 'nullable|string',
            'payment_proof' => 'required|image|max:2048'
        ]);

        // Logic perhitungan
        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);

        $days = $checkIn->diffInDays($checkOut);
        if ($days < 1) $days = 1;
        $totalPrice = $room->price * $days;

        $path = $request->file('payment_proof')->store('payments', 'public');

        Booking::create([
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'customer_name' => $validated['customer_name'],
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'total_price' => $totalPrice,
            'additional_services' => $validated['additional_services'],
            'payment_proof' => $path,
            'status' => 'pending'
        ]);

        return redirect()->route('my.bookings')->with('success', 'Booking berhasil dibuat! Menunggu konfirmasi admin.');
    }

    // 5. Show Detail
    public function show($uuid)
    {
        $booking = Booking::with(['room', 'user'])->where('uuid', $uuid)->firstOrFail();

        if (Auth::user()->role !== 'admin' && $booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('bookings.show', compact('booking'));
    }

    // 6. [PERBAIKAN] Destroy menerima ID (Karena di view kita kirim ID, bukan UUID)
    public function destroy($id)
    {
        // Cari booking berdasarkan ID (primary key)
        $booking = Booking::findOrFail($id);

        // Cek otorisasi (Milik sendiri atau Admin)
        if ($booking->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $booking->delete();

        return back()->with('success', 'Booking dibatalkan');
    }
}

@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Riwayat Booking Saya</h2>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        @if($bookings->isEmpty())
            <div class="p-6 text-center text-gray-500">
                <p>Anda belum memiliki riwayat booking.</p>
                <a href="{{ route('home') }}" class="text-blue-600 hover:underline mt-2 inline-block">Cari Kamar Sekarang</a>
            </div>
        @else
            <table class="min-w-full bg-white">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600">Kamar</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600">Tamu</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600">Tanggal</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600">Total Harga</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600">Status</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($bookings as $booking)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 flex items-center gap-3">
                            @if($booking->room->image_path)
                                <img src="{{ Storage::url($booking->room->image_path) }}" class="w-12 h-12 rounded object-cover">
                            @endif
                            <span>{{ $booking->room->name }}</span>
                        </td>
                        <td class="py-3 px-4">{{ $booking->customer_name }}</td>
                        <td class="py-3 px-4 text-sm">
                            <div>IN: {{ $booking->check_in->format('d M Y') }}</div>
                            <div>OUT: {{ $booking->check_out->format('d M Y') }}</div>
                        </td>
                        <td class="py-3 px-4 font-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-1 rounded text-xs font-bold
                                {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-800' :
                                  ($booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ strtoupper($booking->status) }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            @if($booking->status == 'pending')
                            <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:text-red-800 text-sm">Batalkan</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection

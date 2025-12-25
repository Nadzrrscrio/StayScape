@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Data Semua Booking (Admin)</h2>
        <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Kembali ke Dashboard</a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="py-3 px-4 text-left">User Akun</th>
                    <th class="py-3 px-4 text-left">Nama Tamu</th>
                    <th class="py-3 px-4 text-left">Kamar</th>
                    <th class="py-3 px-4 text-left">Tanggal</th>
                    <th class="py-3 px-4 text-left">Layanan Tambahan</th>
                    <th class="py-3 px-4 text-left">Bukti Bayar</th>
                    <th class="py-3 px-4 text-left">Status</th>
                    <th class="py-3 px-4 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($bookings as $booking)
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 text-sm">
                        <div class="font-bold">{{ $booking->user->name }}</div>
                        <div class="text-gray-500 text-xs">{{ $booking->user->email }}</div>
                    </td>
                    <td class="py-3 px-4">{{ $booking->customer_name }}</td>
                    <td class="py-3 px-4">{{ $booking->room->name }}</td>
                    <td class="py-3 px-4 text-sm">
                        {{ $booking->check_in->format('d/m') }} - {{ $booking->check_out->format('d/m/Y') }}
                    </td>
                    <td class="py-3 px-4 text-sm italic text-gray-600">
                        {{ $booking->additional_services ?? '-' }}
                    </td>
                    <td class="py-3 px-4">
                        <a href="{{ Storage::url($booking->payment_proof) }}" target="_blank" class="text-blue-600 underline text-sm">Lihat Foto</a>
                    </td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 rounded text-xs font-bold bg-yellow-100 text-yellow-800">
                            {{ $booking->status }}
                        </span>
                    </td>
                    <td class="py-3 px-4">
                        <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Hapus data booking ini secara permanen?')">
                            @csrf @method('DELETE')
                            <button class="bg-red-100 text-red-600 px-3 py-1 rounded text-sm hover:bg-red-200">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

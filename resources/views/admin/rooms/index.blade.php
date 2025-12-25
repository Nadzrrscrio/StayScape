@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Dashboard Admin</h2>
    <div class="space-x-2">
        <a href="{{ route('admin.bookings.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded">Lihat Semua Booking</a>
        <a href="{{ route('admin.rooms.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Kamar</a>
    </div>
</div>

<div class="bg-white shadow rounded-lg p-6">
    <h3 class="text-xl font-bold mb-4">Daftar Kamar</h3>
    <table class="w-full">
        <thead>
            <tr class="text-left border-b">
                <th class="pb-2">Nama</th>
                <th class="pb-2">Harga</th>
                <th class="pb-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rooms as $room)
            <tr class="border-b">
                <td class="py-3">{{ $room->name }}</td>
                <td class="py-3">Rp {{ number_format($room->price) }}</td>
                <td class="py-3 flex space-x-2">
                    <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Hapus kamar ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

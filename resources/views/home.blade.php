@extends('layouts.app')

@section('content')
<div class="text-center mb-10">
    <h1 class="text-4xl font-bold text-gray-900">Temukan Pengalaman Menginap Terbaik</h1>
    <p class="text-gray-600 mt-2">Pilih kamar impian Anda sekarang.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($rooms as $room)
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <img src="{{ Storage::url($room->image_path) }}" alt="{{ $room->name }}" class="w-full h-48 object-cover">
        <div class="p-4">
            <h3 class="text-xl font-bold">{{ $room->name }}</h3>
            <p class="text-blue-600 font-bold text-lg mt-1">Rp {{ number_format($room->price, 0, ',', '.') }} / malam</p>
            <p class="text-gray-600 text-sm mt-2 line-clamp-2">{{ $room->description }}</p>
            <a href="{{ route('book.create', $room->slug) }}" class="block mt-4 text-center bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                Booking Sekarang
            </a>
        </div>
    </div>
    @endforeach
</div>
@endsection

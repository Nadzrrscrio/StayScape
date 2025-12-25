@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md flex gap-6">
    <div class="w-1/3">
        <img src="{{ Storage::url($room->image_path) }}" class="rounded-lg mb-4 object-cover w-full h-48">
        <h2 class="text-xl font-bold">{{ $room->name }}</h2>
        <p class="text-blue-600 font-semibold">Rp {{ number_format($room->price, 0, ',', '.') }} / malam</p>
        <p class="text-gray-500 text-sm mt-2">{{ $room->description }}</p>
    </div>

    <div class="w-2/3 border-l pl-6">
        <h3 class="text-lg font-bold mb-4">Form Pemesanan</h3>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('book.store', $room->slug) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="room_id" value="{{ $room->id }}">

            <div class="mb-3">
                <label class="block text-gray-700 mb-1">Nama Pemesan (Sesuai KTP)</label>
                <input type="text" name="customer_name" class="w-full border p-2 rounded" value="{{ old('customer_name', Auth::user()->name) }}" required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-3">
                <div>
                    <label class="block text-gray-700 mb-1">Check In</label>
                    <input type="date" name="check_in" class="w-full border p-2 rounded" value="{{ old('check_in') }}" required>
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Check Out</label>
                    <input type="date" name="check_out" class="w-full border p-2 rounded" value="{{ old('check_out') }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="block text-gray-700 mb-1">Layanan Tambahan (Opsional)</label>
                <textarea name="additional_services" class="w-full border p-2 rounded" rows="3" placeholder="Contoh: Extra bed, Request kamar non-smoking, dll.">{{ old('additional_services') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="block text-gray-700 mb-1">Bukti Pembayaran (Transfer)</label>
                <input type="file" name="payment_proof" class="w-full border p-2 rounded" required>
                <p class="text-xs text-gray-500 mt-1">Format: JPG/PNG, Max: 2MB</p>
            </div>

            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded mt-4 hover:bg-green-700 transition">Konfirmasi Booking</button>
        </form>
    </div>
</div>
@endsection

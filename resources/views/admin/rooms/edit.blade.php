@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Edit Kamar</h2>
        <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700">Batal</a>
    </div>

    <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nama Kamar</label>
            <input type="text" name="name" value="{{ old('name', $room->name) }}" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price', $room->price) }}" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Deskripsi</label>
            <textarea name="description" class="w-full border p-2 rounded h-32" required>{{ old('description', $room->description) }}</textarea>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 mb-2">Ganti Foto (Opsional)</label>
            <input type="file" name="image" class="w-full border p-2 rounded">

            @if($room->image_path)
                <p class="text-sm text-gray-500 mt-2">Foto Saat Ini:</p>
                <img src="{{ Storage::url($room->image_path) }}" class="h-20 w-auto rounded mt-1">
            @endif
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Update Kamar</button>
    </form>
</div>
@endsection

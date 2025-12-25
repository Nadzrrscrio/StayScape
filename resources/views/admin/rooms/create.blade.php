@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Tambah Kamar Baru</h2>
        <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700">Batal</a>
    </div>

    <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nama Kamar</label>
            <input type="text" name="name" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Harga (Rp)</label>
            <input type="number" name="price" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Deskripsi</label>
            <textarea name="description" class="w-full border p-2 rounded h-32" required></textarea>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 mb-2">Foto Kamar</label>
            <input type="file" name="image" class="w-full border p-2 rounded" required>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Simpan Kamar</button>
    </form>
</div>
@endsection

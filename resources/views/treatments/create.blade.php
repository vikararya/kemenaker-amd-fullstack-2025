@extends('layouts.app')

@section('title', 'Tambah Treatment')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    
    <h1 class="text-2xl font-bold mb-4">Tambah Treatment</h1>

    <form action="{{ route('treatments.store') }}" method="POST">
        @csrf

        {{-- Nama Treatment --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Nama Treatment</label>
            <input 
                type="text" 
                name="name" 
                class="w-full border rounded p-2" 
                placeholder="Contoh: Vaksin Rabies"
                value="{{ old('name') }}"
                required
            >
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Description --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Deskripsi</label>
            <textarea 
                name="description" 
                class="w-full border rounded p-2" 
                placeholder="Deskripsi treatment (opsional)"
                rows="3"
            >{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol --}}
        <div class="flex justify-between mt-4">
            <a href="{{ route('treatments.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded">
                Kembali
            </a>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection

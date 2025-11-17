@extends('layouts.app')

@section('title', 'Tambah Hewan Baru')

@section('content')
<div class="container mx-auto w-full md:w-1/2 py-6">
    <h1 class="text-2xl font-bold mb-4">Tambah Hewan Baru</h1>

    <form action="{{ route('pets.store') }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf

        {{-- Input Hewan --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Input Hewan (Format: NAMA JENIS USIA BERAT)</label>
            <input type="text" name="raw_input" class="w-full border p-2 rounded" 
                   placeholder="Contoh: Milo Kucing 2Th 4.5kg" value="{{ old('raw_input') }}" required>
            @error('raw_input')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Pilih Pemilik --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Pemilik</label>
            <select name="owner_id" class="w-full border p-2 rounded" required>
                <option value="">-- Pilih Pemilik --</option>
                @foreach($owners as $owner)
                    <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                        {{ $owner->name }} ({{ $owner->phone }})
                    </option>
                @endforeach
            </select>
            @error('owner_id')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Simpan</button>
    </form>
</div>
@endsection

@extends('layouts.app')
@section('title','Tambah Pemilik')
@section('content')
<form action="{{ route('owners.store') }}" method="POST" class="bg-white p-6 rounded shadow w-full md:w-1/2">
  @csrf
  <div class="mb-3">
    <label class="block text-sm font-medium">Nama</label>
    <input name="name" value="{{ old('name') }}" class="mt-1 w-full border rounded p-2">
    @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>
  <div class="mb-3">
    <label class="block text-sm font-medium">Telepon</label>
    <input name="phone" value="{{ old('phone') }}" class="mt-1 w-full border rounded p-2">
    @error('phone') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>
  <div class="mb-3">
    <label class="block text-sm font-medium">Alamat</label>
    <input name="address" value="{{ old('address') }}" class="mt-1 w-full border rounded p-2">
  </div>
  <div class="mb-3">
    <label class="block text-sm font-medium">Nomor Terverifikasi?</label>
    <select name="phone_verified" class="mt-1 w-full border rounded p-2">
      <option value="0">Tidak</option>
      <option value="1">Ya</option>
    </select>
  </div>
  <button class="px-4 py-2 bg-green-600 text-white rounded">Simpan</button>
</form>
@endsection

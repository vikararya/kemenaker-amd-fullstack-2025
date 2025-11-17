@extends('layouts.app')
@section('title','Tambah Pemeriksaan')
@section('content')
<form action="{{ route('checkups.store') }}" method="POST" class="bg-white p-6 rounded shadow w-full md:w-1/2">
  @csrf

  {{-- PILIH HEWAN --}}
  <div class="mb-3">
    <label class="block text-sm font-medium">Hewan</label>
    <select name="pet_id" class="mt-1 w-full border rounded p-2" required>
      <option value="">-- Pilih Hewan --</option>
      @foreach($pets as $p)
      <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->owner->name ?? '-' }})</option>
      @endforeach
    </select>
  </div>

  {{-- PILIH TREATMENT --}}
  <div class="mb-3">
    <label class="block text-sm font-medium">Treatment</label>
   <select name="treatment_id" class="mt-1 w-full border rounded p-2" required>
    <option value="">-- Pilih Treatment --</option>
    @foreach($treatments as $t)
    <option value="{{ $t->id }}">{{ $t->name }}</option>
    @endforeach
</select>

  </div>

  {{-- TANGGAL --}}
  <div class="mb-3">
    <label class="block text-sm font-medium">Tanggal Pemeriksaan</label>
    <input type="date" name="checkup_date"
      class="mt-1 w-full border rounded p-2"
      value="{{ old('checkup_date', date('Y-m-d')) }}"
      required>
  </div>

  {{-- KELUHAN / CATATAN --}}
  <div class="mb-3">
    <label class="block text-sm font-medium">Keluhan / Catatan</label>
    <textarea name="complaint" class="mt-1 w-full border rounded p-2" required>{{ old('complaint') }}</textarea>
  </div>

  <div>
    <button class="px-4 py-2 bg-green-600 text-white rounded">Simpan</button>
  </div>
</form>
@endsection

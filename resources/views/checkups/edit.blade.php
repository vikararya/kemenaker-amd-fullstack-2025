@extends('layouts.app')
@section('title','Edit Pemeriksaan')
@section('content')
<form action="{{ route('checkups.update', $checkup->id) }}" method="POST" class="bg-white p-6 rounded shadow w-full md:w-1/2">
  @csrf @method('PUT')
  <div class="mb-3">
    <label class="block text-sm font-medium">Hewan</label>
    <select name="pet_id" class="mt-1 w-full border rounded p-2">
      @foreach($pets as $p)
        <option value="{{ $p->id }}" @if($checkup->pet_id == $p->id) selected @endif>{{ $p->name }}</option>
      @endforeach
    </select>
  </div>

  <div class="mb-3">
    <label class="block text-sm font-medium">Treatment</label>
    <input name="treatment" value="{{ old('treatment', $checkup->treatment) }}" class="mt-1 w-full border rounded p-2">
  </div>

  <div class="mb-3">
    <label class="block text-sm font-medium">Tanggal</label>
    <input type="date" name="date" value="{{ old('date', $checkup->date) }}" class="mt-1 w-full border rounded p-2">
  </div>

  <div class="mb-3">
    <label class="block text-sm font-medium">Catatan</label>
    <textarea name="notes" class="mt-1 w-full border rounded p-2">{{ old('notes', $checkup->notes) }}</textarea>
  </div>

  <div>
    <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
  </div>
</form>
@endsection

@extends('layouts.app')
@section('title','Edit Hewan')
@section('content')
<form action="{{ route('pets.update', $pet->id) }}" method="POST" class="bg-white p-6 rounded shadow w-full md:w-1/2">
  @csrf @method('PUT')

  <div class="mb-3">
    <label class="block text-sm font-medium">Nama</label>
    <input name="name" value="{{ old('name', $pet->name) }}" class="mt-1 w-full border rounded p-2">
  </div>

  <div class="mb-3">
    <label class="block text-sm font-medium">Jenis</label>
    <input name="species" value="{{ old('species', $pet->species) }}" class="mt-1 w-full border rounded p-2">
  </div>

  <div class="mb-3 grid grid-cols-2 gap-3">
    <div>
      <label class="block text-sm font-medium">Umur (tahun)</label>
      <input name="age" type="number" value="{{ old('age', $pet->age) }}" class="mt-1 w-full border rounded p-2">
    </div>
    <div>
      <label class="block text-sm font-medium">Berat (kg)</label>
      <input name="weight" value="{{ old('weight', $pet->weight) }}" class="mt-1 w-full border rounded p-2">
    </div>
  </div>

  <div class="mb-3">
    <label class="block text-sm font-medium">Pemilik</label>
    <select name="owner_id" class="mt-1 w-full border rounded p-2">
      @foreach($owners as $owner)
        <option value="{{ $owner->id }}" @if($pet->owner_id == $owner->id) selected @endif>{{ $owner->name }}</option>
      @endforeach
    </select>
  </div>

  <div class="mt-4">
    <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
  </div>
</form>
@endsection

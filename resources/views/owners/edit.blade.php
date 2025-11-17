@extends('layouts.app')

@section('content')
<h3>Edit Pemilik</h3>
<form action="{{ route('owners.update', $owner->id) }}" method="POST">
    @csrf @method('PUT')

    <label>Nama</label>
<input type="text" name="name" value="{{ $owner->name }}" class="form-control mb-2">

<label>Telepon</label>
<input type="text" name="phone" value="{{ $owner->phone }}" class="form-control mb-2">

<label>Alamat</label>
<input type="text" name="address" value="{{ $owner->address }}" class="form-control mb-2">

<label>Verifikasi Nomor?</label>
<select name="phone_verified" class="form-control mb-3">
    <option value="0" {{ !$owner->phone_verified ? 'selected' : '' }}>Tidak</option>
    <option value="1" {{ $owner->phone_verified ? 'selected' : '' }}>Ya</option>
</select>


    <button class="btn btn-primary">Update</button>
</form>
@endsection

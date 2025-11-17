@extends('layouts.app')
@section('title','Data Pemilik')
@section('content')
<div class="flex justify-between items-center mb-4">
  <h2 class="text-xl font-semibold">Data Pemilik</h2>
  <a href="{{ route('owners.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Tambah Pemilik</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
  <table class="min-w-full">
    <thead class="bg-gray-50">
      <tr>
        <th class="p-3 text-left">ID</th>
        <th class="p-3 text-left">Nama</th>
        <th class="p-3 text-left">Telepon</th>
        <th class="p-3 text-left">Alamat</th>
        <th class="p-3 text-left">Verified</th>
        <th class="p-3">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($owners as $o)
      <tr class="border-t">
        <td class="p-3">{{ $o->id }}</td>
        <td class="p-3">{{ $o->name }}</td>
        <td class="p-3">{{ $o->phone }}</td>
        <td class="p-3">{{ $o->address }}</td>
        <td class="p-3">{{ $o->phone_verified ? 'Yes' : 'No' }}</td>
        <td class="p-3">
          <a href="{{ route('owners.edit', $o->id) }}" class="text-indigo-600 mr-2">Edit</a>
          <form action="{{ route('owners.destroy', $o->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">
            @csrf @method('DELETE')
            <button class="text-red-600">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <div class="p-4">{{ $owners->links() }}</div>
</div>
@endsection

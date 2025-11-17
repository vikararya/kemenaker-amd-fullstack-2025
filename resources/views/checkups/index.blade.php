@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Data Pemeriksaan Hewan</h1>

<a href="{{ route('checkups.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah</a>

<table class="w-full mt-4 border">
    <tr class="bg-gray-200">
        <th class="p-2">Hewan</th>
        <th class="p-2">Treatment</th>
        <th class="p-2">Keluhan</th>
        <th class="p-2">Tanggal</th>
        <th class="p-2">Aksi</th>
    </tr>

    @foreach ($checkups as $c)
    <tr class="border">
        <td class="p-2">{{ $c->pet->name }}</td>
        <td class="p-2">{{ $c->treatment->name }}</td>
        <td class="p-2">{{ $c->complaint }}</td>
        <td class="p-2">{{ $c->checkup_date }}</td>
        <td class="p-2">
            <a href="{{ route('checkups.edit',$c) }}" class="text-orange-500">Edit</a>
            <form action="{{ route('checkups.destroy',$c) }}" method="POST" class="inline">
                @csrf @method('DELETE')
                <button class="text-red-600" onclick="return confirm('Hapus?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>
@endsection

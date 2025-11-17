@extends('layouts.app')

@section('title','Daftar Treatment')

@section('content')
<div class="container mx-auto py-6">

    <!-- Header & tombol tambah -->
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Treatment</h1>
        <a href="{{ route('treatments.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
            Tambah Treatment
        </a>
    </div>


    <!-- Table -->
    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="w-full table-auto border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left border-b font-medium text-gray-700">Nama</th>
                    <th class="p-3 text-left border-b font-medium text-gray-700">Deskripsi</th>
                    <th class="p-3 text-left border-b font-medium text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($treatments as $tr)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border-b text-gray-800">{{ $tr->name }}</td>
                    <td class="p-3 border-b text-gray-600">{{ $tr->description ?? '-' }}</td>
                    <td class="p-3 border-b space-x-2">
                        <a href="{{ route('treatments.edit', $tr) }}" 
                           class="text-orange-500 hover:underline">Edit</a>

                        <form action="{{ route('treatments.destroy', $tr) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline" 
                                    onclick="return confirm('Hapus treatment ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="p-3 text-center text-gray-500">Belum ada treatment</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

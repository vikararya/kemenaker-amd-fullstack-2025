@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Daftar Hewan</h1>
        <a href="{{ route('pets.create') }}" 
           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
            Tambah Hewan
        </a>
    </div>


    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 border-b">
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Jenis</th>
                    <th class="p-3 text-left">Pemilik</th>
                    <th class="p-3 text-left">Umur</th>
                                        <th class="p-3 text-left">Berat</th>
                    
                    <th class="p-3 text-left w-32">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pets as $pet)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $pet->name }}</td>
                    <td class="p-3">{{ $pet->species }}</td>

                    {{-- relasi owner --}}
                    <td class="p-3">
                        {{ $pet->owner->name ?? '-' }}
                    </td>

                    <td class="p-3">{{ $pet->umur }} th</td>
                                        <td class="p-3">{{ $pet->weight }}</td>


                    <td class="p-3 space-x-3">
                        <a href="{{ route('pets.edit', $pet->id) }}" 
                           class="text-blue-600 hover:underline">
                           Edit
                        </a>

                        <form action="{{ route('pets.destroy', $pet->id) }}" 
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Hapus data hewan ini?')"
                                class="text-red-600 hover:underline">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">
                        Belum ada data hewan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $pets->links() }}
    </div>

</div>
@endsection

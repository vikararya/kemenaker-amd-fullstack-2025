@extends('layouts.app')
@section('title','Dashboard')
@section('content')

<!-- Statistik ringkas -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
  <div class="bg-blue-100 text-blue-800 p-4 rounded shadow flex flex-col items-center">
    <div class="text-sm font-medium">Pemilik</div>
    <div class="text-3xl font-bold mt-1">{{ $totalOwners }}</div>
  </div>

  <div class="bg-green-100 text-green-800 p-4 rounded shadow flex flex-col items-center">
    <div class="text-sm font-medium">Jumlah Hewan</div>
    <div class="text-3xl font-bold mt-1">{{ $totalPets }}</div>
  </div>

  <div class="bg-yellow-100 text-yellow-800 p-4 rounded shadow flex flex-col items-center">
    <div class="text-sm font-medium">Pemeriksaan</div>
    <div class="text-3xl font-bold mt-1">{{ $totalCheckups }}</div>
  </div>
</div>

<!-- Pemeriksaan Terbaru -->
<div class="mt-8">
  <h3 class="text-lg font-semibold mb-4">Pemeriksaan Terbaru</h3>

  <div class="space-y-3">
    @forelse($recentCheckups as $c)
      <div class="bg-white p-4 rounded shadow hover:shadow-lg transition">
        <div class="flex justify-between items-center">
          <div>
            <div class="font-semibold text-gray-800">
              {{ $c->pet->name ?? '-' }} — <span class="text-gray-500">{{ $c->pet->owner->name ?? '-' }}</span>
            </div>
            <div class="text-sm text-gray-600 mt-1">
              Treatment: {{ $c->treatment->name ?? '-' }}
            </div>
          </div>
          <div class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($c->checkup_date)->format('d M Y') }}</div>
        </div>
      </div>
    @empty
      <div class="text-gray-500">Belum ada pemeriksaan terbaru.</div>
    @endforelse
  </div>
</div>

@endsection

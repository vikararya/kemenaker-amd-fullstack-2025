<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PetCare+</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-100 text-gray-800 flex">

  <!-- Sidebar -->
  <aside class="w-64 bg-blue-600 text-white flex-shrink-0 hidden md:block">
    <div class="p-6 text-center border-b border-blue-500">
      <a href="{{ route('dashboard') }}" class="text-2xl font-bold hover:text-gray-200">PetCare+</a>
    </div>

    <nav class="mt-4">
      <a href="{{ route('dashboard') }}"
         class="block py-3 px-6 hover:bg-blue-500 {{ request()->routeIs('dashboard') ? 'bg-blue-500 font-semibold' : '' }}">
        Dashboard
      </a>
       <a href="{{ route('owners.index') }}"
         class="block py-3 px-6 hover:bg-blue-500 {{ request()->routeIs('owners.*') ? 'bg-blue-500 font-semibold' : '' }}">
        Pemilik
      </a>
      <a href="{{ route('pets.index') }}"
         class="block py-3 px-6 hover:bg-blue-500 {{ request()->routeIs('pets.*') ? 'bg-blue-500 font-semibold' : '' }}">
        Data Hewan
      </a>
     
      <a href="{{ route('treatments.index') }}"
         class="block py-3 px-6 hover:bg-blue-500 {{ request()->routeIs('treatments.*') ? 'bg-blue-500 font-semibold' : '' }}">
        Treatment
      </a>
      <a href="{{ route('checkups.index') }}"
         class="block py-3 px-6 hover:bg-blue-500 {{ request()->routeIs('checkups.*') ? 'bg-blue-500 font-semibold' : '' }}">
        Pemeriksaan
      </a>
    </nav>
  </aside>

  <!-- Main Content -->
  <div class="flex-1 flex flex-col">

    <!-- Topbar -->
    <header class="bg-white border-b">
      <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
        <div class="flex items-center space-x-4">
          <button class="md:hidden p-2 rounded hover:bg-gray-200"
                  onclick="document.querySelector('aside').classList.toggle('hidden')">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>
          <h1 class="text-lg font-semibold">@yield('title', 'Dashboard')</h1>
        </div>
        <div class="flex items-center space-x-4">
          <div class="text-sm text-gray-600">Hi, Admin</div>
        </div>
      </div>
    </header>

    <!-- Alerts & Content -->
    <main class="flex-1 overflow-y-auto p-6 max-w-7xl mx-auto w-full">
      
      @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-800 rounded shadow">
          {{ session('success') }}
        </div>
      @endif

      @yield('content')
    </main>

  </div>

</body>
</html>

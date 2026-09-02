<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - @yield('title', 'Dashboard')</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

  {{-- Sidebar --}}
  <aside class="w-64 bg-gray-900 text-gray-200 flex flex-col shrink-0">
    <div class="px-6 py-5 border-b border-gray-800">
      <h2 class="text-xl font-bold text-white">Admin Panel</h2>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1">
      <a href="{{ route('news.index') }}"
        class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition
          {{ request()->routeIs('news.*') ? 'bg-indigo-600 text-white' : 'hover:bg-gray-800 text-gray-300' }}">
        📦 News
      </a>

      <a href="{{ route('contacts.index') }}"
        class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-sm font-medium transition
          {{ request()->routeIs('contacts.*') ? 'bg-indigo-600 text-white' : 'hover:bg-gray-800 text-gray-300' }}">
        <span class="flex items-center gap-2">
          🗂 Contacts
        </span>

        @if ($unreadContactsCount > 0)
          <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-red-600 text-white text-xs font-semibold">
            {{ $unreadContactsCount }}
          </span>
        @endif
      </a>

      {{-- Заглушки под будущие разделы --}}
      <span class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-gray-500 cursor-not-allowed">
        🧾 Orders <span class="text-xs">(soon)</span>
      </span>
      <span class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-gray-500 cursor-not-allowed">
        👤 Users <span class="text-xs">(soon)</span>
      </span>
    </nav>

    <div class="px-3 py-4 border-t border-gray-800">
      <div class="px-3 mb-3 text-sm text-gray-400">
        {{-- {{ auth()->user()->name }} --}}
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
          class="w-full text-left px-3 py-2 rounded-lg text-sm font-medium text-red-400 hover:bg-gray-800 transition">
          🚪 Logout
        </button>
      </form>
    </div>
  </aside>

  {{-- Main content --}}
  <div class="flex-1 flex flex-col">
    <header class="bg-white shadow-sm px-8 py-4 flex items-center justify-between">
      <h1 class="text-xl font-bold text-gray-800">@yield('title', 'Dashboard')</h1>
    </header>

    <main class="flex-1 p-8">
      @if (session()->has('success'))
        <div class="bg-green-100 text-green-800 border border-green-300 rounded-lg px-4 py-3 mb-6">
          {{ session('success') }}
        </div>
      @endif

      @yield('content')
    </main>
  </div>

</body>
</html>

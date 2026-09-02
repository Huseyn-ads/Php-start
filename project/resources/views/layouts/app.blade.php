<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Главная')  —  The Daily Wire</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;0,8..60,700;1,8..60,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #FAFAF7; color: #1A1A18; }
    .font-serif-ed { font-family: 'Source Serif 4', serif; }
  </style>
</head>
<body class="min-h-screen flex flex-col">

  {{-- Top utility bar --}}
  <div class="bg-[#1A1A18] text-[#DDD9D0] text-xs">
    <div class="max-w-6xl mx-auto px-6 py-2 flex items-center justify-between">
      <span>{{ now()->translatedFormat('l, j F Y') }}</span>
      <span class="hidden sm:inline">Независимая редакция новостей</span>
    </div>
  </div>

  {{-- Masthead --}}
  <header class="border-b border-[#DDD9D0] bg-[#FAFAF7]">
    <div class="max-w-6xl mx-auto px-6 pt-8 pb-5 text-center">
      <a href="{{ url('/') }}">
        <h1 class="font-serif-ed text-5xl md:text-6xl font-bold tracking-tight text-[#1A1A18]">The Daily Wire</h1>
      </a>
      <p class="mt-2 text-sm text-[#6B6B63] tracking-wide">Новости, которые имеют значение</p>
    </div>

    <nav class="border-t border-[#DDD9D0]">
      <div class="max-w-6xl mx-auto px-6 flex items-center justify-center gap-8 py-3 text-sm font-medium">
        <a href="{{ url('/') }}"
          class="pb-1 border-b-2 transition {{ request()->is('/') ? 'border-[#C81E3C] text-[#1A1A18]' : 'border-transparent text-[#6B6B63] hover:text-[#1A1A18]' }}">
          Новости
        </a>
        <a href="{{ route('about') }}"
          class="pb-1 border-b-2 transition {{ request()->routeIs('about') ? 'border-[#C81E3C] text-[#1A1A18]' : 'border-transparent text-[#6B6B63] hover:text-[#1A1A18]' }}">
          О нас
        </a>
        <a href="{{ route('contact') }}"
          class="pb-1 border-b-2 transition {{ request()->routeIs('contact') ? 'border-[#C81E3C] text-[#1A1A18]' : 'border-transparent text-[#6B6B63] hover:text-[#1A1A18]' }}">
          Контакты
        </a>
      </div>
    </nav>
  </header>

  {{-- Flash message --}}
  @if (session()->has('success'))
    <div class="max-w-6xl mx-auto px-6 mt-6 w-full">
      <div class="bg-[#EFF5EC] text-[#2E5B3E] border border-[#C7DEC4] rounded-lg px-4 py-3 text-sm">
        {{ session('success') }}
      </div>
    </div>
  @endif

  {{-- Page content --}}
  <main class="flex-1 max-w-6xl mx-auto px-6 py-10 w-full">
    @yield('content')
  </main>

  {{-- Footer --}}
  <footer class="border-t border-[#DDD9D0] bg-[#1A1A18] text-[#DDD9D0] mt-16">
    <div class="max-w-6xl mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
      <div>
        <h3 class="font-serif-ed text-2xl font-bold text-white mb-2">The Daily Wire</h3>
        <p class="text-sm text-[#9C9990]">Независимая редакция, которая рассказывает о главном без лишнего шума.</p>
      </div>
      <div>
        <h4 class="text-sm font-semibold text-white mb-3 uppercase tracking-wide">Разделы</h4>
        <ul class="space-y-2 text-sm text-[#9C9990]">
          <li><a href="{{ url('/') }}" class="hover:text-white transition">Новости</a></li>
          <li><a href="{{ route('about') }}" class="hover:text-white transition">О нас</a></li>
          <li><a href="{{ route('contact') }}" class="hover:text-white transition">Контакты</a></li>
        </ul>
      </div>
      <div>
        <h4 class="text-sm font-semibold text-white mb-3 uppercase tracking-wide">Контакты</h4>
        <ul class="space-y-2 text-sm text-[#9C9990]">
          <li>info@dailywire.example</li>
          <li>+994 (00) 000-00-00</li>
        </ul>
      </div>
    </div>
    <div class="border-t border-[#33322E] py-4 text-center text-xs text-[#7A7870]">
      © {{ date('Y') }} The Daily Wire. Все права защищены.
    </div>
  </footer>

</body>
</html>

@extends('layouts.app')

@section('title', 'О нас')

@section('content')

  <section class="max-w-3xl">
    <span class="inline-block text-xs font-semibold text-[#C81E3C] uppercase tracking-wide mb-3">О редакции</span>
    <h1 class="font-serif-ed text-4xl md:text-5xl font-bold leading-tight text-[#1A1A18] mb-6">
      Мы рассказываем о том, что происходит на самом деле
    </h1>
    <p class="text-lg text-[#4A4944] leading-relaxed">
      The Daily Wire — независимое издание, которое собирает и проверяет новости прежде,
      чем они попадут к читателю. Мы не гонимся за громкими заголовками — мы стремимся
      к точности и контексту.
    </p>
  </section>

  <section class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-14 pt-10 border-t border-[#DDD9D0]">
    <div>
      <div class="font-serif-ed text-4xl font-bold text-[#C81E3C] mb-2">2019</div>
      <p class="text-sm text-[#6B6B63]">Год основания редакции</p>
    </div>
    <div>
      <div class="font-serif-ed text-4xl font-bold text-[#C81E3C] mb-2">12</div>
      <p class="text-sm text-[#6B6B63]">Штатных журналистов</p>
    </div>
    <div>
      <div class="font-serif-ed text-4xl font-bold text-[#C81E3C] mb-2">40k+</div>
      <p class="text-sm text-[#6B6B63]">Читателей каждый месяц</p>
    </div>
  </section>

  <section class="grid grid-cols-1 md:grid-cols-2 gap-10 mt-14 pt-10 border-t border-[#DDD9D0]">
    <div>
      <h2 class="font-serif-ed text-2xl font-bold mb-3">Наша миссия</h2>
      <p class="text-[#4A4944] leading-relaxed">
        Давать читателю полную картину без искажений. Мы проверяем источники,
        разделяем факты и мнения и честно признаём ошибки, если они случаются.
      </p>
    </div>
    <div>
      <h2 class="font-serif-ed text-2xl font-bold mb-3">Как мы работаем</h2>
      <p class="text-[#4A4944] leading-relaxed">
        Каждая новость проходит через редактора прежде, чем попасть на сайт.
        Мы указываем источники и обновляем материалы, если появляются новые данные.
      </p>
    </div>
  </section>

  <section class="mt-14 pt-10 border-t border-[#DDD9D0]">
    <h2 class="font-serif-ed text-2xl font-bold mb-6">Редакция</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      @foreach ([
          ['name' => 'Алина Керимова', 'role' => 'Главный редактор'],
          ['name' => 'Тимур Аббасов', 'role' => 'Редактор новостей'],
          ['name' => 'Лейла Гусейнова', 'role' => 'Корреспондент'],
          ['name' => 'Эмиль Насиров', 'role' => 'Фоторедактор'],
      ] as $member)
        <div>
          <div class="aspect-square bg-[#EDEAE2]  nded-lg mb-3"></div>
          <p class="text-sm font-semibold text-[#1A1A18]">{{ $member['name'] }}</p>
          <p class="text-xs text-[#6B6B63]">{{ $member['role'] }}</p>
        </div>
      @endforeach
    </div>
  </section>

@endsection

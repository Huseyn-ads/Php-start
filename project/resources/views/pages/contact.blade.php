@extends('layouts.app')

@section('title', 'Контакты')

@section('content')

  <section class="mb-10">
    <span class="inline-block text-xs font-semibold text-[#C81E3C] uppercase tracking-wide mb-3">Связаться с нами</span>
    <h1 class="font-serif-ed text-4xl md:text-5xl font-bold leading-tight text-[#1A1A18] mb-4">
      Есть новость или вопрос?
    </h1>
    <p class="text-[#6B6B63] max-w-xl">
      Напишите нам — редакция отвечает в течение одного рабочего дня.
    </p>
  </section>

  <section class="grid grid-cols-1 lg:grid-cols-5 gap-12">

    {{-- Contact form --}}
    <div class="lg:col-span-3">

      @if ($errors->any())
        <div class="bg-red-50 text-red-700 border border-red-200 rounded-lg px-4 py-3 mb-6 text-sm space-y-1">
          @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <form action="{{ route("contact.store") }}" method="POST" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label for="name" class="block text-sm font-medium text-[#1A1A18] mb-1">Имя</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Ваше имя"
              class="w-full border border-[#DDD9D0] rounded-lg px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#2B4C7E] focus:border-[#2B4C7E] transition">
          </div>
          <div>
            <label for="email" class="block text-sm font-medium text-[#1A1A18] mb-1">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com"
              class="w-full border border-[#DDD9D0] rounded-lg px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#2B4C7E] focus:border-[#2B4C7E] transition">
          </div>
        </div>

        <div>
          <label for="title" class="block text-sm font-medium text-[#1A1A18] mb-1">Тема</label>
          <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="О чём хотите написать?"
            class="w-full border border-[#DDD9D0] rounded-lg px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#2B4C7E] focus:border-[#2B4C7E] transition">
        </div>

        <div>
          <label for="message" class="block text-sm font-medium text-[#1A1A18] mb-1">Сообщение</label>
          <textarea id="message" name="message" rows="6" placeholder="Расскажите подробнее..."
            class="w-full border border-[#DDD9D0] rounded-lg px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#2B4C7E] focus:border-[#2B4C7E] transition resize-none">{{ old('message') }}</textarea>
        </div>

        <button type="submit"
          class="bg-[#C81E3C] hover:bg-[#a91831] text-white font-semibold px-6 py-3 rounded-lg transition shadow-sm">
          Отправить сообщение
        </button>
      </form>
    </div>

    {{-- Contact info panel --}}
    <div class="lg:col-span-2">
      <div class="bg-[#1A1A18] text-[#DDD9D0] rounded-2xl p-8 space-y-6">
        <div>
          <h3 class="text-white font-semibold mb-1">Редакция</h3>
          <p class="text-sm text-[#9C9990]">info@dailywire.example</p>
        </div>
        <div>
          <h3 class="text-white font-semibold mb-1">Реклама и партнёрство</h3>
          <p class="text-sm text-[#9C9990]">ads@dailywire.example</p>
        </div>
        <div>
          <h3 class="text-white font-semibold mb-1">Телефон</h3>
          <p class="text-sm text-[#9C9990]">+994 (00) 000-00-00</p>
        </div>
        <div>
          <h3 class="text-white font-semibold mb-1">Адрес</h3>
          <p class="text-sm text-[#9C9990]">Баку, Азербайджан</p>
        </div>
        <div class="pt-4 border-t border-[#33322E]">
          <h3 class="text-white font-semibold mb-2">Мы в соцсетях</h3>
          <div class="flex gap-3 text-sm text-[#9C9990]">
            <a href="#" class="hover:text-white transition">Telegram</a>
            <span>·</span>
            <a href="#" class="hover:text-white transition">Instagram</a>
            <span>·</span>
            <a href="#" class="hover:text-white transition">X</a>
          </div>
        </div>
      </div>
    </div>

  </section>

@endsection

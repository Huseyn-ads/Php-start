@extends('layouts.app')

@section('title', 'Новости')

@section('content')

  {{-- Featured story + Latest sidebar --}}
  <section class="grid grid-cols-1 lg:grid-cols-3 gap-10 pb-10 border-b border-[#DDD9D0]">

    {{-- Featured (lead) story --}}
    @if ($featured ?? null)
      <article class="lg:col-span-2">
        <a href="{{ route('news.show', $featured->slug) }}" class="block group">
          <div class="aspect-[16/9] bg-[#EDEAE2] rounded-lg overflow-hidden mb-4">
            @if ($featured->image ?? null)
              <img src="{{ asset('storage/' . $featured->image) }}" alt="{{ $featured->title }}"
                class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-300">
            @endif
          </div>

          <span class="inline-block text-xs font-semibold text-[#C81E3C] uppercase tracking-wide mb-2">
            {{ $featured->category ?? 'Главное' }}
          </span>

          <h2 class="font-serif-ed text-3xl md:text-4xl font-bold leading-tight text-[#1A1A18] group-hover:text-[#C81E3C] transition">
            {{ $featured->title }}
          </h2>

          <p class="mt-3 text-[#4A4944] text-base leading-relaxed">
            {{ $featured->excerpt ?? Str::limit(strip_tags($featured->body ?? ''), 160) }}
          </p>

          <div class="mt-4 text-xs text-[#6B6B63] flex items-center gap-3">
            <span>{{ optional($featured->published_at)->translatedFormat('j F Y') }}</span>
            @if ($featured->author ?? null)
              <span>·</span>
              <span>{{ $featured->author }}</span>
            @endif
          </div>
        </a>
      </article>
    @endif

    {{-- Latest sidebar --}}
    <aside class="lg:col-span-1">
      <h3 class="font-serif-ed text-xl font-bold mb-4 pb-2 border-b-2 border-[#1A1A18] inline-block">Последние</h3>
      <ul class="space-y-5 mt-2">
        @forelse ($latest ?? [] as $item)
          <li>
            <a href="{{ route('news.show', $item->slug) }}" class="group flex gap-3">
              <span class="text-2xl font-serif-ed font-bold text-[#DDD9D0] group-hover:text-[#C81E3C] transition leading-none">
                {{ $loop->iteration }}
              </span>
              <div>
                <p class="text-sm font-semibold text-[#1A1A18] leading-snug group-hover:text-[#C81E3C] transition">
                  {{ $item->title }}
                </p>
                <span class="text-xs text-[#6B6B63]">{{ optional($item->published_at)->diffForHumans() }}</span>
              </div>
            </a>
          </li>
        @empty
          <li class="text-sm text-[#6B6B63]">Пока нет новостей.</li>
        @endforelse
      </ul>
    </aside>
  </section>

  {{-- News grid --}}
  <section class="pt-10">
    <h3 class="font-serif-ed text-2xl font-bold mb-6">Все новости</h3>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-10">
      @forelse ($posts ?? [] as $post)
        <article class="border-b border-[#DDD9D0] pb-6">
          <a href="{{ route('news.show', $post->slug) }}" class="block group">
            <div class="aspect-[4/3] bg-[#EDEAE2] rounded-lg overflow-hidden mb-3">
              @if ($post->image ?? null)
                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                  class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-300">
              @endif
            </div>

            <span class="inline-block text-xs font-semibold text-[#2B4C7E] uppercase tracking-wide mb-1">
              {{ $post->category ?? 'Новости' }}
            </span>

            <h4 class="font-serif-ed text-lg font-bold leading-snug text-[#1A1A18] group-hover:text-[#C81E3C] transition">
              {{ $post->title }}
            </h4>

            <p class="mt-2 text-sm text-[#6B6B63] leading-relaxed">
              {{ $post->excerpt ?? Str::limit(strip_tags($post->body ?? ''), 90) }}
            </p>

            <span class="mt-3 block text-xs text-[#6B6B63]">
              {{ optional($post->published_at)->translatedFormat('j F Y') }}
            </span>
          </a>
        </article>
      @empty
        <p class="text-sm text-[#6B6B63] col-span-full">Новостей пока нет — загляните позже.</p>
      @endforelse
    </div>

    {{-- Pagination --}}
    @if (isset($posts) && method_exists($posts, 'links'))
      <div class="mt-10">
        {{ $posts->links() }}
      </div>
    @endif
  </section>

@endsection

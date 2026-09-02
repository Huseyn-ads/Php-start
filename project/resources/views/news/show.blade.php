@extends('layouts.app')

@section('title', $news->title)

@section('content')

  <article class="max-w-3xl mx-auto">

    <a href="{{ route('home') }}" class="text-sm text-[#6B6B63] hover:text-[#1A1A18] transition">
      ← Все новости
    </a>

    <span class="inline-block text-xs font-semibold text-[#C81E3C] uppercase tracking-wide mt-6 mb-2">
      {{ $news->category ?? 'Новости' }}
    </span>

    <h1 class="font-serif-ed text-3xl md:text-5xl font-bold leading-tight text-[#1A1A18] mb-4">
      {{ $news->title }}
    </h1>

    <div class="text-sm text-[#6B6B63] mb-8">
      {{ optional($news->published_at)->translatedFormat('j F Y') }}
    </div>

    @if ($news->image)
      <div class="aspect-[16/9] bg-[#EDEAE2] rounded-lg overflow-hidden mb-8">
        <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}"
          class="w-full h-full object-cover">
      </div>
    @endif

    <div class="prose prose-lg max-w-none text-[#1A1A18] leading-relaxed whitespace-pre-line">
      {{ $news->description }}
    </div>

  </article>

@endsection

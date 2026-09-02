@extends('layouts.admin')

@section('title', 'Edit News')

@section('content')
  <div class="bg-white shadow-lg rounded-2xl p-8 max-w-2xl">

    @if ($errors->any())
      <div class="bg-red-50 text-red-700 border border-red-200 rounded-lg px-4 py-3 mb-6 text-sm space-y-1">
        @foreach ($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    @if ($news->image)
      <div class="mb-5">
        <span class="block text-sm font-medium text-gray-700 mb-1">Current image</span>
        <div class="w-40 h-28 bg-gray-100 rounded-lg overflow-hidden">
          <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-full object-cover">
        </div>
      </div>
    @endif

    <form action="{{ route('news.update', ['news' => $news]) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf
      @method('put')

      <div>
        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title', $news->title) }}" placeholder="Заголовок новости"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
          <input type="text" id="category" name="category" value="{{ old('category', $news->category) }}" placeholder="Например: Политика"
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
        </div>

        <div>
          <label for="published_at" class="block text-sm font-medium text-gray-700 mb-1">Published at</label>
          <input type="date" id="published_at" name="published_at"
            value="{{ old('published_at', optional($news->published_at)->format('Y-m-d')) }}"
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
        </div>
      </div>

      <div>
        <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">Excerpt</label>
        <input type="text" id="excerpt" name="excerpt" value="{{ old('excerpt', $news->excerpt) }}" placeholder="Короткое описание для карточки"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
      </div>

      <div>
        <label for="body" class="block text-sm font-medium text-gray-700 mb-1">Body</label>
        <textarea id="body" name="body" rows="8" placeholder="Полный текст новости"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400 resize-none">{{ old('body', $news->body) }}</textarea>
      </div>

      <div>
        <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Replace image</label>
        <input type="file" id="image" name="image" accept="image/*"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400 file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-indigo-50 file:text-indigo-700 file:text-sm">
        <p class="text-xs text-gray-500 mt-1">Оставь пустым, если не хочешь менять текущую картинку.</p>
      </div>

      <div class="pt-2 flex gap-3">
        <input type="submit" value="Update"
          class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-lg cursor-pointer transition">
        <a href="{{ route('news.index') }}"
          class="text-gray-600 hover:text-gray-800 font-medium px-5 py-2.5 rounded-lg transition">
          Cancel
        </a>
      </div>
    </form>
  </div>
@endsection

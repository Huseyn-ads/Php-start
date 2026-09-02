@extends('layouts.admin')

@section('title', 'New News')

@section('content')
  <div class="bg-white shadow-lg rounded-2xl p-8 max-w-2xl">

    @if ($errors->any())
      <div class="bg-red-50 text-red-700 border border-red-200 rounded-lg px-4 py-3 mb-6 text-sm space-y-1">
        @foreach ($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf

      <div>
        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Заголовок новости"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400">
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
          <input type="text" id="category" name="category" value="{{ old('category') }}" placeholder="Например: Политика"
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400">
        </div>

        <div>
          <label for="published_at" class="block text-sm font-medium text-gray-700 mb-1">Published at</label>
          <input type="date" id="published_at" name="published_at" value="{{ old('published_at') }}"
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400">
        </div>
      </div>

      <div>
        <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">Excerpt</label>
        <input type="text" id="excerpt" name="excerpt" value="{{ old('excerpt') }}" placeholder="Короткое описание для карточки"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400">
      </div>

      <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
        <textarea id="description" name="description" rows="8" placeholder="Полный текст новости"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400 resize-none">{{ old('body') }}</textarea>
      </div>

      <div>
        <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Image</label>
        <input type="file" id="image" name="image" accept="image/*"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400 file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-emerald-50 file:text-emerald-700 file:text-sm">
      </div>

      <div class="pt-2 flex gap-3">
        <input type="submit" value="Save News"
          class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-lg cursor-pointer transition">
        <a href="{{ route('news.index') }}"
          class="text-gray-600 hover:text-gray-800 font-medium px-5 py-2.5 rounded-lg transition">
          Cancel
        </a>
      </div>
    </form>
  </div>
@endsection

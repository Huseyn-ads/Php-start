@extends('layouts.admin')

@section('title', 'News')

@section('content')
  <div class="flex items-center justify-end mb-6">
    <a href="{{ route('news.create') }}"
      class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-lg transition">
      + Add News
    </a>
  </div>

  <div class="bg-white shadow-lg rounded-2xl overflow-hidden">
    <table class="w-full text-left border-collapse">
      <thead class="bg-gray-800 text-white">
        <tr>
          <th class="px-4 py-3">Image</th>
          <th class="px-4 py-3">Title</th>
          <th class="px-4 py-3">Category</th>
          <th class="px-4 py-3">Published</th>
          <th class="px-4 py-3">Edit</th>
          <th class="px-4 py-3">Delete</th>
        </tr>
      </thead>
      <tbody>
        @forelse ( $news as $item )
          <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
            <td class="px-4 py-3">
              <div class="w-16 h-12 bg-gray-100 rounded-md overflow-hidden">
                @if ($item->image)
                  <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                    class="w-full h-full object-cover">
                @endif
              </div>
            </td>
            <td class="px-4 py-3 font-medium text-gray-800">{{ $item->title }}</td>
            <td class="px-4 py-3">{{ $item->category ?? '—' }}</td>
            <td class="px-4 py-3 text-gray-500 text-sm">
              {{ optional($item->published_at)->format('d.m.Y') ?? '—' }}
            </td>
            <td class="px-4 py-3">
              <a href="{{ route('news.edit', ['news' => $item]) }}"
                class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-3 py-1.5 rounded-lg transition">
                Edit
              </a>
            </td>
            <td class="px-4 py-3">
              <form method="post" action="{{ route('news.delete', ['news' => $item]) }}">
                @csrf
                @method('delete')
                <input type="submit" value="Delete"
                  class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-3 py-1.5 rounded-lg cursor-pointer transition">
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="px-4 py-6 text-center text-gray-500">Новостей пока нет.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection

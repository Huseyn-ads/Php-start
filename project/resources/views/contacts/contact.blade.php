@extends('layouts.admin')

@section('title', 'Contact message')

@section('content')

  <a href="{{ route('contacts.index') }}" class="text-sm text-gray-500 hover:text-gray-800 transition">
    ← Back to messages
  </a>

  <div class="bg-white shadow-lg rounded-2xl p-8 max-w-2xl mt-6">

    <div class="flex items-start justify-between mb-6 pb-6 border-b border-gray-200">
      <div>
        <p class="text-sm text-gray-500 mt-1">
          {{ $contact->name }} · <a href="mailto:{{ $contact->email }}" class="text-indigo-600 hover:underline">{{ $contact->email }}</a>
        </p>
      </div>
      <span class="text-xs text-gray-400 whitespace-nowrap">
        {{ $contact->created_at->format('d.m.Y H:i') }}
      </span>
    </div>

    <p class="text-gray-700 leading-relaxed whitespace-pre-line break-words">
      {{ $contact->message}}
    </p>

    <div class="mt-8 pt-6 border-t border-gray-200 flex gap-3">
      <a href="mailto:{{ $contact->email }}"
        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
        Ответить на почту
      </a>
      <form method="post" action="{{ route('contacts.delete', ['contact' => $contact]) }}"
        onsubmit="return confirm('Удалить это сообщение?');">
        @csrf
        @method('delete')
        <input type="submit" value="Delete"
          class="bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-2.5 rounded-lg cursor-pointer transition">
      </form>
    </div>
  </div>

@endsection

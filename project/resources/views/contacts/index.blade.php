@extends('layouts.admin')

@section('title', 'Contacts')

@section('content')

  <div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">
      Всего сообщений: {{ $contacts->count() }}
      @if ($contacts->where('read_unread', false)->count())
        · <span class="text-red-600 font-medium">{{ $contacts->where('read_unread', false)->count() }} непрочитано</span>
      @endif
    </p>
  </div>

  <div class="bg-white shadow-lg rounded-2xl overflow-hidden">
    <table class="w-full text-left border-collapse">
      <thead class="bg-gray-800 text-white">
        <tr>
          <th class="px-4 py-3">Status</th>
          <th class="px-4 py-3">Name</th>
          <th class="px-4 py-3">Email</th>
          <th class="px-4 py-3">Subject</th>
          <th class="px-4 py-3">Received</th>
          <th class="px-4 py-3">View</th>
          <th class="px-4 py-3">Delete</th>
        </tr>
      </thead>
      <tbody>
        @forelse ( $contacts as $contact )
          <tr class="border-b border-gray-200 hover:bg-gray-50 transition {{ $contact->read_unread ? '' : 'bg-indigo-50/40' }}">
            <td class="px-4 py-3">
              @if ($contact->read_unread)
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-gray-300"></span>
              @else
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
              @endif
            </td>
            <td class="px-4 py-3 font-medium text-gray-800 {{ $contact->read_unread ? '' : 'font-semibold' }}">
              {{ $contact->name }}
            </td>
            <td class="px-4 py-3 text-gray-600">{{ $contact->email }}</td>
            <td class="px-4 py-3 text-gray-600">{{ $contact->title ?? '—' }}</td>
            <td class="px-4 py-3 text-gray-500 text-sm">{{ $contact->created_at->diffForHumans() }}</td>
            <td class="px-4 py-3">
              <a href="{{ route('contacts.show', ['contact' => $contact]) }}"
                class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-3 py-1.5 rounded-lg transition">
                Open
              </a>
            </td>
            <td class="px-4 py-3">
              <form method="post" action="{{ route('contacts.delete', ['contact' => $contact]) }}"
                onsubmit="return confirm('Удалить это сообщение?');">
                @csrf
                @method('delete')
                <input type="submit" value="Delete"
                  class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-3 py-1.5 rounded-lg cursor-pointer transition">
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="px-4 py-6 text-center text-gray-500">Сообщений пока нет.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

@endsection

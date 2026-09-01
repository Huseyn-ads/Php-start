@extends('layouts.admin')

@section('title', 'Products')

@section('content')
  <div class="flex items-center justify-end mb-6">
    <a href="{{ route('product.create') }}"
      class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-lg transition">
      + Add Product
    </a>
  </div>

  <div class="bg-white shadow-lg rounded-2xl overflow-hidden">
    <table class="w-full text-left border-collapse">
      <thead class="bg-gray-800 text-white">
        <tr>
          <th class="px-4 py-3">ID</th>
          <th class="px-4 py-3">Name</th>
          <th class="px-4 py-3">Qty</th>
          <th class="px-4 py-3">Price</th>
          <th class="px-4 py-3">Description</th>
          <th class="px-4 py-3">Edit</th>
          <th class="px-4 py-3">Delete</th>
        </tr>
      </thead>
      <tbody>
        @foreach ( $products as $product )
          <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
            <td class="px-4 py-3">{{ $product->id }}</td>
            <td class="px-4 py-3">{{ $product->name }}</td>
            <td class="px-4 py-3">{{ $product->qty }}</td>
            <td class="px-4 py-3">{{ $product->price }}</td>
            <td class="px-4 py-3">{{ $product->description }}</td>
            <td class="px-4 py-3">
              <a href="{{ route('product.edit', ['product' => $product]) }}"
                class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-3 py-1.5 rounded-lg transition">
                Edit
              </a>
            </td>
            <td class="px-4 py-3">
              <form method="post" action="{{ route('product.delete', ['product' => $product] )}}">
                @csrf
                @method('delete')
                <input type="submit" value="Delete"
                  class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-3 py-1.5 rounded-lg cursor-pointer transition">
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection

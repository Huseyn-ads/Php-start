@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
  <div class="bg-white shadow-lg rounded-2xl p-8 max-w-lg">
    <form action="{{ route('product.update', ['product' => $product] )  }}" method="POST" class="space-y-4">
      @csrf
      @method('put')

      <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
        <input type="text" id="name" name="name" placeholder="name" value="{{ $product->name }}"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
      </div>

      <div>
        <label for="qty" class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
        <input type="text" id="qty" name="qty" placeholder="Quantity" value="{{ $product->qty }}"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
      </div>

      <div>
        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price</label>
        <input type="text" id="price" name="price" placeholder="price" value="{{ $product->price }}"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
      </div>

      <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
        <input type="text" id="description" name="description" placeholder="description" value="{{ $product->description }}"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
      </div>

      <div class="pt-2 flex gap-3">
        <input type="submit" value="Update"
          class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-lg cursor-pointer transition">
        <a href="{{ route('product.index') }}"
          class="text-gray-600 hover:text-gray-800 font-medium px-5 py-2.5 rounded-lg transition">
          Cancel
        </a>
      </div>
    </form>
  </div>
@endsection

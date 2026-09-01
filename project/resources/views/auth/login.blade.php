<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Admin Panel</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex">

  {{-- Left branding panel --}}
  <div class="hidden lg:flex w-1/2 bg-gradient-to-br from-indigo-600 to-indigo-900 text-white flex-col justify-between p-12">
    <div>
      <h2 class="text-2xl font-bold">Admin Panel</h2>
    </div>
    <div>
      <h1 class="text-4xl font-bold leading-tight mb-4">Hey 👋</h1>
      <p class="text-indigo-200 max-w-sm">
        Login for manipulating with products
      </p>
    </div>
    <div class="text-sm text-indigo-300">© {{ date('Y') }} Your Company</div>
  </div>

  {{-- Right form panel --}}
  <div class="w-full lg:w-1/2 flex items-center justify-center bg-gray-50 p-6">
    <div class="w-full max-w-sm">
      <h1 class="text-2xl font-bold text-gray-800 mb-1">Login into account</h1>
      <p class="text-gray-500 text-sm mb-6">Add your data for continue</p>

      @if ($errors->any())
        <div class="bg-red-50 text-red-700 border border-red-200 rounded-lg px-4 py-3 mb-4 text-sm space-y-1">
          @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
          <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
        </div>

        <div>
          <div class="flex items-center justify-between mb-1">
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
          </div>
          <input type="password" id="password" name="password" placeholder="••••••••"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
        </div>

        <div class="flex items-center justify-between text-sm">
          <label class="flex items-center gap-2 text-gray-600">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            ------
          </label>
        </div>

        <button type="submit"
          class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg transition shadow-sm">
          Login
        </button>
      </form>

      <p class="text-center text-sm text-gray-500 mt-8">
        Not have an account yet?
        <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">Register</a>
      </p>
    </div>
  </div>

</body>
</html>

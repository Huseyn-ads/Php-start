<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Admin Panel</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex">

  {{-- Left branding panel --}}
  <div class="hidden lg:flex w-1/2 bg-gradient-to-br from-emerald-600 to-emerald-900 text-white flex-col justify-between p-12">
    <div>
      <h2 class="text-2xl font-bold">Admin Panel</h2>
    </div>
    <div>
      <h1 class="text-4xl font-bold leading-tight mb-4">Welcome 🚀</h1>
      <p class="text-emerald-200 max-w-sm">
        Create account 
      </p>
    </div>
    <div class="text-sm text-emerald-300">© {{ date('Y') }} Your Company</div>
  </div>

  {{-- Right form panel --}}
  <div class="w-full lg:w-1/2 flex items-center justify-center bg-gray-50 p-6">
    <div class="w-full max-w-sm">
      <h1 class="text-2xl font-bold text-gray-800 mb-1">Create Account</h1>
      <p class="text-gray-500 text-sm mb-6">Fill the pole</p>

      @if ($errors->any())
        <div class="bg-red-50 text-red-700 border border-red-200 rounded-lg px-4 py-3 mb-4 text-sm space-y-1">
          @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
          <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
          <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Ваше имя"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
        </div>

        <div>
          <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
          <input type="password" id="password" name="password" placeholder="••••••••"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
        </div>
        <button type="submit"
          class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-lg transition shadow-sm">
          Register
        </button>
      </form>

      <p class="text-center text-sm text-gray-500 mt-8">
        Already have an account?
        <a href="{{ route('login') }}" class="text-emerald-600 font-semibold hover:underline">Login</a>
      </p>
    </div>
  </div>

</body>
</html>

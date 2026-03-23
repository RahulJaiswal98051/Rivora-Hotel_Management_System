<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hotel App Login</title>
  @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">

  <div class="flex w-full max-w-4xl bg-white shadow-xl rounded-lg overflow-hidden">
    <!-- Left Side Image -->
    <div class="hidden md:block md:w-1/2 bg-cover bg-center" 
         style="background-image: url('templete/images/login.jpg');">
    </div>

    <!-- Right Side Form -->
    <div class="w-full md:w-1/2 p-8">
      <div class="text-center mb-6">
        <img src="{{ url('templete/images/logo-black.webp') }}" alt="Hotel Logo" class="mx-auto w-20 h-8 mb-4">
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Welcome Back</h1>
        <p class="text-gray-500 text-sm">Sign in to manage your bookings</p>
      </div>

      <!-- Login Form -->
      <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
        @csrf
        
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex justify-between items-start">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" onclick="this.parentElement.style.display='none'" class="text-red-700 hover:text-red-900 focus:outline-none ml-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex justify-between items-center">
                <span>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.style.display='none'" class="text-red-700 hover:text-red-900 focus:outline-none ml-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        <div>
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <input type="email" name="email" placeholder="you@example.com" 
                 value="{{ old('email') }}"
                 class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 focus:outline-none" required>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Password</label>
          <input type="password" name="password" placeholder="••••••••" 
                 class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 focus:outline-none" required>
        </div>

        <div class="flex items-center justify-between text-sm">
          <label class="flex items-center">
            <input type="checkbox" class="text-yellow-500 rounded">
            <span class="ml-2 text-gray-600">Remember me</span>
          </label>
          <a href="forgot-password" class="text-yellow-600 hover:underline">Forgot password?</a>
        </div>

        <button type="submit" 
                class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-lg transition">
          Sign In
        </button>
      </form>

      <!-- Divider -->
      <div class="flex items-center my-6">
        <hr class="flex-grow border-gray-300">
        <span class="px-2 text-gray-400 text-sm">OR</span>
        <hr class="flex-grow border-gray-300">
      </div>

      <!-- Google Login -->
      <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center border border-gray-300 rounded-lg py-2 px-4 hover:bg-gray-50 transition">
        <img src="https://img.icons8.com/color/24/google-logo.png" alt="Google Logo" class="mr-2">
        <span class="text-gray-700 font-medium">Sign in with Google</span>
      </a>

      <!-- Footer -->
      <p class="mt-6 text-center text-sm text-gray-500">
        Don’t have an account? 
        <a href="{{ route('signup') }}" class="text-yellow-600 hover:underline">Sign up</a>
      </p>
    </div>
  </div>

</body>
</html>

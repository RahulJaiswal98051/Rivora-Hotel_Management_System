<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Forgot Password - Hotel App</title>
  @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">

  <div class="flex w-full max-w-4xl bg-white shadow-xl rounded-lg overflow-hidden">
    <!-- Left Side Image -->
    <div class="hidden md:block md:w-1/2 bg-cover bg-center" 
         style="background-image: url('{{ url('templete/images/login.jpg') }}');">
    </div>

    <!-- Right Side Form -->
    <div class="w-full md:w-1/2 p-8">
      <div class="text-center mb-6">
        <img src="{{ url('templete/images/logo-black.webp') }}" alt="Hotel Logo" class="mx-auto w-20 h-8 mb-4">
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Forgot Your Password?</h1>
        <p class="text-gray-500 text-sm">Enter your email to receive a password reset link</p>
      </div>

      <!-- Forgot Password Form -->
      <form action="{{ route('forgot-password.submit') }}" method="POST" class="space-y-5">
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

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.style.display='none'" class="text-green-700 hover:text-green-900 focus:outline-none ml-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
          <input type="email" name="email" placeholder="you@example.com" 
                 value="{{ old('email') }}"
                 class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 focus:border-transparent focus:outline-none" required>
        </div>

        <button type="submit" 
                class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-3 px-4 rounded-lg transition duration-200">
          Send Password Reset Link
        </button>
      </form>

      <!-- Back to Login -->
      <div class="mt-6 text-center">
        <a href="{{ route('login') }}" class="text-yellow-600 hover:underline text-sm font-medium">
          ← Back to Login
        </a>
      </div>
    </div>
  </div>

</body>
</html>


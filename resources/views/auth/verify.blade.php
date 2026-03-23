<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Verify Your Email - Rivora Luxury Hotel</title>
  @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">

  <div class="flex w-full max-w-4xl bg-white shadow-xl rounded-lg overflow-hidden">
    <!-- Left Side Image -->
    <div class="hidden md:block md:w-1/2 bg-cover bg-center relative" style="background-image: url('{{ url('templete/images/signup.jpg') }}');">
      <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent"></div>
      <div class="absolute bottom-12 left-8 right-8 text-white">
        <h2 class="text-3xl font-bold mb-2">Verify Your Email</h2>
        <p class="text-gray-200 text-sm">Complete your registration to start booking your luxurious stay at Rivora.</p>
      </div>
    </div>

    <!-- Right Side Form -->
    <div class="w-full md:w-1/2 p-8 md:p-12">
      <div class="text-center mb-8">
        <img src="{{ url('templete/images/logo-black.webp') }}" alt="Hotel Logo" class="mx-auto w-20 h-8 mb-4">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-yellow-100 rounded-full mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Verify Your Email Address</h1>
        <p class="text-gray-500 text-sm mt-2">We've sent a verification link to your email</p>
      </div>

      <!-- Success Message -->
      @if (session('resent'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm mb-6 flex items-center justify-between">
          <div class="flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ __('A fresh verification link has been sent to your email address.') }}
          </div>
          <button type="button" onclick="this.parentElement.style.display='none'" class="text-green-700 hover:text-green-900 focus:outline-none ml-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
          </button>
        </div>
      @endif

      <!-- Main Content -->
      <div class="text-center mb-8">
        <p class="text-gray-600 text-sm leading-relaxed">
          {{ __('Before proceeding, please check your email for a verification link.') }}
          {{ __('If you did not receive the email') }}, you can request another verification link.
        </p>
      </div>

      <!-- Resend Form -->
      <form action="{{ route('verification.resend') }}" method="POST" class="space-y-4">
        @csrf
        <button type="submit" 
                class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          {{ __('Resend Verification Email') }}
        </button>
      </form>

      <!-- Logout Link -->
      <div class="mt-6 text-center">
        {{-- <form action="{{ route('logout') }}" method="POST" class="inline">
          @csrf --}}
          <a href="{{ route('logout') }}" class="text-sm text-gray-500 hover:text-gray-700 underline">
            {{ __('Sign out') }}
          </a>
      </div>

      <!-- Footer -->
      <p class="mt-8 text-center text-sm text-gray-500">
        Having trouble? 
        <a href="" class="text-yellow-600 hover:underline">Contact Support</a>
      </p>
    </div>
  </div>

</body>
</html>

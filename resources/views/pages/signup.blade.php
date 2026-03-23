<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hotel App Register</title>
  @vite('resources/css/app.css')
</head>
<div class="md:min-h-screen flex items-center justify-center p-4">
      <div class="max-w-4xl mx-auto shadow-[0_2px_10px_-3px_rgba(14,14,14,0.3)] rounded-xl overflow-hidden">
        <div class="grid md:grid-cols-5 items-center">
          <div class="md:col-span-2 max-md:order-1 relative  overflow-hidden w-full h-full">
            <div class="md:aspect-[6/10] max-sm:aspect-[6/7]">
              <img src="{{ url('templete/images/signup.jpg') }}" class="w-full h-full object-cover" alt="signup-image" />
            </div>
            <div class="absolute inset-0 m-auto flex items-end justify-center max-md:text-center">
              <div class="bg-gradient-to-t from-black/50 via-black/50 to-transparent p-6 w-full">
                <div class="max-w-md mx-auto">
                  <h1 class="text-white text-3xl font-semibold">Experience Comfort & Elegance</h1>
                  <p class="text-slate-300 text-[15px] font-medium mt-6 leading-relaxed">
                    Create your free account today and enjoy seamless bookings, exclusive member discounts, and personalized stays designed just for you.
                    <br /><br />
                   Sign up now and let your next getaway begin with us.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <div class="md:col-span-3 w-full p-6 md:p-8 max-w-lg mx-auto">
            <form method="POST" action="{{ route('signupSubmit') }}" enctype="multipart/form-data">
              @csrf
              
            <div class="mb-8">
              <h1 class="text-slate-900 text-2xl font-bold">Register Now</h1>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-y-6">
              <div>
                <label class="text-slate-900 text-sm font-medium mb-2 block">Name</label>
                <div class="relative flex items-center">
                  <input name="name" type="text" required value="{{ old('name') }}" class="text-slate-900 bg-white border border-gray-300 w-full text-sm pl-4 pr-8 py-2.5 rounded-md outline-blue-500" placeholder="Enter name" />
                  <svg xmlns="http://www.w3.org/2000/svg" fill="#bbb" stroke="#bbb" class="w-4 h-4 absolute right-4" viewBox="0 0 24 24">
                    <circle cx="10" cy="7" r="6" data-original="#000000"></circle>
                    <path d="M14 15H6a5 5 0 0 0-5 5 3 3 0 0 0 3 3h12a3 3 0 0 0 3-3 5 5 0 0 0-5-5zm8-4h-2.59l.3-.29a1 1 0 0 0-1.42-1.42l-2 2a1 1 0 0 0 0 1.42l2 2a1 1 0 0 0 1.42 0 1 1 0 0 0 0-1.42l-.3-.29H22a1 1 0 0 0 0-2z" data-original="#000000"></path>
                  </svg>
                </div>
              </div>
              <div>
                <label class="text-slate-900 text-sm font-medium mb-2 block">Email Id</label>
                <div class="relative flex items-center">
                  <input name="email" type="email" required value="{{ old('email') }}" class="text-slate-900 bg-white border border-gray-300 w-full text-sm pl-4 pr-8 py-2.5 rounded-md outline-blue-500" placeholder="Enter email" />
                  <svg xmlns="http://www.w3.org/2000/svg" fill="#bbb" stroke="#bbb" class="w-4 h-4 absolute right-4" viewBox="0 0 682.667 682.667">
                    <defs>
                      <clipPath id="a" clipPathUnits="userSpaceOnUse">
                        <path d="M0 512h512V0H0Z" data-original="#000000"></path>
                      </clipPath>
                    </defs>
                    <g clip-path="url(#a)" transform="matrix(1.33 0 0 -1.33 0 682.667)">
                      <path fill="none" stroke-miterlimit="10" stroke-width="40" d="M452 444H60c-22.091 0-40-17.909-40-40v-39.446l212.127-157.782c14.17-10.54 33.576-10.54 47.746 0L492 364.554V404c0 22.091-17.909 40-40 40Z" data-original="#000000"></path>
                      <path d="M472 274.9V107.999c0-11.027-8.972-20-20-20H60c-11.028 0-20 8.973-20 20V274.9L0 304.652V107.999c0-33.084 26.916-60 60-60h392c33.084 0 60 26.916 60 60v196.653Z" data-original="#000000"></path>
                    </g>
                  </svg>
                </div>
              </div>
              <div>
                <label class="text-slate-900 text-sm font-medium mb-2 block">Password</label>
                <div class="relative flex items-center">
                  <input name="password" type="password" required class="text-slate-900 bg-white border border-gray-300 w-full text-sm pl-4 pr-8 py-2.5 rounded-md outline-blue-500" placeholder="Enter password" />
                </div>
              </div>
              <div>
                <label class="text-slate-900 text-sm font-medium mb-2 block">Confirm Password</label>
                <div class="relative flex items-center">
                  <input name="password_confirmation" type="password" required class="text-slate-900 bg-white border border-gray-300 w-full text-sm pl-4 pr-8 py-2.5 rounded-md outline-blue-500" placeholder="Confirm password" />
                </div>
              </div>

              <div>
                <label class="text-slate-900 text-sm font-medium mb-2 block">Profile</label>
                <div class="relative flex items-center">
                  <input name="profile" type="file" required class="text-slate-900 bg-white border border-gray-300 w-full text-sm pl-4 pr-8 py-2.5 rounded-md outline-blue-500" placeholder="Choose a profile picture" />
                </div>
              </div>

              <div class="flex items-center">
                <input id="remember-me" name="remember-me" type="checkbox" required  default="checked" class="h-4 w-4 shrink-0 text-blue-600 focus:ring-blue-500 border-gray-300 rounded " />
                <label for="remember-me" class="ml-3 block text-sm text-slate-600">
                  I accept the <a href="javascript:void(0);" class="text-yellow-600 font-medium hover:underline ml-1">Terms and Conditions</a>
                </label>
              </div>
            </div>

            <div class="mt-8">
              <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-lg transition">
                Create an account
              </button>
            </div>
            <p class="text-slate-600 text-sm mt-6 text-center">Already have an account? <a href="{{ route('login') }}" class="text-yellow-600 hover:underline">Login here</a></p>
          </form>
          </div>
        </div>
      </div>
    </div>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Registration - e-commerce</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .bg-custom {
      background-image: url("{{ asset('images/image9.jpg') }}");
      background-repeat: no-repeat;
      background-position: center center;
      background-attachment: fixed;
      background-size: cover;
    }
  </style>
</head>
<body class="bg-custom min-h-screen text-white">

  <section class="py-12 md:py-20">
    <div class="container mx-auto px-4">
      <div class="flex justify-center">
        <div class="w-full max-w-md">
          <div class="bg-gray-900/90 backdrop-blur-sm border border-gray-700 rounded-lg shadow-xl">
            <div class="p-6 md:p-8">
              
              <!-- Logo -->
              <div class="text-center mb-6">
                <a href="#!" class="inline-block">
                  <img src="{{ asset('images/image6.png') }}" alt="Logo" class="w-64 h-auto mx-auto">
                </a>
              </div>
              
              <!-- Header -->
              <h2 class="text-sm font-normal text-center text-white mb-6">Sign up to your account</h2>

              <!-- Error Message -->
              @if (session('error'))
                <div class="bg-red-600/90 border border-red-500 text-white px-4 py-3 rounded mb-4" role="alert">
                  {{ session('error') }}
                </div>
              @endif

              <!-- Registration Form -->
              <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <div class="space-y-4">
                  
                  <!-- Name Field -->
                  <div>
                    <div class="relative">
                      <input 
                        type="text" 
                        name="name" 
                        id="name" 
                        value="{{ old('name') }}"
                        class="peer w-full px-3 pt-6 pb-2 bg-slate-600 text-black border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-gray-700 focus:text-white placeholder-transparent @error('name') border-red-500 ring-2 ring-red-500 @enderror" 
                        placeholder="Enter Name" 
                        required
                      >
                      <label 
                        for="name" 
                        class="absolute left-3 top-2 text-xs text-gray-300 transition-all duration-200 peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:top-2 peer-focus:text-xs peer-focus:text-blue-400"
                      >
                        {{ __('Name') }}
                      </label>
                    </div>
                    @error('name')
                      <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                  </div>

                  <!-- Email Field -->
                  <div>
                    <div class="relative">
                      <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        value="{{ old('email') }}"
                        class="peer w-full px-3 pt-6 pb-2 bg-slate-600 text-black border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-gray-700 focus:text-white placeholder-transparent @error('email') border-red-500 ring-2 ring-red-500 @enderror" 
                        placeholder="Email" 
                        required
                      >
                      <label 
                        for="email" 
                        class="absolute left-3 top-2 text-xs text-gray-300 transition-all duration-200 peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:top-2 peer-focus:text-xs peer-focus:text-blue-400"
                      >
                        {{ __('Email Address') }}
                      </label>
                    </div>
                    @error('email')
                      <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                  </div>

                  <!-- Password Field -->
                  <div>
                    <div class="relative">
                      <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        class="peer w-full px-3 pt-6 pb-2 bg-slate-600 text-black border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-gray-700 focus:text-white placeholder-transparent @error('password') border-red-500 ring-2 ring-red-500 @enderror" 
                        placeholder="Password" 
                        required
                      >
                      <label 
                        for="password" 
                        class="absolute left-3 top-2 text-xs text-gray-300 transition-all duration-200 peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:top-2 peer-focus:text-xs peer-focus:text-blue-400"
                      >
                        {{ __('Password') }}
                      </label>
                    </div>
                    @error('password')
                      <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                  </div>

                  <!-- Confirm Password Field -->
                  <div>
                    <div class="relative">
                      <input 
                        type="password" 
                        name="password_confirmation" 
                        id="password_confirmation" 
                        class="peer w-full px-3 pt-6 pb-2 bg-slate-600 text-black border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-gray-700 focus:text-white placeholder-transparent @error('password_confirmation') border-red-500 ring-2 ring-red-500 @enderror" 
                        placeholder="Confirm Password" 
                        required
                      >
                      <label 
                        for="password_confirmation" 
                        class="absolute left-3 top-2 text-xs text-gray-300 transition-all duration-200 peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:top-2 peer-focus:text-xs peer-focus:text-blue-400"
                      >
                        {{ __('Confirm Password') }}
                      </label>
                    </div>
                    @error('password_confirmation')
                      <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                  </div>

                  <!-- Submit Button -->
                  <div class="pt-2">
                    <button 
                      type="submit" 
                      class="w-full bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-500/50 text-white font-medium py-3 px-4 rounded-md transition-all duration-200 transform hover:scale-[1.02] focus:outline-none"
                    >
                      {{ __('Register') }}
                    </button>
                  </div>

                  <!-- Login Link -->
                  <div class="text-center">
                    <p class="text-gray-200 text-sm">
                      Have an account?
                      <a href="{{ route('login') }}" class="text-blue-400 hover:text-blue-300 transition-colors duration-200 font-medium">
                        Sign in
                      </a>
                    </p>
                  </div>

                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

</body>
</html>
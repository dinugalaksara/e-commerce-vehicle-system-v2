<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Vehicle Management System</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .bg-custom {
      background-image: url("{{ asset('images/image8.jpg') }}");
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
          <div class="bg-gray-900/90 backdrop-blur-sm border border-gray-700 rounded-lg shadow-xl mt-5">
            <div class="p-6 md:p-8">

              <!-- Logo -->
              <div class="text-center mb-6">
                <a href="#" class="inline-block">
                  <img src="{{ asset('images/image6.png') }}" alt="Logo" class="w-64 h-auto mx-auto">
                </a>
              </div>

              <!-- Sign In Header -->
              <h2 class="text-sm font-normal text-center text-gray-400 mb-6 tracking-wider">SIGN IN</h2>

              <!-- Form -->
              <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <!-- Error Message -->
                @if(session('error'))
                  <div class="bg-red-600/90 border border-red-500 text-white px-4 py-3 rounded mb-4" role="alert"> 
                    {{ session('error') }}
                  </div>
                @endif

                <div class="space-y-4">
                  <!-- Email Field -->
                  <div>
                    <div class="relative">
                      <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        class="peer w-full px-3 pt-6 pb-2 bg-gray-700 text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-transparent @error('email') border-red-500 ring-2 ring-red-500 @enderror" 
                        placeholder="name@example.com" 
                        required
                      >
                      <label 
                        for="email" 
                        class="absolute left-3 top-2 text-xs text-gray-400 transition-all duration-200 peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:top-2 peer-focus:text-xs peer-focus:text-blue-400"
                      >
                        Email Address
                      </label>
                    </div>
                    @error('email')
                      <span class="text-red-400 text-sm mt-1 block">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>

                  <!-- Password Field -->
                  <div>
                    <div class="relative">
                      <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        class="peer w-full px-3 pt-6 pb-2 bg-gray-700 text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-transparent @error('password') border-red-500 ring-2 ring-red-500 @enderror" 
                        placeholder="Password" 
                        required
                      >
                      <label 
                        for="password" 
                        class="absolute left-3 top-2 text-xs text-gray-400 transition-all duration-200 peer-placeholder-shown:text-base peer-placeholder-shown:top-4 peer-focus:top-2 peer-focus:text-xs peer-focus:text-blue-400"
                      >
                        Password
                      </label>
                    </div>
                    @error('password')
                      <span class="text-red-400 text-sm mt-1 block">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>

                  <!-- Remember & Forgot Password -->
                  <div class="flex items-center justify-between">
                    <div class="flex items-center">
                      <input 
                        type="checkbox" 
                        name="remember" 
                        id="rememberMe" 
                        value="1"
                        class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-2"
                      >
                      <label for="rememberMe" class="ml-2 text-sm text-gray-400">
                        Keep me logged in
                      </label>
                    </div>
                    <a href="#" class="text-sm text-blue-400 hover:text-blue-300 transition-colors duration-200">
                      Forgot password?
                    </a>
                  </div>

                  <!-- Submit Button -->
                  <div class="pt-2">
                    <button 
                      type="submit" 
                      class="w-full bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-500/50 text-white font-medium py-3 px-4 rounded-md transition-all duration-200 transform hover:scale-[1.02] focus:outline-none"
                    >
                      Login
                    </button>
                  </div>

                  <!-- Register Link -->
                  <div class="text-center">
                    <p class="text-gray-400 text-sm">
                      Don't have an account? 
                      <a href="{{ route('register') }}" class="text-blue-400 hover:text-blue-300 transition-colors duration-200 font-medium">
                        Sign up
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
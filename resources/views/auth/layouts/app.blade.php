<!DOCTYPE html>
<html>
<head>
    <title>App Layout</title>
</head>
<body>
    <div class="container">
        @yield('content')
    </div>


    <nav class="bg-gray-800 p-4 text-white flex justify-between">
        <div>
            <a href="{{ route('dashboard') }}" class="mr-4">Dashboard</a>
        </div>
        
        <div>
            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn bg-blue-600 px-3 py-1 rounded">Admin Panel</a>
                @endif
            @endauth
        </div>
    </nav>

</body>
</html>

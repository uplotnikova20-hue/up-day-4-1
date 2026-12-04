<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/bootstrap.css')}}">
    <title>('title', 'Учись.РФ')</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">Учусь.РФ</a>
            @if(session('user_id'))
                <div class="ms-auto d-flex align-items-center">
                    <span class="text-white me-3">
                        <i class="bi bi-person-circle"></i> {{ session('user_name') }}
                    </span>
                    @if(session('user_role') === 'admin')
                        <a href="{{ route('admin.index') }}" class="btn btn-outline-light btn-sm me-2">Админ панель</a>
                    @endif
                    <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm">Выход</a>
                </div>
            @endif
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>


    <script src="{{asset('js/bootstrap.js')}}"></script>
</body>
</html>
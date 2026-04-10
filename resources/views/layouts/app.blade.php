<!DOCTYPE html>
<html>
<head>
    <title>Hệ thống Quản lý</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    @if(Auth::check())
        <form action="{{ route('logout') }}" method="POST"> @csrf <button class="btn btn-sm btn-danger">Đăng xuất</button></form>
    @endif
    <hr>
    @yield('content')
</body>
</html>
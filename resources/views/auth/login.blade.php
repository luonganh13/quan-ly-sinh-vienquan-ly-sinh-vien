@extends('layouts.app')
@section('content')
<h2>Đăng nhập</h2>
<form action="{{ route('login') }}" method="POST">
    @csrf
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Mật khẩu" required>
    <button class="btn btn-primary">Đăng nhập</button>
    <a href="{{ route('register') }}">Chưa có tài khoản? Đăng ký</a>
</form>
@endsection
@extends('layouts.app')
@section('content')
<h2>Đăng ký</h2>
<form action="{{ route('register') }}" method="POST">
    @csrf
    <input type="text" name="name" class="form-control mb-2" placeholder="Họ tên" required>
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Mật khẩu" required>
    <button class="btn btn-success">Đăng ký</button>
</form>
@endsection
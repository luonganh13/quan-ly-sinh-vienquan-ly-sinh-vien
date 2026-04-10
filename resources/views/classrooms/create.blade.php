@extends('layouts.app')
@section('content')
<h2>Thêm lớp học</h2>
<form action="{{ route('classrooms.store') }}" method="POST">
    @csrf
    <input type="text" name="name" class="form-control mb-2" placeholder="Tên lớp" required>
    <input type="text" name="description" class="form-control mb-2" placeholder="Mô tả">
    <button class="btn btn-primary">Lưu</button>
</form>
@endsection
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h3>Chỉnh sửa thông tin lớp học</h3>
        <hr>
        <!-- Route update yêu cầu phương thức PUT hoặc PATCH -->
        <form action="{{ route('classrooms.update', $classroom->id) }}" method="POST">
            @csrf
            @method('PUT') <!-- Đây là dòng bắt buộc để Laravel hiểu là lệnh cập nhật -->

            <div class="mb-3">
                <label class="form-label">Tên lớp học:</label>
                <input type="text" name="name" class="form-control" value="{{ $classroom->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả:</label>
                <textarea name="description" class="form-control" rows="3">{{ $classroom->description }}</textarea>
            </div>

            <button type="submit" class="btn btn-warning">Cập nhật thay đổi</button>
            <a href="{{ route('classrooms.index') }}" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>
@endsection
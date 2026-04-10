@extends('layouts.app')
@section('content')
<h2>Danh sách lớp học</h2>
<a href="{{ route('classrooms.create') }}" class="btn btn-primary mb-3">Thêm lớp mới</a>
<table class="table table-bordered">
    <thead><tr><th>ID</th><th>Tên lớp</th><th>Mô tả</th><th>Hành động</th></tr></thead>
    <tbody>
        @foreach($classrooms as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->description }}</td>
            <td>
                <a href="{{ route('classrooms.edit', $item->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                <form action="{{ route('classrooms.destroy', $item->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $classrooms->links() }}
@endsection
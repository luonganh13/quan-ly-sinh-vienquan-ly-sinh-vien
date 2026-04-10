<?php
namespace App\Http\Controllers;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller {
    public function index() {
        $classrooms = Classroom::paginate(5); // Phân trang 5 mục
        return view('classrooms.index', compact('classrooms'));
    }
    public function create() { return view('classrooms.create'); }
    public function store(Request $request) {
        Classroom::create($request->all()); // Eloquent thêm mới
        return redirect()->route('classrooms.index');
    }
    public function edit(Classroom $classroom) { return view('classrooms.edit', compact('classroom')); }
    public function update(Request $request, Classroom $classroom) {
        $classroom->update($request->all()); // Eloquent cập nhật
        return redirect()->route('classrooms.index');
    }
    public function destroy(Classroom $classroom) {
        $classroom->delete(); // Eloquent xóa
        return redirect()->route('classrooms.index');
    }
}
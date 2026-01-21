<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Classes;
use App\Models\Course;
use Illuminate\Http\Request;

class ClassController extends Controller {
    public function index() {
        $classes = Classes::with('course')->orderBy('id', 'desc')->paginate(10);
        return view('admin.classes.index', compact('classes'));
    }

    public function create() {
        $courses = Course::all();
        return view('admin.classes.form', compact('courses'));
    }

    public function store(Request $request) {
        $data = $request->validate(['name' => 'required', 'course_id' => 'nullable', 'schedule' => 'required', 'teacher' => 'required']);
        Classes::create($data);
        return redirect()->route('admin.classes.index')->with('success', 'Thêm lớp học thành công!');
    }

    public function edit($id) {
        $class = Classes::findOrFail($id);
        $courses = Course::all();
        return view('admin.classes.form', compact('class', 'courses'));
    }

    public function update(Request $request, $id) {
        $class = Classes::findOrFail($id);
        $data = $request->validate(['name' => 'required', 'course_id' => 'nullable', 'schedule' => 'required', 'teacher' => 'required']);
        $class->update($data);
        return redirect()->route('admin.classes.index')->with('success', 'Cập nhật lớp học thành công!');
    }
    
    public function destroy($id) {
        Classes::destroy($id);
        return back()->with('success', 'Đã xóa lớp học!');
    }
}
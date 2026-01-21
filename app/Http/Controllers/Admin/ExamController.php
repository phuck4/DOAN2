<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Course;
use Illuminate\Http\Request;

class ExamController extends Controller {
    public function index() {
        $exams = Exam::with('course')->orderBy('exam_date', 'desc')->paginate(10);
        return view('admin.exams.index', compact('exams'));
    }
    public function create() {
        $courses = Course::all();
        return view('admin.exams.form', compact('courses'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required', 'course_id' => 'required',
            'exam_date' => 'required|date', 'exam_time' => 'required',
            'room' => 'nullable', 'note' => 'nullable'
        ]);
        Exam::create($data);
        return redirect()->route('admin.exams.index')->with('success', 'Thêm kỳ thi thành công!');
    }
    public function edit($id) {
        $exam = Exam::findOrFail($id);
        $courses = Course::all();
        return view('admin.exams.form', compact('exam', 'courses'));
    }
    public function update(Request $request, $id) {
        $exam = Exam::findOrFail($id);
        $data = $request->validate([
            'name' => 'required', 'course_id' => 'required',
            'exam_date' => 'required|date', 'exam_time' => 'required',
            'room' => 'nullable', 'note' => 'nullable'
        ]);
        $exam->update($data);
        return redirect()->route('admin.exams.index')->with('success', 'Cập nhật kỳ thi thành công!');
    }
    public function destroy($id) {
        Exam::destroy($id);
        return back()->with('success', 'Đã xóa kỳ thi!');
    }
}
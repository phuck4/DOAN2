<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Timetable;
use App\Models\Classes;
use Illuminate\Http\Request;

class TimetableController extends Controller {
    public function index() {
        $timetables = Timetable::with('class')->orderBy('date', 'desc')->paginate(10);
        return view('admin.timetables.index', compact('timetables'));
    }
    public function create() {
        $classes = Classes::all();
        return view('admin.timetables.form', compact('classes'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'class_id' => 'required', 'date' => 'required|date',
            'start_time' => 'required', 'end_time' => 'required', 'content' => 'nullable'
        ]);
        Timetable::create($data);
        return redirect()->route('admin.timetables.index')->with('success', 'Thêm lịch học thành công!');
    }
    public function edit($id) {
        $timetable = Timetable::findOrFail($id);
        $classes = Classes::all();
        return view('admin.timetables.form', compact('timetable', 'classes'));
    }
    public function update(Request $request, $id) {
        $timetable = Timetable::findOrFail($id);
        $data = $request->validate([
            'class_id' => 'required', 'date' => 'required|date',
            'start_time' => 'required', 'end_time' => 'required', 'content' => 'nullable'
        ]);
        $timetable->update($data);
        return redirect()->route('admin.timetables.index')->with('success', 'Cập nhật lịch học thành công!');
    }
    public function destroy($id) {
        Timetable::destroy($id);
        return back()->with('success', 'Đã xóa lịch học!');
    }
}
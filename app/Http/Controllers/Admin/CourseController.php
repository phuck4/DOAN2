<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Hiển thị danh sách khóa học
    public function index()
    {
        // Lấy tất cả khóa học, sắp xếp mới nhất lên đầu, phân trang 5 khóa/trang
        $courses = Course::orderBy('id', 'desc')->paginate(5);
        return view('admin.courses.index', compact('courses'));
    }

    // 1. Hiển thị Form thêm mới
    public function create()
    {
        return view('admin.courses.create');
    }

    // 2. Xử lý lưu dữ liệu vào CSDL
    public function store(Request $request)
    {
        // Validate dữ liệu (Kiểm tra tính hợp lệ)
        $request->validate([
            'name' => 'required|max:200',
            'tuition_fee' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'status' => 'required',
            // Ảnh là tùy chọn, phải là file ảnh (jpg, png...)
            'image_file' => 'nullable|image|max:2048' 
        ]);

        // Tạo đối tượng khóa học mới
        $course = new Course();
        $course->name = $request->name;
        $course->description = $request->description;
        $course->start_date = $request->start_date;
        $course->tuition_fee = $request->tuition_fee;
        $course->status = $request->status;

        // Xử lý upload ảnh (Nếu có chọn file)
        if ($request->hasFile('image_file')) {
            // Lưu file vào thư mục public/uploads
            $file = $request->file('image_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
            
            // Lưu đường dẫn vào CSDL
            $course->image = '/uploads/' . $fileName;
        }

        $course->save(); // Lưu vào bảng courses

        return redirect()->route('admin.courses.index')->with('success', 'Thêm khóa học mới thành công!');
    }

    // 3. Hiển thị Form sửa (Lấy thông tin cũ đổ ra form)
    public function edit($id)
    {
        $course = Course::findOrFail($id); // Tìm khóa học, nếu không thấy thì báo lỗi 404
        return view('admin.courses.edit', compact('course'));
    }

    // 4. Xử lý cập nhật dữ liệu
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:200',
            'tuition_fee' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'status' => 'required',
            'image_file' => 'nullable|image|max:2048'
        ]);

        $course = Course::findOrFail($id);
        
        // Cập nhật thông tin
        $course->name = $request->name;
        $course->description = $request->description;
        $course->start_date = $request->start_date;
        $course->tuition_fee = $request->tuition_fee;
        $course->status = $request->status;

        // Nếu có chọn ảnh mới thì upload và lưu đè ảnh cũ
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
            
            $course->image = '/uploads/' . $fileName;
        }

        $course->save();

        return redirect()->route('admin.courses.index')->with('success', 'Cập nhật khóa học thành công!');
    }

    // 5. Xóa khóa học
    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete(); // Xóa khỏi CSDL

        return redirect()->route('admin.courses.index')->with('success', 'Đã xóa khóa học thành công!');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Registration;
use App\Models\Course;
use App\Models\Student;
use App\Mail\RegistrationSuccess; // Gọi class Mail vừa tạo

class RegistrationController extends Controller
{
    // 1. Hiển thị form đăng ký
    public function create(Request $request)
    {
        // Lấy danh sách khóa ĐANG MỞ (status = open)
        $courses = Course::where('status', 'open')->orderBy('start_date', 'desc')->get();
        
        // Lấy ID khóa học nếu người dùng bấm từ trang chủ (để selected sẵn)
        $selectedCourseId = $request->query('course_id');
        
        // Lấy thông tin học viên (nếu có) để điền sẵn vào form
        $student = Auth::user()->student;

        return view('pages.register_course', compact('courses', 'selectedCourseId', 'student'));
    }

    // 2. Xử lý đăng ký (POST)
    public function store(Request $request)
    {
        // Validate dữ liệu đầu vào
        $request->validate([
            'full_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'course_id' => 'required|exists:courses,id'
        ], [
            'course_id.required' => 'Vui lòng chọn khóa học.'
        ]);

        $user = Auth::user();
        
        // Cập nhật hoặc Tạo mới hồ sơ Học viên
        // Nếu user đã có hồ sơ student -> cập nhật. Nếu chưa -> tạo mới.
        $student = Student::updateOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address
            ]
        );

        // Kiểm tra số lượng khóa học
        $count = Registration::where('student_id', $student->id)->count();
        if ($count >= 2) {
            return back()->with('error', 'Bạn chỉ được đăng ký tối đa 2 khóa học cùng lúc!');
        }

        // Kiểm tra trùng khóa học
        $exists = Registration::where('student_id', $student->id)
                              ->where('course_id', $request->course_id)
                              ->exists();

        if ($exists) {
            return back()->with('error', 'Bạn đã đăng ký khóa học này rồi.');
        }

        // Lưu đăng ký
        $registration = Registration::create([
            'student_id' => $student->id,
            'course_id' => $request->course_id
        ]);

        // Gửi Email
        try {
            Mail::to($student->email)->send(new RegistrationSuccess($registration));
        } catch (\Exception $e) {
            // Ghi log lỗi mail nếu cần, nhưng không chặn người dùng
        }

        return redirect()->route('student.myCourses')->with('success', 'Đăng ký thành công! Vui lòng kiểm tra email.');
    }

    public function cancel($id)
    {
        $reg = Registration::where('id', $id)
                           ->where('student_id', Auth::user()->student->id)
                           ->firstOrFail();

        if ($reg->status == 'approved') {
            return back()->with('error', 'Khóa học đã được duyệt và xếp lớp. Vui lòng liên hệ trung tâm nếu cần hỗ trợ.');
        }

        $reg->delete();
        return back()->with('success', 'Đã hủy đăng ký khóa học.');
    }
}
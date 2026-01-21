<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentManagerController extends Controller
{
    // 1. Xem danh sách học viên
    public function index()
    {
        // Lấy danh sách học viên, kèm theo thông tin tài khoản User
        $students = Student::with('user')->orderBy('id', 'desc')->paginate(10);
        return view('admin.students.index', compact('students'));
    }

    // 2. Xóa học viên
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        
        // Nếu học viên này có tài khoản đăng nhập -> Xóa luôn tài khoản đó cho sạch
        if ($student->user) {
            $student->user->delete();
        }
        
        $student->delete();

        return redirect()->route('admin.students.index')->with('success', 'Đã xóa hồ sơ học viên thành công!');
    }
}
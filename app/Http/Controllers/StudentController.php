<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Registration;

class StudentController extends Controller
{
    // 1. Xem danh sách khóa học đã đăng ký
    public function myCourses()
    {
        $student = Auth::user()->student;

        if (!$student) {
            return redirect()->route('home')->with('error', 'Bạn chưa có hồ sơ học viên.');
        }

        $myRegistrations = Registration::with('course')
                                       ->where('student_id', $student->id)
                                       ->orderBy('created_at', 'desc')
                                       ->paginate(5);

        return view('my_courses', compact('myRegistrations'));
    }

    // PHẦN MỚI THÊM: QUẢN LÝ HỒ SƠ

    // 2. Hiển thị form sửa hồ sơ
    public function editProfile()
    {
        $user = Auth::user();
        $student = $user->student; // Lấy thông tin chi tiết (địa chỉ) từ bảng students
        return view('pages.profile', compact('user', 'student'));
    }

    // 3. Xử lý cập nhật thông tin
    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $request->validate([
            'full_name' => 'required|min:2',
            'phone' => 'required|numeric|digits:10',
            'password' => 'nullable|min:6|confirmed',
            'avatar' => 'nullable|image|max:2048'
        ]);

        $userData = [
            'full_name' => $request->full_name,
            'phone' => $request->phone,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        // XỬ LÝ UPLOAD ẢNH ĐẠI DIỆN
        if ($request->hasFile('avatar')) {
            // Xóa ảnh cũ nếu có (trừ ảnh mặc định)
            if ($user->avatar && file_exists(public_path($user->avatar))) {
                unlink(public_path($user->avatar));
            }

            // Lưu ảnh mới
            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/avatars'), $filename);
            
            $userData['avatar'] = 'uploads/avatars/' . $filename;
        }

        $user->update($userData);

        // Cập nhật bảng student
        $user->student()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'email' => $user->email,
                'address' => $request->address
            ]
        );

        return back()->with('success', 'Cập nhật hồ sơ thành công!');
    }
}
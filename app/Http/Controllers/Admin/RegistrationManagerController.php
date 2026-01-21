<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationManagerController extends Controller
{
    // 1. Xem danh sách đơn đăng ký
    public function index()
    {
        // Lấy đơn đăng ký, kèm thông tin Học viên và Khóa học để hiển thị tên
        $registrations = Registration::with(['student', 'course'])
                                     ->orderBy('created_at', 'desc')
                                     ->paginate(10);

        return view('admin.registrations.index', compact('registrations'));
    }

    // 2. Hủy đơn đăng ký
    public function destroy($id)
    {
        $reg = Registration::findOrFail($id);
        $reg->delete();

        return redirect()->route('admin.registrations.index')->with('success', 'Đã hủy đơn đăng ký thành công!');
    }

    // 3. Duyệt đơn đăng ký
    public function approve($id)
    {
        $reg = Registration::findOrFail($id);
        $reg->update(['status' => 'approved']); // Cập nhật thành đã duyệt
        return back()->with('success', 'Đã duyệt đơn đăng ký thành công!');
    }
}
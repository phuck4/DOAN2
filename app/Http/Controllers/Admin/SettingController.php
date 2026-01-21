<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    // Hiển thị form cài đặt
    public function index()
    {
        // Lấy dòng có key là 'marquee_text'
        $marquee = Setting::where('key', 'marquee_text')->first();
        
        // Phòng hờ nếu lỡ tay xóa trong DB thì tạo object ảo để không lỗi web
        if (!$marquee) {
            $marquee = new Setting();
            $marquee->value = "Chưa có thông báo nào.";
        }

        return view('admin.settings.index', compact('marquee'));
    }

    // Xử lý lưu dữ liệu
    public function update(Request $request)
    {
        $request->validate([
            'marquee_text' => 'required|string|max:500'
        ]);

        // Tìm và cập nhật, nếu chưa có thì tạo mới (updateOrCreate)
        Setting::updateOrCreate(
            ['key' => 'marquee_text'], // Điều kiện tìm
            ['value' => $request->marquee_text] // Giá trị update
        );

        return back()->with('success', 'Cập nhật thông báo chạy thành công!');
    }
}
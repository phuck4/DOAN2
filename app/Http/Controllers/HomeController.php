<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Announcement;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Lấy 5 thông báo mới nhất
        $announcements = Announcement::orderBy('created_at', 'desc')->take(5)->get();

        // 2. Lấy 6 khóa học ĐANG MỞ
        $openCourses = Course::where('status', 'open')
                             ->orderBy('start_date', 'desc')
                             ->take(6)
                             ->get();

        // 3. Lấy 6 khóa học SẮP MỞ
        $upcomingCourses = Course::where('status', 'upcoming')
                                 ->orderBy('start_date', 'asc')
                                 ->take(6)
                                 ->get();

        return view('home', compact('announcements', 'openCourses', 'upcomingCourses'));
    }

    // CÁC HÀM CHO TRANG CON

    public function showIntro() {
        return view('pages.intro'); // Trang giới thiệu
    }

    public function showDocuments() {
        return view('pages.documents'); // Trang tài liệu
    }
    
    public function showSchedule() {
        return view('pages.schedule'); // Trang thời khóa biểu / Lịch thi
    }

    // Hiển thị tất cả khóa học (Trang Đăng ký học trực tuyến)
    public function showAllCourses(Request $request) {
        // Khởi tạo query
        $query = Course::query();

        // Kiểm tra nếu có từ khóa tìm kiếm
        if ($request->has('search') && $request->search != '') {
            $keyword = $request->search;
            $query->where('name', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%");
        }

        // Lấy dữ liệu và phân trang
        $courses = $query->orderBy('created_at', 'desc')->paginate(9);

        // Trả về view kèm theo biến courses (đã lọc)
        return view('pages.courses', compact('courses'));
    }
}
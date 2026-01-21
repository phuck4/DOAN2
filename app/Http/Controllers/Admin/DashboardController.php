<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use App\Models\Registration;
use App\Models\User;
use App\Models\Classes;
use App\Models\Exam;
use App\Models\Announcement;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Các con số thống kê cơ bản
        $stats = [
            'courses' => Course::count(),
            'students' => Student::count(),
            'registrations' => Registration::count(),
            'users' => User::count(),
            'classes' => Classes::count(),
            'exams' => Exam::count(),
            'announcements' => Announcement::count(),
        ];

        // 2. Tính tổng doanh thu
        $revenue = Registration::join('courses', 'registrations.course_id', '=', 'courses.id')
                                ->sum('courses.tuition_fee');

        // 3. Lấy danh sách mới nhất
        $latestRegistrations = Registration::with(['student', 'course'])
                                           ->orderBy('created_at', 'desc')
                                           ->take(5)
                                           ->get();

        // XỬ LÝ DỮ LIỆU BIỂU ĐỒ (7 NGÀY QUA)
        $chartLabels = [];
        $chartData = [];

        // Lặp từ 6 ngày trước đến hôm nay (Tổng 7 ngày)
        for ($i = 6; $i >= 0; $i--) {
            $date = \Carbon\Carbon::now()->subDays($i);
            
            // Tạo nhãn ngày tháng (VD: 24/11)
            $chartLabels[] = $date->format('d/m');

            // Đếm số đơn đăng ký trong ngày đó
            $count = Registration::whereDate('created_at', $date->toDateString())->count();
            $chartData[] = $count;
        }

        return view('admin.dashboard', compact('stats', 'revenue', 'latestRegistrations', 'chartLabels', 'chartData'));
    }
}
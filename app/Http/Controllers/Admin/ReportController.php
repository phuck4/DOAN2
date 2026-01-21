<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function export(Request $request)
    {
        $type = $request->type;
        $format = $request->format;
        $fromDate = $request->from_date;
        $toDate = $request->to_date;
        
        $data = [];
        $title = "";
        $view = "";
        $totalRevenue = 0; // Biến tính tổng doanh thu

        switch ($type) {
            case 'students':
                $data = User::where('role', 'user')->with('student')->get();
                $title = "DANH SÁCH HỌC VIÊN";
                $view = 'admin.reports.templates.students';
                break;
                
            case 'courses':
                $data = Course::all();
                $title = "DANH SÁCH KHÓA HỌC";
                $view = 'admin.reports.templates.courses';
                break;
                
            case 'registrations':
                $data = Registration::with(['student', 'course'])->get();
                $title = "DANH SÁCH ĐĂNG KÝ GHI DANH";
                $view = 'admin.reports.templates.registrations';
                break;

            case 'revenue':
                // Chỉ lấy đơn đã duyệt (đã đóng tiền)
                $query = Registration::where('status', 'approved')->with(['student', 'course']);
                
                // Lọc theo ngày nếu có nhập
                if($fromDate && $toDate) {
                    // Thêm 00:00:00 và 23:59:59 để bao trọn ngày
                    $query->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
                    $dateStr = "(Từ ngày " . Carbon::parse($fromDate)->format('d/m/Y') . " đến " . Carbon::parse($toDate)->format('d/m/Y') . ")";
                } else {
                    $dateStr = "(Toàn thời gian)";
                }
                
                $title = "BÁO CÁO DOANH THU " . $dateStr;
                $view = 'admin.reports.templates.revenue';
                
                $data = $query->get();
                
                // Tính tổng tiền
                $totalRevenue = $data->sum(function($reg) {
                    return $reg->course->tuition_fee ?? 0;
                });
                break;
        }

        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();
        
        $meta = [
            'title' => $title,
            'date' => "Cà Mau, ngày " . now()->day . " tháng " . now()->month . " năm " . now()->year,
            'user' => $currentUser ? $currentUser->full_name : 'Admin',
            'total' => $totalRevenue 
        ];

        // XUẤT FILE

        // Xóa bộ nhớ đệm
        if (ob_get_length()) ob_end_clean();

        // XUẤT PDF
        if ($format == 'pdf') {
            return view($view, compact('data', 'meta'))->with('print_mode', true);
        }

        // XUẤT WORD
        if ($format == 'word') {
            $content = view($view, compact('data', 'meta'))->render();
            $filename = 'BaoCao_' . $type . '_' . time() . '.doc';
            
            return response($content)
                ->header('Content-Type', 'application/msword')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        }

        // XUẤT EXCEL
        if ($format == 'excel') {
            $fileName = 'BaoCao_' . $type . '_' . time() . '.csv';
            $headers = array(
                "Content-type"        => "text/csv; charset=UTF-8",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            );

            $callback = function() use($data, $type, $totalRevenue) {
                $file = fopen('php://output', 'w');
                fputs($file, "\xEF\xBB\xBF");

                // LOGIC XUẤT CSV CHO TỪNG LOẠI
                
                if($type == 'registrations'){
                    fputcsv($file, ['STT', 'Hoc Vien', 'Khoa Hoc', 'Hoc Phi', 'Ngay Dang Ky', 'Trang Thai']);
                    foreach ($data as $index => $row) {
                        fputcsv($file, [
                            $index + 1, 
                            $row->student->full_name ?? 'N/A', 
                            $row->course->name ?? 'N/A', 
                            number_format($row->course->tuition_fee ?? 0) . ' d',
                            $row->created_at->format('d/m/Y H:i'),
                            $row->status == 'approved' ? 'Da nhap hoc' : 'Cho duyet'
                        ]);
                    }
                }
                elseif($type == 'students'){
                    fputcsv($file, ['STT', 'Ho Ten', 'Email', 'SDT', 'Ngay Tao']);
                    foreach ($data as $index => $row) {
                        fputcsv($file, [
                            $index + 1, 
                            $row->full_name ?? $row->username, 
                            $row->email, 
                            $row->phone,
                            $row->created_at->format('d/m/Y')
                        ]);
                    }
                }
                elseif($type == 'courses'){
                    fputcsv($file, ['STT', 'Ten Khoa Hoc', 'Hoc Phi', 'Ngay KG', 'Trang Thai']);
                    foreach ($data as $index => $row) {
                        $statusText = ($row->status == 'open') ? 'Dang mo' : 'Sap mo';
                        fputcsv($file, [
                            $index + 1, 
                            $row->name, 
                            number_format($row->tuition_fee) . ' d',
                            " " . Carbon::parse($row->start_date)->format('d/m/Y'), // Thêm space để excel không lỗi ngày
                            $statusText
                        ]);
                    }
                }
                elseif($type == 'revenue'){
                    // Tiêu đề cột doanh thu
                    fputcsv($file, ['STT', 'Hoc Vien', 'Khoa Hoc', 'Ngay Thu', 'So Tien']);
                    
                    foreach ($data as $index => $row) {
                        fputcsv($file, [
                            $index + 1, 
                            $row->student->full_name ?? 'N/A', 
                            $row->course->name ?? 'N/A', 
                            " " . $row->created_at->format('d/m/Y'),
                            number_format($row->course->tuition_fee) . ' d'
                        ]);
                    }
                    
                    // Dòng tổng cộng cuối cùng
                    fputcsv($file, []); // Dòng trống
                    fputcsv($file, ['', '', '', 'TONG DOANH THU:', number_format($totalRevenue) . ' d']);
                }
                
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }
    }
}
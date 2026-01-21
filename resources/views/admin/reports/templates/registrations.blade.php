<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Danh sách đăng ký</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 13px; }
        .header-table { width: 100%; margin-bottom: 20px; }
        .header-left, .header-right { text-align: center; font-weight: bold; vertical-align: top; }
        .title { text-align: center; font-weight: bold; font-size: 18px; margin: 30px 0; text-transform: uppercase; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 8px; vertical-align: middle; }
        .data-table th { background-color: #f0f0f0; text-align: center; font-weight: bold; }
        .footer-date { text-align: right; font-style: italic; margin-top: 20px; margin-right: 20px; }
        .sign-box { width: 40%; float: right; text-align: center; font-weight: bold; margin-top: 10px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td class="header-left">
                TRƯỜNG ĐẠI HỌC BẠC LIÊU<br>
                TRUNG TÂM NGOẠI NGỮ<br>
                -----------
            </td>
            <td class="header-right">
                CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM<br>
                Độc lập - Tự do - Hạnh phúc<br>
                -------------------
            </td>
        </tr>
    </table>

    <div class="title">{{ $meta['title'] }}</div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">STT</th>
                <th>Họ và tên học viên</th>
                <th>Khóa học đăng ký</th>
                <th>Học phí</th>
                <th>Ngày đăng ký</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $row)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $row->student->full_name ?? 'N/A' }}</td>
                <td>{{ $row->course->name ?? 'N/A' }}</td>
                <td class="text-right">{{ number_format($row->course->tuition_fee ?? 0, 0, ',', '.') }} đ</td>
                <td class="text-center">{{ $row->created_at->format('d/m/Y') }}</td>
                <td class="text-center">
                    {{ $row->status == 'approved' ? 'Đã nhập học' : 'Chờ duyệt' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer-date">{{ $meta['date'] }}</div>
    <div class="sign-box">NGƯỜI LẬP BẢNG<br>
        <br><br><br>
        {{ $meta['user'] }}
    </div>

    @if(isset($print_mode) && $print_mode)
        <script>
            window.onload = function() {
                document.title = "BaoCao_DangKy";
                window.print(); 
            }
        </script>
        <style>
            @media print {
                @page { margin: 1cm; size: A4; }
                body { margin: 0; padding: 0; -webkit-print-color-adjust: exact; }
            }
        </style>
    @endif
</body>
</html>
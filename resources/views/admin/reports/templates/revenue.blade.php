<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Báo cáo doanh thu</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 13px; }
        .header-table { width: 100%; margin-bottom: 20px; }
        .header-left, .header-right { text-align: center; font-weight: bold; vertical-align: top; }
        .title { text-align: center; font-weight: bold; font-size: 18px; margin: 30px 0; text-transform: uppercase; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
        
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row { background-color: #e8f4fd; font-weight: bold; font-size: 14px; }
        
        .footer-sign { margin-top: 40px; text-align: right; margin-right: 30px; }
    </style>
</head>
<body>

    <table class="header-table" style="border: none;">
        <tr>
            <td class="header-left" style="border: none;">
                TRƯỜNG ĐẠI HỌC BẠC LIÊU<br>
                TRUNG TÂM NGOẠI NGỮ<br>
                -----------
            </td>
            <td class="header-right" style="border: none;">
                CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM<br>
                Độc lập - Tự do - Hạnh phúc<br>
                -------------------
            </td>
        </tr>
    </table>

    <div class="title">{{ $meta['title'] }}</div>
    <div class="text-center">Ngày xuất báo cáo: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th width="5%">STT</th>
                <th>Họ và tên học viên</th>
                <th>Khóa học</th>
                <th>Ngày thu</th>
                <th>Số tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $row)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $row->student->full_name ?? 'N/A' }}</td>
                <td>{{ $row->course->name ?? 'N/A' }}</td>
                <td class="text-center">{{ $row->created_at->format('d/m/Y') }}</td>
                <td class="text-right">{{ number_format($row->course->tuition_fee, 0, ',', '.') }} đ</td>
            </tr>
            @endforeach
            
            <tr class="total-row">
                <td colspan="4" class="text-center">TỔNG DOANH THU</td>
                <td class="text-right">{{ number_format($meta['total'], 0, ',', '.') }} đ</td>
            </tr>
        </tbody>
    </table>

    <div class="footer-sign">
        <i>{{ $meta['date'] }}</i><br>
        <b>NGƯỜI LẬP BẢNG</b><br>
        <br><br><br><br>
        {{ $meta['user'] }}
    </div>

    @if(isset($print_mode) && $print_mode)
        <script>
            window.onload = function() {
                document.title = "BaoCao_DoanhThu";
                window.print();
            }
        </script>
        <style>@media print { @page { margin: 1cm; size: A4; } }</style>
    @endif
</body>
</html>
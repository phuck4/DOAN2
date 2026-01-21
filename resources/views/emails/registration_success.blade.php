<!DOCTYPE html>
<html>
<head><title>Xác nhận đăng ký</title></head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <h2>Xin chào {{ $registration->student->full_name }},</h2>
    <p>Chúc mừng bạn đã đăng ký thành công khóa học tại Trung tâm Ngoại ngữ.</p>
    
    <table border="1" cellpadding="10" cellspacing="0" style="border-collapse: collapse; width: 100%; max-width: 600px;">
        <tr>
            <td style="background: #f8f9fa;"><strong>Khóa học</strong></td>
            <td>{{ $registration->course->name }}</td>
        </tr>
        <tr>
            <td style="background: #f8f9fa;"><strong>Ngày khai giảng</strong></td>
            <td>{{ \Carbon\Carbon::parse($registration->course->start_date)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td style="background: #f8f9fa;"><strong>Học phí</strong></td>
            <td style="color: #dc3545; font-weight: bold;">{{ number_format($registration->course->tuition_fee, 0, ',', '.') }} VNĐ</td>
        </tr>
    </table>
    
    <p>Vui lòng chú ý điện thoại, nhân viên tư vấn sẽ liên hệ bạn sớm nhất.</p>
    <p>Trân trọng,<br>Trung tâm Ngoại ngữ.</p>
</body>
</html>
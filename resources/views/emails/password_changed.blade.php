<!DOCTYPE html>
<html>
<head>
    <title>Mật khẩu đã được thay đổi</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; padding: 20px;">
    
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 10px; border: 1px solid #e0e0e0;">
        <div style="text-align: center; padding-bottom: 20px; margin-bottom: 20px; border-bottom: 1px solid #eee;">
            <h2 style="color: #198754; margin: 0;">Đổi mật khẩu thành công</h2>
        </div>

        <p>Xin chào,</p>
        
        <p>Mật khẩu tài khoản của bạn tại <strong>Trung tâm Ngoại ngữ</strong> vừa được thay đổi thành công.</p>
        
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #ddd; margin: 20px 0;">
            <h4 style="margin-top: 0; color: #555;">Chi tiết đăng nhập:</h4>
            <table style="width: 100%; font-size: 14px;">
                <tr>
                    <td style="color: #777; padding: 5px 0;">Thời gian:</td>
                    <td style="font-weight: bold;">{{ $info['time'] }}</td>
                </tr>
                <tr>
                    <td style="color: #777; padding: 5px 0;">Địa chỉ IP:</td>
                    <td style="font-weight: bold;">{{ $info['ip'] }}</td>
                </tr>
                <tr>
                    <td style="color: #777; padding: 5px 0;">Trình duyệt:</td>
                    <td style="font-weight: bold;">{{ $info['browser'] }}</td>
                </tr>
            </table>
        </div>

        <div style="background-color: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; font-size: 13px; border-left: 5px solid #ffc107;">
            <strong>Không phải bạn thực hiện?</strong><br>
            Nếu bạn không thay đổi mật khẩu, vui lòng liên hệ ngay với quản trị viên hoặc sử dụng chức năng "Quên mật khẩu" để lấy lại tài khoản ngay lập tức.
        </div>
        
        <hr style="border: none; border-top: 1px solid #eee; margin-top: 30px;">
        
        <div style="text-align: center; font-size: 12px; color: #aaa;">
            Email này được gửi tự động. Vui lòng không trả lời.
        </div>
    </div>

</body>
</html>
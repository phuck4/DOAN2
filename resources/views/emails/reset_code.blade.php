<!DOCTYPE html>
<html>
<head>
    <title>Mã xác nhận khôi phục mật khẩu</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; padding: 20px;">
    
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 10px; border: 1px solid #e0e0e0;">
        <div style="text-align: center; border-bottom: 2px solid #0d6efd; padding-bottom: 20px; margin-bottom: 20px;">
            <h2 style="color: #0d6efd; margin: 0;">TRUNG TÂM NGOẠI NGỮ</h2>
        </div>

        <p>Xin chào <strong>{{ $name }}</strong>,</p>
        
        <p>Chúng tôi vừa nhận được yêu cầu khôi phục mật khẩu cho tài khoản của bạn.</p>
        
        <p>Đây là mã xác nhận của bạn:</p>
        
        <div style="background-color: #e7f1ff; color: #0d6efd; font-size: 32px; font-weight: bold; letter-spacing: 8px; text-align: center; padding: 20px; border-radius: 8px; margin: 20px 0;">
            {{ $code }}
        </div>

        <p><strong>Lưu ý:</strong> Mã này chỉ có hiệu lực trong vòng <strong>10 phút</strong>.</p>
        
        <p style="font-size: 13px; color: #777;">Nếu bạn không thực hiện yêu cầu này, vui lòng bỏ qua email này. Tài khoản của bạn vẫn an toàn.</p>
        
        <hr style="border: none; border-top: 1px solid #eee; margin-top: 30px;">
        
        <div style="text-align: center; font-size: 12px; color: #aaa;">
            &copy; 2025 Trung tâm Ngoại ngữ. All rights reserved.
        </div>
    </div>

</body>
</html>
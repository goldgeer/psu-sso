Subject: รีเซ็ตรหัสผ่านของคุณ

<!DOCTYPE html>

<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รีเซ็ตรหัสผ่าน</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

```
<style>
    body {
        margin: 0;
        padding: 0;
        background-color: #f4f6f8;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Tahoma, Arial, sans-serif;
        color: #333333;
    }

    .container {
        max-width: 600px;
        margin: 40px auto;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .header {
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        padding: 32px;
        text-align: center;
        color: #ffffff;
    }

    .header h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
    }

    .content {
        padding: 32px;
        line-height: 1.7;
    }

    .content p {
        margin: 0 0 16px;
        font-size: 15px;
    }

    .user-name {
        font-weight: 600;
        color: #111827;
    }

    .btn-wrapper {
        text-align: center;
        margin: 32px 0;
    }

    .btn {
        display: inline-block;
        padding: 14px 28px;
        background: #4f46e5;
        color: #ffffff !important;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 15px;
    }

    .note {
        font-size: 13px;
        color: #6b7280;
        background: #f9fafb;
        padding: 16px;
        border-radius: 8px;
    }

    .footer {
        text-align: center;
        padding: 24px;
        font-size: 12px;
        color: #9ca3af;
    }

    .footer strong {
        color: #6b7280;
    }
</style>
```

</head>

<body>
<div class="container">

<div class="header">
    <h1>คำขอรีเซ็ตรหัสผ่าน</h1>
</div>

<div class="content">
    <p>
        เรียน
        <span class="user-name">
            {{ $user->title }}{{ $user->first_name }} {{ $user->last_name }}
        </span>
    </p>

    <p>
        ระบบได้รับคำขอให้ทำการรีเซ็ตรหัสผ่านสำหรับบัญชีผู้ใช้งาน
        <strong>{{ $user->email }}</strong>
    </p>

    <p>
        กรุณาคลิกปุ่มด้านล่างเพื่อดำเนินการตั้งรหัสผ่านใหม่
    </p>

    <div class="btn-wrapper">
        <a href="{{ $resetUrl }}" class="btn">
            รีเซ็ตรหัสผ่าน
        </a>
    </div>

    <div class="note">
        🔒 หากคุณไม่ได้เป็นผู้ร้องขอการรีเซ็ตรหัสผ่าน กรุณาเพิกเฉยต่ออีเมลฉบับนี้
    </div>

    <p style="margin-top: 24px;">
        เพื่อความปลอดภัย กรุณาอย่าเปิดเผยรหัสผ่านของคุณแก่ผู้อื่น
    </p>
</div>

<div class="footer">
    <p>
        © {{ date('Y') }} <strong>{{ config('app.name') }}</strong><br>
        อีเมลฉบับนี้ถูกส่งโดยระบบอัตโนมัติ กรุณาอย่าตอบกลับ
    </p>
</div>

</div>
</body>
</html>

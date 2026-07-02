<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แจ้งเตือน{{ $action }}</title>
</head>
<body style="font-family: 'TH Sarabun New', Arial, sans-serif; background-color: #f5f5f5; padding: 20px;">
    <table width="100%" cellspacing="0" cellpadding="0" style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 10px; box-shadow: 0 0 5px rgba(0,0,0,0.1);">
        <tr>
            <td style="padding: 20px;">
                <h2 style="color: #007bff;">📩 แจ้งเตือน {{ $action }} </h2>

               

                <p>{{ $action }} โดยมีรายละเอียดดังนี้:</p>

                <h3 style="color:#333;">📘 ข้อมูลหลักสูตร</h3>
                <table width="100%" border="0" cellspacing="0" cellpadding="8" style="border-collapse: collapse;">
                    <tr>
                        <td width="30%" style="background-color: #f2f2f2;"><strong>ชื่อหลักสูตร (TH):</strong></td>
                        <td>{{ $training->name }}</td>
                    </tr>
                    <tr>
                        <td style="background-color: #f2f2f2;"><strong>ชื่อหลักสูตร (EN):</strong></td>
                        <td>{{ $training->name_en }}</td>
                    </tr>
                   
                </table>

                <p style="margin-top: 20px;">
                    กรุณาเข้าระบบเพื่อตรวจสอบรายละเอียดและติดต่อกลับลูกค้าตามความเหมาะสมค่ะ
                </p>

                <p style="color: #555; font-size: 14px;">
                    ขอบคุณค่ะ<br>
                    ระบบแจ้งเตือนคำขออบรม
                </p>
            </td>
        </tr>
    </table>
</body>
</html>

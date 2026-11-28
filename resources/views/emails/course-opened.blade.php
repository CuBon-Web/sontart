<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Khóa học đã được mở</title>
</head>
<body style="margin:0;padding:24px;background:#f6f6f6;font-family:Arial,Helvetica,sans-serif;color:#222;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;background:#fff;padding:28px;">
                    <tr>
                        <td>
                            <p style="margin:0 0 8px;font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:#888;">Sontart</p>
                            <h1 style="margin:0 0 12px;font-size:24px;font-weight:500;">{{ $customer->name }}, khóa học đã mở</h1>
                            <p style="margin:0 0 18px;line-height:1.6;">{{ languageName($course->name) }} đã có trong tài khoản của bạn. Bạn có thể học tiếp từ bài đang dở.</p>
                            <a href="{{ route('courseLearn', ['slug' => $course->slug]) }}" style="display:inline-block;padding:12px 18px;background:#111;color:#fff;text-decoration:none;">Vào học</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

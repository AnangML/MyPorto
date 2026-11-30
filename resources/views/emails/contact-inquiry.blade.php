<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Baru dari Portofolio</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; color: #0f172a; margin: 0; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden;">
        <div style="background-color: #2563eb; color: #ffffff; padding: 20px 24px;">
            <h1 style="margin: 0; font-size: 18px; font-weight: 700;">Pesan Baru dari Menu Kontak</h1>
            <p style="margin: 4px 0 0; font-size: 13px; color: #dbeafe;">Diterima pada {{ $contactMessage->created_at?->format('d M Y, H:i') }}</p>
        </div>

        <div style="padding: 24px; font-size: 14px; line-height: 1.6;">
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <tr>
                    <td style="padding: 6px 0; color: #64748b; width: 110px; vertical-align: top;">Pengirim</td>
                    <td style="padding: 6px 0; font-weight: 600;">{{ $contactMessage->name }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Email</td>
                    <td style="padding: 6px 0;"><a href="mailto:{{ $contactMessage->email }}" style="color: #2563eb;">{{ $contactMessage->email }}</a></td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Subjek</td>
                    <td style="padding: 6px 0;">{{ $contactMessage->subject ?: '(Tanpa Subjek)' }}</td>
                </tr>
            </table>

            <div style="background-color: #f1f5f9; border-radius: 12px; padding: 16px; white-space: pre-line; color: #1e293b;">{{ $contactMessage->message }}</div>

            <div style="margin-top: 24px;">
                <a href="{{ route('admin.messages.show', $contactMessage) }}" style="display: inline-block; background-color: #2563eb; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 13px; padding: 10px 18px; border-radius: 10px;">
                    Buka di Admin Inbox
                </a>
            </div>
        </div>
    </div>
</body>
</html>

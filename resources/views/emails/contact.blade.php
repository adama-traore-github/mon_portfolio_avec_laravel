<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau message portfolio</title>
</head>
<body style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6; padding: 24px;">
    <h2 style="margin-bottom: 16px; color: #0284c7;">Nouveau message depuis le portfolio</h2>

    <table style="border-collapse: collapse; width: 100%; max-width: 640px; margin-bottom: 20px;">
        <tr>
            <td style="padding: 8px 12px; border: 1px solid #cbd5e1; font-weight: bold; width: 140px;">Nom</td>
            <td style="padding: 8px 12px; border: 1px solid #cbd5e1;">{{ $senderName }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 12px; border: 1px solid #cbd5e1; font-weight: bold;">Email</td>
            <td style="padding: 8px 12px; border: 1px solid #cbd5e1;">{{ $senderEmail }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 12px; border: 1px solid #cbd5e1; font-weight: bold;">Sujet</td>
            <td style="padding: 8px 12px; border: 1px solid #cbd5e1;">{{ $contactSubject }}</td>
        </tr>
    </table>

    <div style="max-width: 640px; padding: 16px; background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; white-space: pre-line;">{{ $bodyMessage }}</div>
</body>
</html>

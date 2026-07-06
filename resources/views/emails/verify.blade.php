<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial; background: #f5f5f5; padding: 20px;">

    <div style="max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 8px; text-align: center;">

        <h2 style="color: #000;">Lavisha Loom</h2>

        <p>Hello {{ $name }},</p>

        <p>Click below button to verify your email:</p>

        <a href="{{ $link }}"
           style="display: inline-block; padding: 12px 20px; background: black; color: white; text-decoration: none; border-radius: 5px;">
            Verify Email
        </a>

        <p style="margin-top: 20px; font-size: 12px; color: gray;">
            If you didn't register, ignore this email.
        </p>

    </div>

</body>
</html>
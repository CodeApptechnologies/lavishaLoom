<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body style="font-family:Arial; background:#f5f5f5; padding:20px;">

    <div style="max-width:500px;margin:auto;background:#ffffff;padding:20px;border-radius:10px;text-align:center;">
        
        <h2 style="margin-bottom:10px;">Lavisha Loom</h2>

        <p>Hello {{ $name }},</p>

        <p>Click the button below to reset your password:</p>

        <a href="{{ $link }}" 
           style="display:inline-block;padding:10px 20px;background:#000;color:#fff;text-decoration:none;border-radius:5px;">
           Reset Password
        </a>

        <p style="margin-top:20px;font-size:12px;color:#888;">
            If you did not request this, please ignore this email.
        </p>

    </div>

</body>
</html>
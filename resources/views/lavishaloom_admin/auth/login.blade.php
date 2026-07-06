<!DOCTYPE html>
<html>
<head>
    <title>Lavishaloom Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            margin:0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg,#1f1c2c,#928dab);
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .login-box {
            background:white;
            padding:40px;
            border-radius:10px;
            width:350px;
            box-shadow:0 10px 30px rgba(0,0,0,0.3);
        }
        h2 {
            text-align:center;
            margin-bottom:25px;
        }
        input {
            width:100%;
            padding:10px;
            margin-bottom:15px;
            border-radius:5px;
            border:1px solid #ccc;
        }
        button {
            width:100%;
            padding:10px;
            background:#000;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }
        button:hover {
            background:#333;
        }
        .error {
            color:red;
            font-size:14px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Lavishaloom Admin</h2>

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('lavishaloom_admin.login.submit') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>

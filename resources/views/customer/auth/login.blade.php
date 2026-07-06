@extends('layouts.app')

@section('content')

<style>

body{
background:#f5f5f7;
overflow-x:hidden;
}

/* ================= WRAPPER ================= */

.auth-wrapper{
min-height:100vh;
display:flex;
align-items:center;
justify-content:center;
padding:60px 20px;

background:
linear-gradient(
135deg,
rgba(255,255,255,0.92),
rgba(247,247,247,0.95)
),

url('https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=1600&auto=format&fit=crop');

background-size:cover;
background-position:center;
}

/* ================= CARD ================= */

.auth-card{
width:100%;
max-width:540px;
background:rgba(255,255,255,0.96);
backdrop-filter:blur(10px);
border-radius:30px;
padding:45px;
box-shadow:0 18px 50px rgba(0,0,0,0.08);
position:relative;
overflow:hidden;
}

/* LIGHT EFFECT */

.auth-card::before{
content:"";
position:absolute;
top:-120px;
right:-120px;
width:240px;
height:240px;

background:
radial-gradient(
circle,
rgba(230,0,35,0.10),
transparent 70%
);
}

/* CARD LOGO */

.auth-logo{
height:92px;
display:block;
margin:0 auto 18px;
object-fit:contain;
}

/* TITLE */

.auth-title{
font-size:42px;
font-weight:700;
text-align:center;
margin-bottom:8px;
color:#111;
}

.auth-subtitle{
text-align:center;
font-size:15px;
color:#777;
margin-bottom:35px;
}

/* LABEL */

.auth-label{
font-size:15px;
font-weight:600;
margin-bottom:10px;
color:#222;
}

/* INPUT */

.auth-input{
height:60px;
border-radius:16px;
border:1px solid #e4e4e4;
padding:0 20px;
font-size:15px;
transition:.3s;
box-shadow:none !important;
background:#fafafa;
}

.password-field{
position:relative;
}

.password-field .auth-input{
padding-right:120px;
}

.password-toggle{
position:absolute;
top:50%;
right:18px;
transform:translateY(-50%);
border:none;
background:none;
color:#e60023;
font-weight:700;
cursor:pointer;
font-size:14px;
}

.password-toggle:focus{
outline:none;
}

.auth-input:focus{
border-color:#e60023;
background:#fff;
}

/* BUTTON */

.auth-btn{
height:58px;
border:none;
border-radius:16px;

background:
linear-gradient(
135deg,
#111,
#1d232c
);

color:#fff;
font-size:16px;
font-weight:600;
transition:.3s;
}

.auth-btn:hover{
background:
linear-gradient(
135deg,
#e60023,
#b00020
);

transform:translateY(-2px);
}

/* LINKS */

.auth-link{
color:#e60023;
text-decoration:none;
font-weight:600;
}

.auth-link:hover{
text-decoration:underline;
}

/* ALERT */

.alert{
border-radius:14px;
font-size:14px;
}

/* BOTTOM */

.auth-bottom{
text-align:center;
margin-top:24px;
font-size:15px;
color:#666;
}

/* MOBILE */

@media(max-width:768px){

.auth-card{
padding:30px 22px;
border-radius:22px;
}

.auth-title{
font-size:32px;
}

}

</style>

<!-- ================= LOGIN WRAPPER ================= -->

<div class="auth-wrapper">

    <div class="auth-card">

        <!-- LOGO -->

        <img src="{{ url('/images/main-logo.png') }}"
             class="auth-logo">

        <!-- TITLE -->

        <h2 class="auth-title">
            Welcome Back
        </h2>

        <p class="auth-subtitle">
            Login to continue shopping premium collections
        </p>

        {{-- SUCCESS MESSAGE --}}

        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        {{-- ERROR MESSAGE --}}

        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

            {{-- RESEND VERIFICATION --}}

            @if (str_contains(implode('', $errors->all()), 'verify'))

                <div class="text-center mt-3">

                    <form method="POST"
                          action="{{ route('customer.resend.verification') }}">

                        @csrf

                        <input type="hidden"
                               name="email"
                               value="{{ old('email') }}">

                        <button type="submit"
                                class="btn btn-warning btn-sm">

                            Resend Verification Email

                        </button>

                    </form>

                </div>

            @endif

        @endif

        <!-- FORM -->

        <form method="POST"
              action="{{ route('customer.login.submit') }}">

            @csrf

            <!-- EMAIL -->

            <div class="mb-4">

                <label class="auth-label">
                    Email Address
                </label>

                <input type="email"
                       name="email"
                       class="form-control auth-input"
                       value="{{ old('email') }}"
                       placeholder="Enter your email"
                       required>

            </div>

            <!-- PASSWORD -->

            <div class="mb-3">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <label class="auth-label mb-0">
                        Password
                    </label>

                    <a href="{{ route('customer.password.request') }}"
                       class="auth-link"
                       style="font-size:14px;">

                        Forgot Password?

                    </a>

                </div>

                <div class="password-field">
                    <input id="password"
                           type="password"
                           name="password"
                           class="form-control auth-input"
                           placeholder="Enter password"
                           required>

                    <button type="button"
                            id="togglePasswordBtn"
                            class="password-toggle"
                            aria-label="Show password"
                            onclick="togglePassword()">
                        <span id="togglePasswordText">Show</span>
                    </button>
                </div>

            </div>

            <!-- LOGIN BUTTON -->

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">
                    Keep me logged in
                </label>
            </div>

            <button type="submit"
                    class="btn auth-btn w-100 mt-3">

                Login Account

            </button>

            <!-- REGISTER -->

            <div class="auth-bottom">

                Don’t have an account?

                <a href="{{ route('customer.register') }}"
                   class="auth-link">

                    Register Here

                </a>

            </div>

        </form>

    </div>

</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const button = document.getElementById('togglePasswordBtn');
        const text = document.getElementById('togglePasswordText');
        if (!input || !button || !text) return;

        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        text.textContent = isPassword ? 'Hide' : 'Show';
        button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
    }
</script>

@endsection
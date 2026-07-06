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
max-width:560px;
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

<!-- ================= REGISTER WRAPPER ================= -->

<div class="auth-wrapper">

    <div class="auth-card">

        <!-- LOGO -->

        <img src="{{ url('/images/main-logo.png') }}"
             class="auth-logo">

        <!-- TITLE -->

        <h2 class="auth-title">
            Create Account
        </h2>

        <p class="auth-subtitle">
            Register to explore premium collections
        </p>

        {{-- FLASH MESSAGES --}}

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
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

        @endif

        <!-- FORM -->

        <form method="POST"
              action="{{ route('customer.register.submit') }}">

            @csrf

            <!-- NAME -->

            <div class="mb-4">

                <label class="auth-label">
                    Full Name
                </label>

                <input type="text"
                       name="name"
                       class="form-control auth-input"
                       value="{{ old('name') }}"
                       placeholder="Enter your full name"
                       required>

            </div>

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

            <!-- PHONE -->

            <div class="mb-4">

                <label class="auth-label">
                    Phone Number
                </label>

                <input type="text"
                       name="phone"
                       class="form-control auth-input"
                       value="{{ old('phone') }}"
                       placeholder="Enter phone number"
                       required>

            </div>

            <!-- PASSWORD -->

            <div class="mb-4">

                <label class="auth-label">
                    Password
                </label>

                <input type="password"
                       name="password"
                       class="form-control auth-input"
                       placeholder="Create password"
                       required>

            </div>

            <!-- CONFIRM PASSWORD -->

            <div class="mb-3">

                <label class="auth-label">
                    Confirm Password
                </label>

                <input type="password"
                       name="password_confirmation"
                       class="form-control auth-input"
                       placeholder="Confirm password"
                       required>

            </div>

            <!-- SECURITY QUESTION -->

            <div class="mb-4">

                <label class="auth-label">
                    Security Question
                </label>

                <select name="security_question"
                        class="form-control auth-input"
                        required>
                    <option value="" disabled {{ old('security_question') ? '' : 'selected' }}>
                        Select a security question
                    </option>
                    <option value="What was the name of your first pet?" {{ old('security_question') === 'What was the name of your first pet?' ? 'selected' : '' }}>
                        What was the name of your first pet?
                    </option>
                    <option value="What is your favorite teacher’s name?" {{ old('security_question') === 'What is your favorite teacher’s name?' ? 'selected' : '' }}>
                        What is your favorite teacher’s name?
                    </option>
                    <option value="What city were you born in?" {{ old('security_question') === 'What city were you born in?' ? 'selected' : '' }}>
                        What city were you born in?
                    </option>
                    <option value="What is your mother’s maiden name?" {{ old('security_question') === 'What is your mother’s maiden name?' ? 'selected' : '' }}>
                        What is your mother’s maiden name?
                    </option>
                </select>

            </div>

            <!-- SECURITY ANSWER -->

            <div class="mb-4">

                <label class="auth-label">
                    Answer
                </label>

                <input type="text"
                       name="security_answer"
                       class="form-control auth-input"
                       value="{{ old('security_answer') }}"
                       placeholder="Enter answer"
                       required>

            </div>

            <!-- REGISTER BUTTON -->

            <button type="submit"
                    class="btn auth-btn w-100 mt-3">

                Create Account

            </button>

            <!-- LOGIN -->

            <div class="auth-bottom">

                Already have an account?

                <a href="{{ route('customer.login') }}"
                   class="auth-link">

                    Login Here

                </a>

            </div>

        </form>

    </div>

</div>

@endsection
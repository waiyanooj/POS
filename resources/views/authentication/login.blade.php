@extends('authentication/layout/master')

@section('content')

    <form action="{{ url('login') }}" method="post">
        @csrf
        <div class="container">
            <div class="container-2">
            <h2 style='font-family: "Rubik", sans-serif; color: rgba(1, 1, 1, 0.6);'>Welcome Back!</h2>
            <div class="input-box">
                <div class="email-veli">
                <input type="email" name="email" placeholder="Enter your Email Address" value="{{ old('email') }}">
                @error('email')
                    <span style="color: red; text-align: start;">{{ $message }}</span>
                @enderror
                </div>
                <div class="pass-veli">
                <input type="password" name="password" placeholder="Enter your Password">
                @error('password')
                    <span style="color: red; text-align: start;">{{ $message }}</span>
                @enderror
                </div>
                <button type="submit">Login</button>
                <a href="{{ url('register') }}">Create New Account?</a>
                <hr style="width: 90%;">
                <div class="social-login">
                        <div class="google"><a href="{{ url('/auth/google/redirect') }}"><box-icon name='google' type='logo' color='#4285f4'></box-icon>Login with Google</a></div>
                    <div class="github">
                        <a href="{{ url('/auth/github/redirect') }}"><box-icon type='logo' name='github'></box-icon>Login with Github</a>
                    </div>
                </div>
        </div>
        </div>
        </div>
    </form>

@endsection
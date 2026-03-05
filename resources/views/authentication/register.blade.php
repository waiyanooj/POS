@extends('authentication/layout/master')

@section('content')
    <form action="" method="post" action="{{url('register')}}">
        @csrf
        <div class="container">
            <div class="container-1">
            <h2 style='font-family: "Rubik", sans-serif; color: rgba(1, 1, 1, 0.6);'>Welcome From Watch Premium!</h2>
            <div class="input-box">
                <div class="box-1">
                <div class="name-veli">
                <input type="text" name="name" placeholder="Enter your Username" value="{{ old('name') }}">
                @error('name')
                    <span style="color: red; text-align: start;">{{ $message }}</span>
                @enderror
                </div>
                <div class="phone-veli">
                <input type="number" name="phone" placeholder="Enter your Phone Number" value="{{old('phone')}}">
                @error('phone')
                    <span style="color: red; text-align: start;">{{ $message }}</span>
                @enderror
                </div>
                </div>
                <div class="email-veli">
                <input type="email" name="email" placeholder="Enter your Email Address" value="{{old('email')}}">
                @error('email')
                    <span style="text-align: start; color: red;">{{ $message }}</span>
                @enderror
                </div>
                <div class="box-2">
                <div class="pass-veli">
                <input type="password" name="password" placeholder="Enter your Password">
                @error('password')
                    <span style="color: red; text-align: start;">{{ $message }}</span>
                @enderror
                </div>
                <div class="confirm-veli">
                <input type="password" name="password_confirmation" placeholder="Confirm your Password">
                @error('password_confirmation')
                    <span style="color: red; text-align: start;">{{ $message }}</span>
                @enderror
                </div>
                </div>
                <button type="submit">Register</button>
                <a href="{{ url('login') }}">Already has an Account?</a>
        </div>
        </div>
        </div>
    </form>
@endsection
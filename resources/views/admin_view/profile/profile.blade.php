@extends('admin_view/layout/master')

@section('content')

        <!-- Start Content -->
    <div class="main-content">
        <div class="container">
            <div class="profile-box">
                <div class="con-color"></div>   
                <div class="img"><img src="{{ asset(auth()->user()->profile == null ? 'defult-img/profile.avif' : 'profile_img/' . auth()->user()->profile) }}" alt=""></div>
                <div class="user-info">
                    <h2>{{ auth()->user()->name }}</h2>
                    <div class="email">Email:<div class="user-email" style="color: #ffffff; width: 100%;">{{ auth()->user()->email }}</div></div>
                    <div class="phone">Phone:<div class="user-phone" style="color: #ffffff; width: 100%; padding: 0;">{{ auth()->user()->phone == null ? 'There is no data' : auth()->user()->phone }}</div></div>
                    <div class="address">Address:<div class="user-address" style="color: #ffffff; width: 100%;">{{ auth()->user()->address == null ? 'There is no data' : auth()->user()->address }}</div></div>
                    <div class="role">Role:<div class="user-role" style="color: #ffffff; width: 100%;">{{ auth()->user()->role }}</div></div>
                </div>
                <div class="icon-edit" ><a href="{{ route('admin#profile#edit') }}"><i class='bx bx-message-square-edit' style='color:#ffffff; font-size: 26px;'  ></i></a></div>
            </div>
        </div>
    </div>
    <!-- End Content -->

@endsection
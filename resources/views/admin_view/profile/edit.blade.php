@extends('admin_view/layout/master')

@section('content')

     <!-- Start Content -->
    <div class="main-content">
        <h2>Admin Profile Role (<span style="color: yellow;"> {{ auth()->user()->role }} </span>)</h2>
        <div class="profile-edit">
                <form action="{{ route('admin#profile#update', auth()->user()->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                <div class="profile-edit-box">
                <div class="file-box">
                <div class="profile-img-preview">
                    <img src="{{ asset(auth()->user()->profile == null ? 'defult-img/default-image-profile.jpg' : 'profile_img/' . auth()->user()->profile) }}" alt="" id="preview" style="height: 150px; width: 150px; border-radius: 50%;">
                </div>
                <input type="file" name="img" id="" onchange="previewImg(event)">
                </div>

                <div class="input"> 
                    <div class="name-of-edit">
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" placeholder="Enter your name...">
                    <span style="color: red">
                        @error('name')
                            {{ $message }}
                        @enderror
                    </span>
                    </div>

                    <div class="email-of-edit">
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" placeholder="Enter your Email...@">
                    <span style="color: red">
                        @error('email')
                            {{ $message }}
                        @enderror
                    </span>
                    </div>

                    <div class="phone-of-edit">
                    <input type="number" name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="Enter your Phone Number...">
                    <span style="color: red">
                        @error('phone')
                            {{ $message }}
                        @enderror
                    </span>
                    </div>

                    <div class="address-of-edit">
                    <input type="text" name="address" value="{{ old('address', auth()->user()->address) }}" placeholder="Enter your Address...">
                    <span style="color: red">
                        @error('address')
                            {{ $message }}
                        @enderror
                    </span>
                    </div>

                    <div class="password-of-edit">
                    <a href="{{ route('admin#profile#changePasswordPage') }}">Change Password</a>
                    </div>
                </div>

                <div class="profile-edit-btn">
                    <button type="submit">Confirm</button>
                </div>
                </div>
                </form>
            
        </div>
    </div>
    <!-- End Content -->

@endsection

@if (Session::has('success'))
    @section('script')
    <script>
            Swal.fire({
            position: "center",
            icon: "success",
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 1300
            });

            setTimeout(() =>{
                window.location.href = '/admin/profile/profile'; // absolute path
            },1300)
    </script>
@endsection
@endif

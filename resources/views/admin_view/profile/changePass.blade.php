@extends('admin_view/layout/master')

@section('content')

    <!-- Content -->
    <div class="main-content">
        <h2>Change Password</h2>
        <div class="pass-change">
            <form action="{{ route('admin#changePass') }}" method="post">
                @csrf
            <div class="pass-change-box">
                <div class="oldpass" >
                <input type="password" name="oldPass" placeholder="Enter Old Password...">
                <span style="color: red; font-size: 16px;">
                    @error('oldPass')
                        {{ $message }}
                    @enderror
                </span>
                </div>
                <div class="newpass">
                <input type="password" name="newPass" placeholder="Enter New Password...">
                <span style="color: red; font-size: 16px;">
                    @error('newPass')
                        {{ $message }}
                    @enderror
                </span>
                </div>
                <div class="confirmpass">
                <input type="password" name="confirmPass" placeholder="Enter Confirm Password...">
                <span style="color: red; font-size: 16px;">
                    @error('confirmPass')
                        {{ $message }}
                    @enderror
                </span>
                </div>
                <div class="pass-change-confirm">
                    <button type="submit" style="width: 200px; font-size: 16px; border: 2px solid gray; cursor: pointer;">Change Pass</button>
                </div>
            </div>
            </form>
        </div>
    </div>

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


@if (Session::has('fail'))
    @section('script')
        <script>
            Swal.fire({
                icon: "error",
                title: "Something went wrong",
                text: "{{ session('fail') }}",
            });
        </script>
    @endsection
@endif
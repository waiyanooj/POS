@extends('admin_view/layout/master')

@section('content')
     <!-- Content -->
    <div class="main-content">
        <div class="admin-create">
            <div class="admin-create-box">
                <div class="admin-title">New Admin Create Account</div>

                <form action="{{ route('admin#createAdmin') }}" method="post">
                    @csrf
                <div class="admin-create-data">
                
                    <div class="admin-name">
                        <input type="text" placeholder="Enter New Admin Name" name="name" value="{{ old('name') }}">
                        <span style="font-size: 16px; color: red;">
                            @error('name')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <div class="admin-email">
                        <input type="email" placeholder="Enter New Admin Email" name="email" value="{{ old('email') }}">
                        <span style="font-size: 16px; color: red;">
                            @error('email')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <div class="admin-password">
                        <input type="password" name="password" id="" placeholder="Enter New Admin Password">
                        <span style="font-size: 16px; color: red;">
                            @error('password')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <div class="admin-confirm-password">
                        <input type="password" name="confirmPassword" id="" placeholder="Enter Confirm Password">
                        <span style="font-size: 16px; color: red;">
                            @error('confirmPassword')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div class="admin-create-btn">
                        <button type="submit">Create Admin</button>
                    </div>
                
                </div>
                </form>

                <div class="admin-list">
                    <a href="{{ route('admin#accountList',['accountType'=>'admin']) }}">Admin List</a>
                </div>

            </div>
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

    </script>
@endsection
@endif
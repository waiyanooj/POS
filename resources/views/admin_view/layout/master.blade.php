<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('admin_template/img/logo.png') }}">
    <title>Watch Premium</title>
    <link rel="stylesheet" href="{{ asset('admin_template/css/master.css') }}">
    <!-- boxicon -->
     <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

     {{-- Sweet Alert CSS --}}
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

</head>
<body>
        <!-- Start Header -->
        <div class="nav">
        <div class="head">
        <nav class="navbar">

            <div class="user">
                <h2>Welcome Our Mumber, {{ auth()->user()->name }}</h2>
            </div>
            <div class="logout">
            @if (auth()->user()->role == 'SuperAdmin')
                
                <div class="dropdown">
                <button style="border: none"><i class='bx bx-list-plus' style='color:#ffffff; font-size: 40px;'  ></i></button>
                <div class="dropdown-content">
                 <a href="{{ route('admin#addAdmin') }}">Add Admin</a>
                 <a href="{{ route('admin#accountList',['accountType'=>'admin']) }}">Admin List</a>
                 <a href="{{ route('admin#accountList',['accountType'=>'user']) }}">User List</a>
                 </div>
            </div>
            @endif
            
            
            <form  method="post" action="{{ route('logout') }}">
                @csrf
                <div class="log" >
                <button type="submit">Logout</button>
              </div>
            </form>
            
            </div>
        </nav>
        </div>
    </div>
    <!-- End Header -->

    <!-- Start Sidebar -->
    <div class="sidebar">

        <div class="logo">
            <img src="{{ asset('admin_template/img/logo.png') }}" alt="">
            <h4>Watch Premium</h4>
        </div>
        

        <div class="list">
            <a href="{{ route('admin#saleInfo') }}" style="border-top: 2px solid #112240;"><box-icon name='dashboard' type='solid' color='#ffffff' ></box-icon>Dashboard</a>
            <a href="{{ route('admin#categoryList') }}"><box-icon name='plus-circle' color='#ffffff' ></box-icon>Category</a>
            <a href="{{ route('admin#productList#addProduct') }}"><box-icon name='plus-circle' color='#ffffff' ></box-icon>Add Products</a>
            <a href="{{ route('admin#productList', ['stockList'=>'allProduct']) }}"><box-icon name='list-ul' color='#ffffff' ></box-icon>Products List</a>

            @if (auth()->user()->role == 'SuperAdmin')
            <a href="{{ route('admin#payList') }}"><box-icon name='credit-card-alt' type='solid' color='#ffffff' ></box-icon>Payment Method</a>                
            @endif
            <a href="{{ route('admin#orderList', ['orderStatus' => 'all']) }}"><box-icon name='cart-add' type='solid' color='#ffffff' ></box-icon>Order Board</a>

            <a href="{{ route('admin#userConnect') }}"><box-icon name='message-square-dots' color="#fff" ></box-icon>Contact User</a>
            <a href="{{ route('admin#profile#changePasswordPage') }}"><box-icon name='lock-alt' type='solid' color='#ffffff' ></box-icon>Change Password</a>
        </div>

        <div class="profile">
            <a href="{{ route('admin#profile') }}"><img src="{{ asset(auth()->user()->profile == null ? 'defult-img/profile.avif' : 'profile_img/' . auth()->user()->profile) }}" alt=""><h3>{{ auth()->user()->name }}<span>{{ auth()->user()->role }}</span></h3><box-icon name='chevron-right' color='#ffffff' ></box-icon></a>
        </div>
        
    </div>
    <!-- End Sidebar -->

    {{-- content --}}
    @yield('content')

</body>
<!-- Boxicon -->
<script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>

{{-- Ajax jquery --}}
<script 
  src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
  integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
  crossorigin="anonymous"
  referrerpolicy="no-referrer">
</script>

{{-- Master Js --}}
<script src="{{ asset('admin_template/js/master.js') }}"></script>

{{-- Sweet Alert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@yield('script')

</html>
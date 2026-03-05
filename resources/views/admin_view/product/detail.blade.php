<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('admin_template/img/logo.png') }}">
    <title>Watch Premium</title>
    <!-- boxicon -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- css -->
    <link rel="stylesheet" href="{{ asset('user_template/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_template/css/master.css') }}">

    <!-- boxicon -->
     <!-- V-2 -->
     <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
     <!-- V-1 -->
     <link href='https://cdn.boxicons.com/3.0.6/fonts/basic/boxicons.min.css' rel='stylesheet'>
</head>
<body>
   <!-- Start Header -->
        <div class="nav">
        <div class="head">
        <nav class="navbar" style="width: 100%;">

            <div class="user">
                <h2>Welcome Our Mumber, {{ auth()->user()->name }}</h2>
                
            </div>

            <div class="logout">
                <div class="dropdown">
                <button style="border: none"><i class='bx bx-list-plus' style='color:#ffffff; font-size: 40px;'  ></i></button>
                @if (auth()->user()->role == 'SuperAdmin')
                    <div class="dropdown-content">
                    <a href="{{ route('admin#addAdmin') }}">Add Admin</a>
                    <a href="{{ route('admin#accountList', ['accountType'=>'admin']) }}">Admin List</a>
                    <a href="{{ route('admin#accountList', ['accountType'=>'user']) }}">User List</a>
                    </div>
                @endif
            </div>

            <form  method="post" action="{{ route('logout') }}">
                @csrf
                <div class="log">
                <button type="submit">Logout</button>
                </div>
            </form>
            </div>
        </nav>
        </div>
    </div>
    <!-- End Header -->

    @foreach ($product_detail as $item)
        <div class="left-to-home" style="position: absolute; height: 150px; width: 200px; display: flex; align-items: end; justify-content: center;">
        <a href="{{ route('admin#productList',['stockList'=>'allProduct']) }}"><i class='bx bx-left-arrow-alt' style='color:#ffffff; font-size: 50px;' ></i></a>
     </div>
    

    <!-- content -->
    <div class="detail" style="justify-content: center; height: 100vh;">
        <div class="detail-box">
            <div class="detail-mini">
            </div>
            <div class="detail-img">
                <img src="{{ asset($item->image == null ? 'defult-img/defaultimg.png' : 'productImg/' . $item->image) }}" alt="">
            </div>

            <div class="detail-mini-2" style="width: 100%;">
                <h1>{{ $item->category_name }}</h1>
                <h3 style="color: gray; display: flex; gap: 20px;">Model: <span style="color: #ffffff">{{ $item->name }}</span></h3>
                <h3 style="color: gray; display: flex; gap: 20px;">Price: <span style="color: #ffffff"><i class='bx bx-dollar' style='color:#ffffff; font-size: 20px;'  ></i>{{ $item->price }}</span></h3>
                <h3 style="color: gray; display: flex; gap: 20px;">Detail: <span style="color: #ffffff; font-size: 20px; ">{{ $item->description }}</span></h3>
                <h3 style="color: gray; display: flex; gap: 20px;">Stock: <span style="color: #ffffff">{{ $item->stock }}</span></h3>
            </div>

        </div>
    </div>
    @endforeach
    
</body>
</html>
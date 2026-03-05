@extends('admin_view/layout/master')

@section('content')

    <!-- Start Content -->
    <div class="main-content" style="display: flex; flex-direction: column; gap: 20px;">
        <h1>Dashboard</h1>
        <div class="information">

            <!-- Total Sell Amount -->
            <div class="total-sale">
                <div class="amount">
                <a href="{{ route('admin#orderList', ['orderStatus'=>'accept']) }}" style="text-decoration: none"><h3>TOTAL SELL PROFIT</h3></a>
                <h1>{{ $order_total }} $</h1>
                </div>
                <div class="icon"><i class='bx bx-dollar' style='color:rgba(255, 255, 255, 0.2); font-size: 60px;'  ></i></div>
            </div>

            <!-- User Account Request -->
            <div class="request-user">
                <div class="count">
                <a href="{{ route('admin#accountList', ['accountType'=>'admin']) }}" style="text-decoration: none"><h3>ADMIN</h3></a>
                <h1>{{$admin_count }} Admins</h1>
                </div>
                <div class="icon"><i class='bx bxs-group' style='color:rgba(255, 255, 255, 0.2); font-size: 60px;'  ></i></div>
            </div>

            <!-- Order Request -->
            <div class="order-request" style="border-left: 5px solid gold">
                <div class="quantity">
                <a href="{{ route('admin#accountList', ['accountType'=>'user']) }}" style="text-decoration: none"><h3 style="color: gold">REGISTER USER</h3></a>
                <h1>{{ $user_count }} Users</h1>
                </div>
                <div class="icon" ><i class='bx bxs-user'  style='color:rgba(255, 255, 255, 0.2); font-size: 60px;' ></i></div>
            </div>

            <!-- Order Pending Request -->
            <div class="pending-request" style="border-left: 5px solid aquamarine">
                <div class="pending">
                <a href="{{ route('admin#userConnect') }}" style="text-decoration: none"><h3 style="color: aquamarine">USER CONTACT</h3></a>
                <h1>{{ $contact }} Message</h1>
                </div>
                <div class="icon"><i class='bx bx-message-square-dots' style='color:rgba(255, 255, 255, 0.2); font-size: 60px;'  ></i></div>
            </div>
            
        </div>

        <div class="information">
            <!-- Order Pending Request -->
            <div class="pending-request" style="border-left: 5px solid lightsalmon">
                <div class="pending">
                <a href="{{ route('admin#orderList', ['orderStatus'=>'all']) }}" style="text-decoration: none"><h3 style="color: lightsalmon">ORDERS QUANTITY</h3></a>
                <h1>{{ $all_Orders }} Orders</h1>
                </div>
                <div class="icon"><i class='bx bx-chat' style='color:rgba(255, 255, 255, 0.2); font-size: 60px;'  ></i></div>
            </div>

            <!-- Order Request -->
            <div class="order-request">
                <div class="quantity">
                <a href="{{ route('admin#orderList', ['orderStatus'=>'accept']) }}" style="text-decoration: none"><h3>ORDER ACCEPT</h3></a>
                <h1>{{ $accept }} Orders</h1>
                </div>
                <div class="icon"><i class='bx bx-message-check' style='color:rgba(255, 255, 255, 0.2); font-size: 60px;'  ></i></div>
            </div>

             <!-- Order Pending Request -->
            <div class="pending-request">
                <div class="pending">
                <a href="{{ route('admin#orderList', ['orderStatus'=>'pending']) }}" style="text-decoration: none"><h3>PENDING REQUESTS</h3></a>
                <h1>{{ $pending }} Orders</h1>
                </div>
                <div class="icon"><i class='bx bx-chat' style='color:rgba(255, 255, 255, 0.2); font-size: 60px;'  ></i></div>
            </div>

            <!-- Order Request -->
            <div class="order-request" style="border-left: 5px solid red">
                <div class="quantity">
                <a href="{{ route('admin#orderList', ['orderStatus'=>'reject']) }}" style="text-decoration: none"><h3 style="color: red">ORDER REJECT</h3></a>
                <h1>{{ $reject }} Orders</h1>
                </div>
                <div class="icon"><i class='bx bx-message-x' style='color:rgba(255, 255, 255, 0.2); font-size: 60px;'  ></i></div>
            </div>


        </div>
    </div>
    <!-- End Content -->

@endsection
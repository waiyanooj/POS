@extends('admin_view/layout/master')

@section('content')
    <!-- Start Main Content -->
    <div class="main-content">
        <div class="back-arrow"><a href="{{ route('admin#orderList', ['orderStatus'=>'all']) }}"><i class='bx bx-arrow-back'
                    style='color:#ffffff; font-size: 25px;'></i>Back</a></div>
        <div class="user-detail">



            <div class="user-detail-box">
                <div class="name_data">
                    <div class="user-name-data" style="color: gray">Name:</div>
                    <div class="user-name-data-2">{{ $user_data[0]['name'] }}</div>
                </div>

                <div class="phone_data">
                    <div class="user-phone" style="color: gray">Phone:</div>
                    <div class="phoneeeeee">{{ $user_data[0]['phone'] }}</div>
                </div>

                <div class="addr_data">
                    <div class="user-addr" style="color: gray">Addr:</div>
                    <div class="addr-data-user">
                        {{ $user_data[0]['address'] ? $user_data[0]['address'] : 'There is no data' }}</div>
                </div>

                <div class="code-data">
                    <div class="order-code" style="color: gray">Order Code:</div>
                    <div class="code-user">{{ $user_data[0]['order_code'] }}</div>
                </div>

                <div class="date-data">
                    <div class="order-date" style="color: gray">Order Date:</div>
                    <div class="date-order-user">{{ $user_data[0]['created_at']->format('d-F-Y') }}</div>
                </div>

                <div class="total-pri">
                    <div class="total-price">Total Price:</div>
                    <div class="price-data">{{ $total_amt }} $<small>( Contain Delivery Charges)</small></div>
                </div>

            </div>


            <div class="data-box">
                @foreach ($payment_Order as $item)
                    <div class="contact">
                        <div class="contact-phone" style="color: gray">Deli Phone:</div>
                        <div class="phone-contact">{{ $item->phone }}</div>
                    </div>

                    <div class="payment">
                        <div class="payment-method" style="color: gray">Payment Method:</div>
                        <div class="pay">{{ $item->acc_type }}</div>
                    </div>

                    <div class="deli">
                        <div class="deli-address" style="color: gray">Deli Address:</div>
                        <div class="address-deli" style="font-size: 16px">{{ $item->address }}</div>
                    </div>

                    <div class="purchase">
                        <div class="purchase-date" style="color: gray">Purchase Date:</div>
                        <div class="data-purchase">{{ $item->created_at->format('d-F-Y') }}</div>
                    </div>


            </div>

            <div class="screenshot-img">
                <img src="{{ asset('payslip/' . $item->payslip_img) }}" alt="" style="width: 240px">
            </div>
            @endforeach
        </div>

        <div class="order-board">
            <div class="order-board-box">
                <div class="order-title">Order Board</div>
                <hr style="border: 0.6px solid #fff; width: 99.7%;">

                <div class="board-title">
                    <div class="board-img"><span>Img</span></div>
                    <div class="board-name">Name</div>
                    <div class="board-order">Order Count</div>
                    <div class="board-stock">Available Stock</div>
                    <div class="board-price">Product Price</div>
                    <div class="board-total">Total Price</div>
                </div>

                @foreach ($order_List as $item)
                    <div class="board-data" style="height: 150px">

                        <input type="hidden" class="productId" value="{{ $item->product_id }}">
                        <div class="boardImg">
                            <img src="{{ asset('productImg/' . $item->image) }}" alt="">
                        </div>

                        <div class="boardName">{{ $item->name }}</div>
                        <div class="boardOrder">{{ $item->count }}</div>
                        <div class="boardStock">{{ $item->stock }}</div>
                        <div class="boardPrice">{{ $item->price }} $</div>
                        <div class="boardTotal">{{ $item->total_amt }} $</div>
                    </div>
                @endforeach


                <hr style="border: 0.6px solid #fff;  width: 99.7%;">

                <div class="board-btn">
                    @if ($user_data[0]['status'] == 'reject')
                        <span style="font-size: 16px; color: red; margin-right: 20px;">This order has already been
                            Rejected.</span>
                    @elseif ($user_data[0]['status'] == 'accept')
                        <span style="font-size: 16px; color: green; margin-right: 20px;">This order has already been
                            Accepted.</span>
                    @elseif ($user_data[0]['status'] == 'pending')
                        <input type="button" style="cursor: pointer" id="btn_order_confirm" value="Confirm"
                            class="confirm">
                        
                            <input type="button"style="cursor: pointer" id="btn_order_reject" value="Reject"
                                class="reject">
                    @endif

                </div>
            </div>
        </div>
    </div>
    <!-- End Main Content -->
@endsection

@section('script')
    <script>
        $(document).ready(function(){

            $('.confirm').click(function() {
            Swal.fire({
                title: "Are you sure?",
                text: "Are your sure to Confirm this Order!",
                icon: "success",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Confirm it!"
            }).then((result) => {
                if (result.isConfirmed) {

                    // Order Confirm & Reduce Stock
                    /////////////////////////////////////////////
                    order_code = $('.code-user').text();
                    order_Product = []

                    $('.board-data').each(function(index, item) {
                        productId = $(item).find('.productId').val();
                        qty = $(item).find('.boardOrder').text();

                        order_Product.push({
                            'product_id': productId,
                            'count': qty,
                        })

                    })

                    data = {
                        'data': order_Product,
                        'order_code': order_code
                    }

                    $.ajax({
                        type: 'GET',
                        url: '/admin/order/confirm',
                        data: Object.assign({}, data),
                        dataType: 'json',
                        success: function(res) {
                            res.status == 'accept' ? window.location.href = "{{ route('admin#orderList',['orderStatus'=>'all']) }}" :
                                location.reload();
                        }
                    })

                    ////////////////////////////////////////////////

                    Swal.fire({
                        title: "Accept!",
                        text: "This Order has been Accept.",
                        icon: "success",
                    });

                    
                    setTimeout(() => {
                        window.location.href = "{{ route('admin#orderList', ['orderStatus' => 'all']) }}"; 
                    }, 2100);
                }
            });
        })



        // Reject

        $('.reject').click(function() {
            Swal.fire({
                title: "Are you sure?",
                text: "Are your sure to Reject this Order!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Reject it!"
            }).then((result) => {
                if (result.isConfirmed) {

                    // Order Reject &
                    /////////////////////////////////////////////
                    
                    order_code = $('.code-user').text();
                    $.ajax({
                        type: 'GET',
                        url: '/admin/order/reject',
                        data: { 'order_code' : order_code},
                        dataType: 'json',
                        success: function(res) {
                            res.status == 'reject' ? location.href = '/admin/order/list' :
                                location.reload();
                        }
                    })

                    ////////////////////////////////////////////////

                    Swal.fire({
                        title: "Reject!",
                        text: "Your Order has been Reject.",
                        icon: "success",
                    });

                    
                    setTimeout(() => {
                        window.location.href = "{{ route('admin#orderList', ['orderStatus' => 'allProduct']) }}"; 
                    }, 2100);
                }
            });
        })

        })
        
    </script>
@endsection



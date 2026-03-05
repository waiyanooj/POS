@extends('user_view/layout/master')

@section('content')
    <!-- Start Cart Box -->
    <section class="cart-page">
        <div class="cart-section">
            <div class="cart-box">
                <div class="cart-container" style="width: 90%">
                    <div class="product-title-text">Image</div>
                    <div class="cart-name">Name</div>
                    <div class="cart-price">Quantity</div>
                    <div class="cart-quantity">Order Code</div>
                    <div class="cart-total">Status</div>
                    <div class="cart-handle">Date</div>

                </div>


              
                  @if (count($orderItem) != 0)
                       @foreach ($orderItem as $item)
                        <div class="cart-container-2" style="border-bottom: 2px solid darkslategray; width: 90%;">
                        <div class="product-title-text">
                            <img src="{{ asset(path: 'productImg/'.$item->image) }}" alt="">
                        </div>

                        <div class="cart-name">{{ $item->name }}</div>
                        <div class="cart-price">{{ $item->count }}</div>
                        <div class="cart-quantity">{{ $item->order_code }}</div>
                        @if ($item->status == 'accept')
                            <div class="cart-total" id="singleTotal" style="color: #00ff51">Accepted <i class='bx bx-check-double' style='color:#00ff51; font-size: 25px;'  ></i></div>
                        @elseif ($item->status == 'reject')
                            <div class="cart-total" id="singleTotal" style="color: red">Rejected <i class='bx bx-message-x' style="color: red; font-size: 25px;"></i></div>
                        @elseif ($item->status == 'pending')
                            <div class="cart-total" id="singleTotal" style="color: yellow">Pending <i class='bx bxs-hourglass-top' style='color:yellow; font-size: 25px;' ></i></div>
                        @endif
                        <div class="cart-handle">
                            <div class="handel-btn">
                               {{ $item->created_at->format('d-F-Y') }}
                            </div>
                        </div>


                    </div>
   
                   @endforeach

                   @else
                    <div class="cart-container-2" style="border-bottom: 2px solid darkslategray; height: 40px; width: 90%; display: flex; align-items: center; justify-content: center;">
                        <div class="cart-name" style="font-size: 20px; font-weight: 500;" >No Order Found</div>
                    </div>
                  @endif
             
            </div>



        </div>
    </section>

    <!-- End Cart Box -->
@endsection



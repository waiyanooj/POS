@extends('user_view/layout/master')

@section('content')
    <div class="container">
        <div class="container-text">
            <h2>All Products</h2>
        </div>
        <div class="search-boxx" style="display: flex; gap: 30px;">
            <form action="{{ route('user#productList') }}" method="get">
                <input type="text" placeholder="Enter Watch..." name="searchKey" value="{{ request('searchKey') }}">
                <button type="submit"><i class='bx bx-search' style="color: #010817; font-size: 20px;"></i></button>
            </form>

            <form action="{{ route('user#productList') }}" method="get">
                <input type="number" placeholder="Enter Minimum Price" name="minPrice" value="{{ request('minPrice') }}">
                <input type="number" placeholder="Enter Maximum Price" name="maxPrice" value="{{ request('maxPrice') }}">
                <button type="submit" style="width: 100px; color: gray;">Search</button>
            </form>
        </div>
        <div class="container-2">

            @foreach ($product_list_user as $item)
                <div class="container-box">

                    <div class="rolex">

                        <div class="product-box">
                            <div class="cart-icon">
                                <form action="{{ route('user#addToCart') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="userId" value="{{ auth()->user()->id }}">
                                    <input type="hidden" name="productId" value="{{ $item->id }}">
                                    <input type="hidden" name="qty" id="qty" value="1"
                                        style=" width: 20px; color: #ffffff; font-size:18px; margin:0 10px; background: transparent; border: none;">

                                    <button type="submit"
                                        style="background: transparent; border: none; cursor: pointer;"><i
                                            class='bx bxs-shopping-bags'
                                            style='color:#ffffff; font-size: 25px;'></i></button>

                                </form>
                            </div>

                            <div class="product-img">
                                <img src="{{ asset('productImg/' . $item->image) }}" alt="">
                            </div>

                            <div class="product-text">
                                <div class="product-name">
                                    <h3>{{ $item->category_name }}</h3>
                                </div>
                                <h4>{{ $item->name }}</h4>
                                <h4 style="display: flex; gap: 10px;">Price - <span style="display: flex; gap: 5px;">$
                                        <span>{{ $item->price }}</span> USD</span></h4>
                                <h4>We has <span>{{ $item->stock }} stocks</span></h4>
                            </div>

                            <div class="product-btn">
                                <form action="{{ route('user#addToCart') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="userId" value="{{ auth()->user()->id }}">
                                    <input type="hidden" name="productId" value="{{ $item->id }}">
                                    <input type="hidden" name="qty" id="qty" value="1"
                                        style=" width: 20px; color: #ffffff; font-size:18px; margin:0 10px; background: transparent; border: none;">

                                    <button type="submit" style=" cursor: pointer;">Buy Now</button>

                                </form>
                                <form action="{{ route('user#action') }}" method="post">
                                    @csrf

                                    <input type="hidden" name="userId" value="{{ auth()->user()->id }}">
                                    <input type="hidden" name="productId" value="{{ $item->id }}">
                                    <button style="background: #0A192F; cursor: pointer;" type="submit">Details</button>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach


        </div>
    </div>
@endsection

@if (Session::has('successCart'))
    @section('script')
        <script>
            Swal.fire({
                position: "center",
                icon: "success",
                title: "{{ session('successCart') }}",
                showConfirmButton: false,
                timer: 1300
            });

            setTimeout(() => {
                window.location.href = '/user/cart/list/'; 
            }, 2100);
        </script>
    @endsection
@endif

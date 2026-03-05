@extends('admin_view/layout/master')

@section('content')
    <div class="main-content">
        <div class="product-list-container">
        <div class="product-list-menu">
            <div class="product-count">
                <button>Product Count ( <span style="color: gold">{{ count($product_data) }}</span> )</button>
                <a href="{{ route('admin#productList',['stockList'=>'allProduct']) }}">All Product</a>
                <a href="{{ route('admin#productList',['stockList'=>'lowAmount']) }}">Low Amount Product List</a>
            </div>

            <div class="search-key">
                <form action="{{ route('admin#productList',['stockList'=>'allProduct']) }}" method="get">
                    <input type="text" name="searchKey" value="{{ request('searchKey') }}" placeholder="Enter Search Key..." style="color: #ffffff">
                    <button type="submit"><i class='bx bx-search-alt-2' style='color:#ffffff; font-size: 20px;' ></i></button>
                </form>
            </div>
        </div>


        <div class="product-list-box">
            <div class="product-title-list">
                <div class="title-img"><span>Img</span></div>
                <div class="title-name">Name</div>
                <div class="title-price">Price</div>
                <div class="title-stock">Stock</div>
                <div class="title-category">Category</div>
            </div>


            @if ($product != null)
                @foreach ($product_data as $item)
                <div class="product-data-list">
                <div class="data-img">
                    <img src="{{ asset($item->image == null ? 'defult-img/defaultimg.png' : 'productImg/' . $item->image) }}" alt="">
                </div>
                <div class="data-name">{{ $item->name }}</div>
                <div class="data-price" style="display: flex; gap: 10px;">{{ $item->price }} <span style="color: #000;">$</span></div>
                <div class="data-stock">
                    <button type="button" >
                        {{ $item->stock }}

                        @if ($item->stock == 0)
                        <div class="low-amt-mess">
                        <span style="background: red; color: #000;">Out of Stock</span>
                        </div>
                        @elseif ($item->stock <= 5)
                        <div class="low-amt-mess">
                        <span>Low Amount Product</span>
                        </div>
                    @endif
                    </button>
                    
                    
                    
                </div>
                <div class="data-category">{{ $item->category_name }}</div>

                <div class="edit-btns">
                    <a href="{{ route('admin#productDetail', $item->id) }}"><i class='bx bxs-message-square-detail' style='color:#ffffff'  ></i></a>
                    <a href="{{ route('admin#productEdit', $item->id) }}"><i class='bx bx-message-square-edit' style='color:gray; font-size: 20px;'  ></i></a>
                    <button type="button" onclick="deleteProduct({{ $item->id }})"><i class='bx  bx-trash' style='color:red; font-size: 20px;'></i> </button>
                </div>
            </div>

            @endforeach
                
                @else
                   <div class="product-data-list" style="display: flex; align-items: center; justify-content: center; font-size: 25px; color: gray;">
                There is No Data
                </div>
            @endif
            

            
        </div>
        </div>
    </div>
@endsection


@section('script')
<script>
    var stockList = '{{ $stockList }}';
    function deleteProduct(id){
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
            }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                title: "Deleted!",
                text: "Your file has been deleted.",
                icon: "success",
                });

                // delete function loading process
                setTimeout(() => {
                  window.location.href = "{{ route('admin#productList',['stockList'=>'allProduct']) }}"; // delete process (absolute path)
                }, 2100);
            }
            });
        
    }
</script>
@endsection
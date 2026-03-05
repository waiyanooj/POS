@extends('admin_view/layout/master')

@section('content')

    <div class="main-content">

        <div class="order-list">

            <form action="{{ route('admin#orderList', ['orderStatus' => 'all']) }}" method="get">
                <div class="order-list-search">
                    <input type="text" name="searchKey" placeholder="Enter Search Key..." value="{{ request("searchKey") }}">
                    <button type="submit"><i class='bx bx-search-alt-2' style='color:#ffffff; font-size: 20px;'></i></button>
                </div>
            </form>

            <div class="p-a-r">
                <div class="par">
                <a href="{{ route('admin#orderList', ['orderStatus' => 'all']) }}">All State</a>
                <a href="{{ route('admin#orderList', ['orderStatus' => 'pending']) }}">Pending</a>
                <a href="{{ route('admin#orderList', ['orderStatus' => 'accept']) }}">Accept</a>
                <a href="{{ route('admin#orderList', ['orderStatus' => 'reject']) }}">Reject</a>
                <div class="total-sale-amount" style=" display: flex; align-items: center; gap: 5px; justify-content: center;">Total Accept Amount without Deli - <span style="color: gold">( {{ $total }} $ )</span> </div>
                </div>
            </div>
            <div class="order-list-box">
                <div class="order-list-title" style='width: 90%;'>
                    <div class="order-list-date" style="width: 25%"><span>Date</span></div>
                    <div class="order-list-code" style="width: 20%">Order Code</div>
                    <div class="order-list-user" style="width: 20%">User Name</div>
                    <div class="order-list-action" style="width: 20%">Status</div>
                </div>


                @if ($admin_OrderList != null)
                    @foreach ($admin_OrderList as $item)
                        <div class="order-list-data" style="width: 90%;">
                            <div class="order-data-date" style="width: 25%">
                                <span>{{ $item->created_at->format('d-F-Y') }}</span></div>
                            <div class="order-data-code" style="width: 20%">{{ $item->order_code }}</div>
                            <div class="order-data-user" style="width: 20%">{{ $item->name }}</div>
                            @if ($item->status == 'accept')
                                <div class="order-data-action" style="width: 10%; color: green;">Accept</div>
                            @elseif ($item->status == 'pending')
                                <div class="order-data-action" style="width: 10%; color: yellow;">Pending</div>
                            @elseif ($item->status == 'reject')
                                <div class="order-data-action" style="width: 10%; color: red;">Reject</div>
                            @endif
                            <div class="order-data-detail"
                                style="width: 20%; display: flex; align-items: center; justify-content: center; gap: 10px;">
                                <div class="icon-border"
                                    style="background: transparent; border: 2px solid #fff; width: 40px; height: 40px; border-radius: 50px; display: flex; align-items: center; justify-content: center;">
                                    <a href="{{ route('admin#orderDetail', ['orderStatus' => 'pending','order_code' => $item->order_code]) }}"
                                        style='text-decoration: none; display: flex; width: 100%; height: 100%; align-items: center; justify-content: center;'><i
                                            class='bx bxs-detail' style="color: #649cf1; font-size: 20px"></i></a>

                                </div>

                                <div class="icon-border"
                                    style="background: transparent; width: 40px; height: 40px; border-radius: 50px; display: flex; align-items: center; justify-content: center;">
                                    <button onclick="deleteOrderList({{ $item->id }})"
                                        @if ($item->status == 'pending') disabled @endif type="button"
                                        style='text-decoration: none; background: #0A192F; border-radius: 50px; cursor: pointer; display: flex; width: 100%; height: 100%; align-items: center; justify-content: center;'><i
                                            class='bx bxs-trash-alt' style="color: red; font-size: 20px;"></i></button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="order-list-data"
                        style="width: 90%; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 20px; color: gray">There is no Data!</span>
                    </div>
                @endif

            </div>
        </div>


    </div>

@endsection

@section('script')
    <script>
        var accountList = '{{ $orderStatus }}'
        function deleteOrderList(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "If you delete this, it will also be deleted from the order list on the user site.",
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
                        window.location.href = '/admin/order/'+ accountList +'/delete/' +
                        id; // delete process (absolute path)
                    }, 2100);
                }
            });

        }
    </script>
@endsection

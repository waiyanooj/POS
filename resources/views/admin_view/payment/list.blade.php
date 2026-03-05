@extends('admin_view/layout/master')

@section('content')
    <!-- Start Content -->
    <div class="main-content">
        <div class="create_category_search">
        <h2>Payment Create & List Page</h2>
        <div class="search-box">
            <form action="{{ route('admin#payList') }}" method="get">
                <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}">
                <button type="submit"><i class='bx bx-search' style="color: white; font-size: 20px;"></i></button>
            </form>
        </div>
        </div>

        {{-- Create Form --}}
        <div class="coc">
        <form action="{{ route('admin#payList#create') }}" method="post">
            @csrf
            <div class="acc-container">
                <div class="acc-box">
                    <div class="acc-name">
                        <input type="text" name="accName" placeholder="Enter Your Account Name" value="{{ old('accName') }}">
                        <span style="color: red">
                            @error('accName')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div class="acc-number">
                        <input type="text" name="accNumber" placeholder="Enter Your Account number" value="{{ old('accNumber') }}">
                        <span style="color: red">
                            @error('accNumber')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div class="acc-type">
                        <input type="text" name="accType" placeholder="Enter Your Account type" value="{{ old('accType') }}">
                        <span style="color: red">
                            @error('accType')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div class="acc-create-btn">
                        <button type="submit">Create</button>
                    </div>
                </div>
            </div>
        </form>


        {{-- List --}}
         <div class="payment-list-box">

                        <div class="payment-title">

                            <div class="payment-title-name">Acc Name</div>
                            <div class="payment-title-number">Acc Number</div>
                            <div class="payment-title-type">Acc Type</div>
                        </div>
                        @if ($payment_count != null)
                            @foreach ($payment_data as $item)
                                <div class="payment-data">
                                    <div class="payment-data-name">{{ $item->acc_name }}</div>
                                    <div class="payment-data-number">{{ $item->acc_number }}</div>
                                    <div class="payment-data-type">{{ $item->acc_type }}</div>

                                    <div class="payment-icons">
                                    <a href="{{ route('admin#payList#edit', $item->id )}}"><i class='bx bx-message-square-edit' style='color:#ffffff; font-size: 20px;'  ></i></a>
                                    <button type="button" onclick="deletePayment({{ $item->id }})"><i class='bx bxs-trash-alt' style='color:#ff0000; font-size: 20px;'  ></i></button>
                            </div>
                        </div> 
                            @endforeach
                            @else

                             <div class="product">
                            <h3 style="width: 100%; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 400; color: gray;">There is no Category Here!</h3>
                            </div>
                       
                        @endif
                        
                        </div>
                <!-- End List -->
        </div>
    </div>
    <!-- End Content -->
@endsection

{{-- Success Animate Process --}}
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
                window.location.href = '/admin/payment/list'; // absolute path
            },1300)
    </script>
@endsection
@endif


{{-- Delete Animate Process --}}
@section('script')
<script>
    function deletePayment(id){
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
                  window.location.href = '/admin/payment/delete/' + id; // delete process (absolute path)
                }, 2100);
            }
            });
        
    }
</script>
@endsection
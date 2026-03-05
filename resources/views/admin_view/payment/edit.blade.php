@extends('admin_view.layout.master')

@section('content')
    <div class="main-content">
    <div class="coc" style=" height: 80vh; justify-content: center;">
     <form action="{{ route('admin#payList#update', $payment->id) }}" method="post">
        @csrf
            <div class="acc-container">
                <div class="acc-box">
                    <div class="acc-name">
                        <input type="text" name="accName" placeholder="Enter Your Account Name" value="{{ old('accName', $payment->acc_name) }}">
                        <span style="color: red">
                            @error('accName')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div class="acc-number">
                        <input type="text" name="accNumber" placeholder="Enter Your Account number" value="{{ old('accNumber', $payment->acc_number) }}">
                        <span style="color: red">
                            @error('accNumber')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div class="acc-type">
                        <input type="text" name="accType" placeholder="Enter Your Account type" value="{{ old('accType', $payment->acc_type) }}">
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

            setTimeout(() =>{
                window.location.href = '/admin/payment/list'; // absolute path
            },1300)
    </script>
@endsection
@endif
@extends('user_view/layout/master')

@section('content')
    <section class="payment-section">
        <div class="payment-container">
            <div class="payment-box">
                <div class="header-section" style="display: flex">
                    <div class="header-content">
                        <h2>Payment Page</h2>
                        <div class="payment-acc">
                            <div class="user" id="acc_name">Account Name : <span style="font-weight: 700"></span></div>
                            <div class="acc-name" id="acc_number">Account Number : <span style="font-weight: 700"></span>
                            </div>
                        </div>
                    </div>


                </div>
                <hr>
                <div class="pay-info">
                    <h3>Payment Information</h3>
                    <form action="{{ route('user#payment') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="data">
                            <div class="user-info">
                                <div class="username">
                                    <input type="text" name="username" value="{{ auth()->user()->name }}"
                                        placeholder="Username" style="display: flex; flex-direction: column; color: #fff;"
                                        disabled>
                                    <span>
                                        @error('username')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <div class="phone_number">
                                    <input type="number" name="phone_number" value="{{ auth()->user()->phone }}"
                                        placeholder="09xxxxxxxx">
                                    <span>
                                        @error('phone_number')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>

                                <div class="addressed">
                                    <input type="text" name="address" placeholder="Address">
                                    <span>
                                        @error('address')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                            </div>
                            <div class="payment-method">
                                <div class="payment_select">
                                    <select name="payment_Type" id="payment_Type">
                                        <option value="">Choose Payment Method</option>
                                        @foreach ($paymentMethod as $item)
                                            <option value="{{ $item->id }}">{{ $item->acc_type }}</option>
                                        @endforeach
                                    </select>
                                    <span>
                                        @error('payment_Type')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>

                                <div class="payslip">
                                    <input type="file" name="payslipImage" id="" placeholder="Payslip Image"
                                        onchange="previewImg(event)">
                                    <span>
                                        @error('payslipImage')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                            </div>

                            <div class="order-info">
                                <div class="order-code">Order Code : <span
                                        style="color: rgb(86, 255, 86)">{{ $order_Code }}</span></div>
                                <div class="total-amount">Total Amount : <span>$ {{ $total_amount }}</span></div>
                            </div>

                            <div class="buy-btn">
                                <button type="submit"><i class='bx bx-cart-alt'
                                        style='color:#ffffff; font-size: 26px;'></i> Confirm</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="pre-img" id="payslip_preview" style=" padding: 10px; border-radius: 10px;">
                <img src="" alt="" style="width: 350px" id="preview" accept="image/*">
            </div>

        </div>

    </section>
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

            setTimeout(() => {
                window.location.href = '/user/cart/orderList';
            }, 2100);
        </script>
    @endsection
@endif

@section('script')
    <script>
        let payments = @json($paymentMethod);
        console.log(payments);
    </script>
@endsection

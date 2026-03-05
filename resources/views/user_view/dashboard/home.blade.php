@extends('user_view/layout/master')


@section('content')
    <!-- Start Home Section -->
    <section id="home">
        <div class="home">
            <div class="model">
                <model-viewer src="{{ asset('user_template/3d/3d_watch_no_brand_made_in_cinema_4d.glb') }}"
                    alt="Antique Pocket Watch" camera-controls auto-rotate autoplay exposure="1.2" tabindex="-1">
                </model-viewer>
            </div>

            <div class="home-text">
                <div class="logo-text">
                    <img src="{{ asset('user_template/img/logo.png') }}" alt="">
                    <h3>Watch Premium</h3>
                </div>
                <p>Discover the epitome of luxury and craftsmanship with our exclusive collection of premium watches. Each
                    timepiece is meticulously designed to reflect elegance, precision, and timeless style. Elevate your
                    wristwear game and make a statement with our exquisite selection of watches that blend tradition with
                    modern sophistication.</p>
                <a href="#products" class="btn">Shop Now</a>
            </div>
        </div>
    </section>
    <!-- End Home Section  -->

    <!-- Start Products Section -->

    <Section id="products">

        <div class="title">
            <h2>Our Products, The Best and Newest!</h2>
            <p>Explore our exclusive collection of premium watches, where timeless elegance meets modern craftsmanship. Each
                timepiece is a testament to precision and style, designed to elevate your wristwear game. Discover the
                perfect blend of tradition and innovation in every watch we offer.</p>
        </div>

        <div class="product-list">

            @foreach ($user_acc as $item)
                <div class="rolex">

                    <div class="product-box">
                        <div class="cart-icon">
                            <form action="{{ route('user#addToCart') }}" method="post">
                                @csrf
                                <input type="hidden" name="userId" value="{{ auth()->user()->id }}">
                                <input type="hidden" name="productId" value="{{ $item->id }}">
                                <input type="hidden" name="qty" id="qty" value="1"
                                    style=" width: 20px; color: #ffffff; font-size:18px; margin:0 10px; background: transparent; border: none;">

                                <button type="submit" style="background: transparent; border: none; cursor: pointer;"><i
                                        class='bx bxs-shopping-bags' style='color:#ffffff; font-size: 25px;'></i></button>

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
                                <input type="hidden" class="userId" name="userId" value="{{ auth()->user()->id }}">
                                <input type="hidden" class="productId" name="productId" value="{{ $item->id }}">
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
            @endforeach

        </div>

        <div class="all-products">
            <a href="{{ route('user#productList') }}">See All Products <i class='bx bx-chevrons-right'
                    style='color:#ffffff; font-size: 26px; margin-top: 5px;'></i></a>
        </div>


    </Section>
    <!-- End Products Section   -->

    <!-- Start Contact(Footer) Section -->
    <section id="contact">

        <footer>

            <div class="footer-content">
                <h3>Watch Premium</h3>
                <p>Contact us for inquiries, support, or feedback. We're here to assist you with all your watch needs. Reach
                    out via email, phone, or our social media channels. Your satisfaction is our priority!</p>
                <div class="input-box">
                    <input type="email" class="email" name="email" placeholder="Enter your email" required>
                    <button type="button" id="contactBtn">Subscribe</button>
                </div>
                <div class="socials">
                    <a href="#"><i class='bx bxl-facebook-circle' style='color:#ffffff; font-size: 30px;'></i></a>
                    <a href="#"><i class='bx bxl-twitter' style='color:#ffffff; font-size: 30px;'></i></a>
                    <a href="#"><i class='bx bxl-instagram' style='color:#ffffff; font-size: 30px;'></i></a>
                    <a href="#"><i class='bx bxl-linkedin-square' style='color:#ffffff; font-size: 30px;'></i></a>
                </div>
            </div>
            <hr>

            <div class="user-box">
                <div class="shop-info">
                    <h3>Shop Info</h3>
                    <div class="shop">
                        <a href="#">About us</a>
                        <a href="#">Contact us</a>
                        <a href="#">Privacy Policy</a>
                        <a href="#">Terms & Conditions</a>
                        <a href="#">Return Policy</a>
                        <a href="#">FAQs & Help</a>
                    </div>
                </div>
                <div class="user-info">
                    <h3>Account</h3>
                    <div class="account">
                        <a href="#">My Account</a>
                        <a href="#">Shop details</a>
                        <a href="#">Shopping Cart</a>
                        <a href="#">Wishlist</a>
                        <a href="#">Order History</a>
                        <a href="#">International Orders</a>
                    </div>
                </div>
                <div class="shop-detail">
                    <h3>Contact</h3>
                    <div class="address">
                        <p>123 Watch St, Time City, Country</p>
                        <p>Email: Example@gmail.com</p>
                        <p>Phone: +123 456 7890</p>
                        <p>payment Accept</p>
                        <div class="img">
                            <img src="{{ asset('user_template/img/cb.jpg') }}" alt="">
                            <img src="{{ asset('user_template/img/yoma.jpeg') }}" alt="">
                            <img src="{{ asset('user_template/img/wave.jpg') }}" alt="">
                            <img src="{{ asset('user_template/img/Kpay.png') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>Design & Create by <a href="#">Aiden</a></p>
                <p>&copy; 2024 Watch Premium. All rights reserved.</p>
            </div>
            {{-- Start Contact Box Section --> --}}
            <div class="contact-container" style="display: none;" id="contactContainer">
                <form action="{{ route('user#contact#user') }}" method="post">
                    @csrf
                    <div class="contact-box">
                        <div class="headdd">
                            <h2>Contact Us</h2>
                        </div>
                        <div class="close-contact-btn">
                            <button class="later" type="button" onclick="closeContact()"><i class='bx bx-x'
                                    style="color: #fff; font-size: 35px;"></i></button>
                        </div>

                        <div class="input-contact">
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                            <input type="text" name="user_name" value="{{ auth()->user()->name }}"
                                placeholder="User Name">
                            <input type="email" name="user_email" placeholder="Email"
                                value="" required>
                            <input type="text" name="title" placeholder="Title">
                            <textarea name="message" placeholder="Your Message"></textarea>

                            <button type="submit">Send Message <i class='bx bxs-send'
                                    style='color:#fff; font-size: 20px; margin-top: 3px'></i></button>
                        </div>

                    </div>
                </form>
            </div>
            {{-- End Contact Box Section --}}

        </footer>
    </section>
    <!-- End Contact(Footer) Section -->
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
                window.location.href = '/user/cart/list/'; // 
            }, 2100);
        </script>
    @endsection
@endif

{{-- Contact Success --}}
@if (Session::has('contactSuccess'))
    @section('script')
        <script>
            Swal.fire({
                position: "center",
                icon: "success",
                title: "{{ session('contactSuccess') }}",
                showConfirmButton: false,
                timer: 1300
            });

            setTimeout(() => {
                window.location.href = '/user/home/'; // 
            }, 2100);
        </script>
    @endsection
@endif


{{-- Contact --}}
@section('script')
    <script>
        $(document).ready(function() {
            $('#contactBtn').click(function() {
                let email = $('.email').val();
                $('input[name="user_email"]').val(email);
                 $('#contactContainer').css('display','flex');
            })
        })
    </script>
@endsection

@extends('user_view/layout/master')

@section('content')
    <div class="contact-container" id="ratingModal" style="display: none;">
        <div class="contact-box">
            <div class="headdd">
            <h2>Contact Us</h2>
            </div>
            <div class="close-contact-btn">
                <button class="later" onclick="closeContact()"><i class='bx bx-x'
                        style="color: #fff; font-size: 35px;"></i></button>
            </div>
            <div class="input-contact">
                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}" >
                <input type="text" name="user_name" value="{{ auth()->user()->name }}" placeholder="User Name">
                <input type="email" name="user_email" placeholder="Email">
                <input type="text" name="title" placeholder="Title">
                <textarea name="message" placeholder="Your Message"></textarea>

                <button type="submit">Send Message <i class='bx bxs-send' style='color:#fff; font-size: 20px; margin-top: 3px' ></i></button>
            </div>
        </div>
    </div>
@endsection
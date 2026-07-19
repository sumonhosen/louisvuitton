@extends('layouts.frontend-app')
@section('content')

   
    <header data-v-4b5885ea="" class="login">
        <div data-v-4b5885ea="" class="login_box">
            <a href="/">
                <p data-v-4b5885ea="" class="title_text" style="padding: 0px;">Home
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
                        <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
                    </svg>
                    Log in 
                </p>
            </a>
            <p data-v-4b5885ea="" style="font-size: 28px; font-weight: bold; margin-top: 25px; color: rgb(0, 0, 0);">Log in to Your Account</p>
            <div data-v-4b5885ea="" class="login_box_1">
                <form data-v-4b5885ea="" class="van-form" id="loginForm">
                    @csrf
                    <p data-v-4b5885ea="" class="font1">Phone Number</p>
                    <div data-v-4b5885ea="" class="country">
                        <div data-v-4b5885ea="" class="countrybox">
                            <span data-v-4b5885ea="">+880</span>
                            <div data-v-4b5885ea="" class="down-icon">
                                <i data-v-4b5885ea="" class="van-icon van-icon-arrow-down"><!----></i>
                            </div>
                        </div>
                        <div data-v-4b5885ea="" class="van-cell van-field">
                            <div class="van-cell__value van-cell__value--alone van-field__value">
                                <div class="van-field__body">
                                    <input type="tel" id="mobileNumber" name="mobileNumber" placeholder="Please Enter Mobile Phone Number" class="van-field__control">
                                </div>
                            </div>
                        </div><!---->
                    </div>
                    <div id="frozenMessage"></div>
                    <p data-v-4b5885ea="" class="font1">Password</p>
                    <div data-v-4b5885ea="" class="country">
                        <div data-v-4b5885ea="" class="van-cell van-field">
                            <div class="van-cell__value van-cell__value--alone van-field__value">
                                <div class="van-field__body">
                                    <input type="password" name="password" id="password" placeholder="Please Enter Password" class="van-field__control">
                                </div>
                            </div>
                        </div><!---->
                    </div>
                    <div id="error-password" style="color: red; margin-bottom: 10px;"></div>
                    <div id="login-success" style="color: green; font-weight:bold; margin-bottom: 10px;"></div>
                
       
                    <p data-v-4b5885ea="" class="font1">FORGET? </p>
                    <button data-v-4b5885ea="" type="submit" id="btnLogin" class="button_1 van-button van-button--default van-button--normal">
                        <div data-v-4b5885ea="" class="van-button__content">
                            <span data-v-4b5885ea="" class="van-button__text">Log in</span>
                        </div>
                    </button>
                 </form>
            </div>
            <p data-v-4b5885ea="" style="font-weight: bold; margin-top: 30px; color: rgb(0, 0, 0);">Don't have account?</p>
            <p data-v-4b5885ea="" style="color: rgb(0, 0, 0);">Create one and join Freedom to view your orders and earn Freedom rewards</p>
            <a href="/register">
            <button data-v-4b5885ea=""  class="van-button van-button--default van-button--normal" style="width: 100%; border-color: rgb(0, 0, 0); border-radius: 5px; margin: 25px 0px; color: rgb(0, 0, 0); font-size: 19px; font-weight: bold; background-color: rgb(255, 255, 255);">
                <div data-v-4b5885ea="" class="van-button__content">
                    <span data-v-4b5885ea="" class="van-button__text"> Create Account </span>
                </div>
            </button>
            </a>
            <p data-v-4b5885ea="" style="color: rgb(0, 0, 0);">By creating an account, you agree to our Terms &amp; Conditions, Privacy Policy and 
                <u data-v-4b5885ea="">Agreement.</u>
            </p>
        </div>
        <style>
            .sk {
                background: #C00017 !important;
            }
        </style>
        
        <footer class="footer sk">
            <div class="footer-logo"><img src="/img/ctlogo.png" height="65px"></div>
            <div class="footer-links">
                <a href="#">Terms & Conditions</a>
                <a href="#">Privacy</a>
            </div>
        </footer>

        {{--

        <div class="van-overlay" style="z-index: 2003; display: none;"></div>
        <div data-v-4b5885ea="" class="van-popup van-popup--bottom" style="z-index: 2004; display: none;">
            <div data-v-4b5885ea="" class="van-picker">
                <div class="van-picker__toolbar">
                    <button type="button" class="van-picker__cancel">cancel</button>
                    <button type="button" class="van-picker__confirm">Confirm</button>
                </div><!---->
                <div class="van-picker__columns" style="height: 264px;">
                    <div class="van-picker-column">
                        <ul class="van-picker-column__wrapper" style="transform: translate3d(0px, 110px, 0px); transition-duration: 200ms; transition-property: all;">
                            <li role="button" tabindex="0" class="van-picker-column__item van-picker-column__item--selected" style="height: 44px;">
                                <div class="van-ellipsis">880</div>
                            </li>
                            <li role="button" tabindex="0" class="van-picker-column__item" style="height: 44px;">
                                <div class="van-ellipsis">91</div>
                            </li>
                            <li role="button" tabindex="0" class="van-picker-column__item" style="height: 44px;">
                                <div class="van-ellipsis">60</div>
                            </li>
                            <li role="button" tabindex="0" class="van-picker-column__item" style="height: 44px;">
                                <div class="van-ellipsis">62</div>
                            </li>
                            <li role="button" tabindex="0" class="van-picker-column__item" style="height: 44px;">
                                <div class="van-ellipsis">63</div>
                            </li>
                            <li role="button" tabindex="0" class="van-picker-column__item" style="height: 44px;">
                                <div class="van-ellipsis">65</div>
                            </li>
                            <li role="button" tabindex="0" class="van-picker-column__item" style="height: 44px;">
                                <div class="van-ellipsis">66</div>
                            </li>
                        </ul>
                    </div>
                    <div class="van-picker__mask" style="background-size: 100% 110px;"></div>
                    <div class="van-hairline-unset--top-bottom van-picker__frame" style="height: 44px;">

                    </div>
                </div>
            <!---->
            </div>
        </div><!---->   --}}
    </header>
    <div id="alertMessage"></div>
@endsection

@section('script')
<script>

    $(document).ready(function () {
        $('#loginForm').submit(function (e) {
            e.preventDefault();
            
            const loading = `<div class="loading"></div> `;
            $('.error-message').text('');
            
            $('#btnLogin')
                .html(loading)
                .prop('disabled', true)
                .css('background', '#000');
            const formData = $(this).serialize();
            
            $.ajax({
                url: "{{ route('login-member') }}",
                method: 'POST',
                data: formData,
                success: function (response) {
                    if(response.status === 'success') {
                        window.location.href = response.redirect;
                        $('#login-success').text(response.message);
                    }else if(response.status === 'errorFrozen'){
                        $('#frozenMessage').html(`<div class="van-toast van-toast--middle van-toast--text" style="z-index: 2017;">
                                                    <div class="van-toast__text">${response.message}</div>
                                                </div>`);
                        setTimeout(function() {
                            $('#frozenMessage').html('');
                        }, 1000); 
                    }else{
                        $('#error-password').text(response.message);
                    }
                    $('#btnLogin')
                        .text('Log In')
                        .prop('disabled', false)
                        .css('background', '#000');
                },
                error: function (xhr) {
                    $('#btnLogin')
                        .text('Log In')
                        .prop('disabled', false)
                        .css('background', '#000');

                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, value) {
                            $('#error-' + key).text(value[0]);
                        });
                    } else {
                        alert('Something went wrong!');
                    }
                }
            });
        });
    });
    
    $(document).on('click', '#confirmok', function () {
        $('#alertMessage').html('');
    });

</script>
@endsection

<!DOCTYPE html>
<html lang="en" style="font-size: 136.6px;">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,minimum-scale=1,user-scalable=no">
    <meta http-equiv="cache-control" content="no-cache">
    <meta http-equiv="expires" content="0">
    <meta http-equiv="pragma" content="no-cache">
    <link rel="shortcut icon" type="image/png" href="img/opengraph_v1.png">
    <title>Sky Scanner</title>
    <style>
        html {
            -moz-user-select: none;
            /* Firefox私有属性 */
            -webkit-user-select: none;
            /* WebKit内核私有属性 */
            -ms-user-select: none;
            /* IE私有属性(IE10及以后) */
            -khtml-user-select: none;
            /* KHTML内核私有属性 */
            -o-user-select: none;
            /* Opera私有属性 */
            user-select: none;
            /* CSS3属性 */
        }
        .css-1dztziv {
            top: 10px !important;
            bottom: unset !important;
            position: relative;
        }

        .info {
            position: absolute;
            display: block;
            width: 10px;
            height: 10px;
            background: red;
            border-radius: 50%;
            top: 4px;
            right: 3px;
        }

        .css-mq01fk {
            display: none;
        }
        .van-hairline--bottom[data-v-5fd34f82]{
            background:#001e3c;
        }
        .font1{
            color:black !important;
            font-weight:bold;
        }
       
        .captcha-container {
            width: 60px;
            height: 53px;
            background: #f0f0f0;
            border: 2px solid #ccc;
            position: relative;
            font-family: 'Courier New', Courier, monospace;
            user-select: none;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .captcha-text {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 3px;
            color: #222;
            text-transform: uppercase;
            transform: rotate(-5deg);
            filter: drop-shadow(2px 2px 1px rgba(0,0,0,0.15));
            position: relative;
            z-index: 2;
        }

        /* Add noise lines */
        .captcha-line {
            position: absolute;
            height: 2px;
            background: rgba(0, 0, 0, 0.15);
            width: 100%;
            top: 15px;
            left: 0;
            transform: rotate(15deg);
        }
        .captcha-line:nth-child(2) {
            top: 40px;
            transform: rotate(-10deg);
        }
        .captcha-line:nth-child(3) {
            top: 60px;
            transform: rotate(5deg);
        }

        /* Add random dots/noise */
        .noise-dot {
            position: absolute;
            background: rgba(0,0,0,0.2);
            border-radius: 50%;
            width: 3px;
            height: 3px;
        }
        /* Example positions */
        .dot1 { top: 10px; left: 30px; }
        .dot2 { top: 45px; left: 80px; }
        .dot3 { top: 20px; left: 140px; }
        .dot4 { top: 50px; left: 170px; }
        
    

    </style>
    
    <link href="{{URL::asset('assets/admin/css/style.css')}}" rel="stylesheet" />
</head>
    <body style="font-size: 12px;">

        <noscript>
            <strong>We're sorry but maizuo-h6 doesn't work properly without JavaScript enabled. Please enable it to continue.</strong>
        </noscript>
        <div data-v-38448419="" class="app" >
           
        <header data-v-6c702a1b="" data-v-38448419="" class="login">
            <div data-v-6c702a1b="" style="padding: 0px 4vh; text-align: left; color: rgb(255, 255, 255);">
                <div data-v-6c702a1b="" 
                    style="font-size: 42px; font-weight: bolder; padding-top: 60vh;">
                    <p data-v-6c702a1b="">BOOK YOUR</p>
                    <p data-v-6c702a1b="">FLIGHT</p>
                    <p data-v-6c702a1b="">IN MINUTES!</p>
                </div>
                <p data-v-6c702a1b="" style="font-size: 14px; margin-top: 3vh;">Our offers a wide selection of flights, a convenient search engine, and reliable booking options.</p>
                <button data-v-6c702a1b="" class="van-button van-button--default van-button--normal" style="width: 100%; background: rgb(6, 35, 78); font-size: 23px; color: rgb(255, 255, 255); border-radius: 5px; border: none; margin-top: 2vh;">
                    <div data-v-6c702a1b="" class="van-button__content" >
                        <span data-v-6c702a1b="" class="van-button__text" style="color:white">Sign Up</span>
                    </div>
                </button>
                <div data-v-6c702a1b="" style="border-bottom: 1px solid rgb(255, 255, 255); font-size: 23px; display: inline-block; margin-top: 2.5vh;">
                    <div data-v-6c702a1b="" style="display: flex; align-items: center;">
                        <p data-v-6c702a1b="">Sign Up</p>
                        <i data-v-6c702a1b="" class="van-icon van-icon-arrow" style="color: rgb(255, 255, 255); font-size: 14px;"><!----></i>
                        <i data-v-6c702a1b="" class="van-icon van-icon-arrow" style="margin-left: -5px; color: rgb(255, 255, 255); font-size: 14px;"><!----></i>
                    </div>
                </div>
            </div>
            <div data-v-5fd34f82="" data-v-6c702a1b="" ></div>
            <div class="van-overlay" style="z-index: 2001;" ></div>

            <div data-v-6c702a1b="" class="loginBox van-popup van-popup--center" style="z-index: 2002;background:#001e3c;" >
                <a href="/register" data-v-6c702a1b="" style="padding: 0px 2vh; width: 100%;margin-top:160px;">
                    <div data-v-6c702a1b="" style="display: flex; align-items: center; justify-content: space-between; margin-top: 1.5vh;">
                        <img data-v-3a94c9fa="" src="data:image/png;base64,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" alt="" style="width: 2vh; margin-right: 2vh;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" height="40" width="170"  viewBox="0 0 910 149" class="bpk-logo_bpk-logo__OTU4O bpk-logo_bpk-logo__inline__MTY1N GlobalHeader_logoDark__NjE1M">
                                <path d="M100.1 127c2.1 0 4.1-.5 6-1.6l21.9-12.6c4.4-2.5 9.5-3.6 14.6-3 26.6 3.1 45.2 8.1 50.7 9.7 1.1.3 2.4-.1 3.1-1 .9-1.1 2-2.9 2.9-5.5.8-2.5.9-4.6.8-6.1-.1-1.2-.9-2.3-2.1-2.6-8.6-2.5-46.7-12.8-97.9-12.8s-89.3 10.3-97.9 12.8c-1.2.3-2 1.4-2.1 2.6-.1 1.4 0 3.5.8 6.1.8 2.6 2 4.4 2.9 5.5.7.9 2 1.3 3.1 1 5.5-1.6 24.2-6.6 50.7-9.7 5.1-.6 10.2.5 14.6 3l21.9 12.6c1.9 1.1 4 1.6 6 1.6zM63.6 56.1c1.2 2.1 3.1 3.5 5.3 4.1 2.2.6 4.5.3 6.6-.9 2.1-1.2 3.5-3.1 4.1-5.3.6-2.2.3-4.5-.9-6.6L59 13.3c-.6-1.1-1.9-1.5-3.1-1.4-1.6.1-3.8.9-6.4 2.4-2.6 1.5-4.4 3-5.3 4.3-.7 1-.9 2.3-.3 3.4l19.7 34.1zm-18 24.4c2.1 1.2 4.5 1.4 6.6.9 2.2-.6 4.1-2 5.3-4.1 1.2-2.1 1.4-4.5.9-6.6-.5-2.1-2-4.1-4.1-5.3L20.2 45.7c-1.1-.6-2.4-.4-3.4.3-1.3.9-2.8 2.7-4.3 5.3-1.5 2.6-2.3 4.8-2.4 6.4-.1 1.3.4 2.5 1.4 3.1l34.1 19.7zM108.8 44c0 2.4-1 4.6-2.5 6.2-1.6 1.6-3.7 2.5-6.2 2.5-2.4 0-4.6-1-6.2-2.5-1.6-1.6-2.5-3.7-2.5-6.2V4.7c0-1.3.8-2.3 2-2.8 1.4-.7 3.7-1.1 6.7-1.1s5.3.4 6.7 1.1c1.1.6 2 1.5 2 2.8V44zm27.8 12.1c-1.2 2.1-3.1 3.5-5.3 4.1-2.2.6-4.5.3-6.6-.9-2.1-1.2-3.5-3.1-4.1-5.3-.6-2.2-.3-4.5.9-6.6l19.7-34.1c.6-1.1 1.9-1.5 3.1-1.4 1.6.1 3.8.9 6.4 2.4 2.6 1.5 4.4 3 5.3 4.3.7 1 .9 2.3.3 3.4l-19.7 34.1zm18 24.4c-2.1 1.2-4.5 1.4-6.6.9-2.2-.6-4.1-2-5.3-4.1-1.2-2.1-1.4-4.5-.9-6.6.6-2.2 2-4.1 4.1-5.3L180 45.7c1.1-.6 2.4-.4 3.4.3 1.3.9 2.8 2.7 4.3 5.3 1.5 2.6 2.3 4.8 2.4 6.4.1 1.3-.4 2.5-1.4 3.1l-34.1 19.7zm217.5-27.1h16.4c.6 0 1.1.4 1.4.9l16.3 41.8L422 54.3c.2-.6.8-.9 1.4-.9h16.1c1.1 0 1.8 1.1 1.3 2l-40 91.8c-.2.5-.8.9-1.3.9h-14.2c-1 0-1.8-1.1-1.3-2l13.7-32.1-26.8-58.6c-.6-.9.1-2 1.2-2zm242.1 9.3v-7.8c0-.8.7-1.5 1.5-1.5h14.5c.8 0 1.5.7 1.5 1.5v62.3c0 .8-.7 1.5-1.5 1.5h-14.5c-.8 0-1.5-.7-1.5-1.5V109c-3.1 4.8-9.9 11.1-21 11.1-21.2 0-32.2-16.2-32.2-34.3 0-23.6 16.4-33.7 31.7-33.7 10.1-.1 17.1 4.7 21.5 10.6zm-35.7 23.2c0 11.2 6.9 19.8 18 19.8s18.2-7.5 18.2-19-6.9-20.3-18.7-20.3c-11.1 0-17.5 8.6-17.5 19.5zm66.3 31.3V54.9c0-.8.7-1.5 1.5-1.5h14.5c.8 0 1.5.7 1.5 1.5v8.5c3.4-5.9 9.8-11.3 20.7-11.3 11.2 0 23.7 5.5 23.7 30.8v34.3c0 .8-.7 1.5-1.5 1.5h-14.5c-.8 0-1.5-.7-1.5-1.5v-34c0-6.1-1.5-16.6-12.3-16.6s-14.6 9.5-14.6 18.3v32.3c0 .8-.7 1.5-1.5 1.5h-14.5c-.9-.1-1.5-.7-1.5-1.5zm74.3 0V54.9c0-.8.7-1.5 1.5-1.5h14.5c.8 0 1.5.7 1.5 1.5v8.5c3.4-5.9 9.8-11.3 20.7-11.3 11.2 0 23.7 5.5 23.7 30.8v34.3c0 .8-.7 1.5-1.5 1.5H765c-.8 0-1.5-.7-1.5-1.5v-34c0-6.1-1.5-16.6-12.3-16.6s-14.6 9.5-14.6 18.3v32.3c0 .8-.7 1.5-1.5 1.5h-14.5c-.8-.1-1.5-.7-1.5-1.5zm152.3-63.8h14.1c.8 0 1.5.7 1.5 1.5v12.9c2.8-12.8 13.8-17.2 21.8-15.3.7.1 1.1.7 1.1 1.4v14.2c0 .9-.8 1.6-1.8 1.4-14.8-2.9-20.8 5.1-20.8 16.3v31.4c0 .8-.7 1.5-1.5 1.5h-14.5c-.8 0-1.5-.7-1.5-1.5V54.9c.1-.8.8-1.5 1.6-1.5zM276 67.6c-4.5-1.5-6.9-2.4-10.5-3.6-3.7-1.3-10-4.9-10-10.7 0-5.8 4-9.5 12.1-9.5 7.4 0 11.5 3.6 14.2 9.4.4.8 1.3 1.1 2.1.7l11.9-6.9c.6-.4.9-1.2.6-1.9-3.6-7.9-12-17.4-28.6-17.4-18.5 0-30.1 11-30.1 25.5 0 14.4 9.5 21.9 22.4 26.3 4.7 1.6 6.6 2.3 10.6 3.6 7.6 2.6 11.1 6 11.1 10.7 0 4.7-3 10.3-14.8 10.3-10.8 0-14.6-5.7-16.8-11.1-.3-.8-1.3-1.2-2.1-.7l-12.5 7.2c-.6.4-.9 1.1-.6 1.8 4.8 11.8 17.9 18.8 32.6 18.8 17.3 0 31.9-8.8 31.9-26.6s-19-24.4-23.5-25.9zm95.5 34c-.4-.7-1.4-1-2.1-.5-5.6 4.1-12.2 4.2-17.2-3.5-4.2-6.5-9.3-14.5-9.3-14.5l22-27.3c.8-1 .1-2.4-1.1-2.4h-17.2c-.5 0-.9.2-1.2.6l-19 26.1V27.6c0-.8-.7-1.5-1.5-1.5h-14.5c-.8 0-1.5.7-1.5 1.5v89.6c0 .8.7 1.5 1.5 1.5H325c.8 0 1.5-.7 1.5-1.5V88.1s9.7 15.3 13.4 21c5 7.8 12 11 19.6 11 7.2 0 11.8-1.9 17.3-7.3.5-.5.6-1.2.3-1.8l-5.6-9.4zM475.6 81c-4.6-1.7-6.2-2.3-9.7-3.6-3.5-1.3-6.6-3.2-6.6-6s2.6-5.9 7.9-5.9c4.6 0 7.4 1.8 9 5 .4.8 1.3 1 2 .6l10.2-5.9c.7-.4.9-1.3.5-2-2.8-4.9-8.3-11.1-21.6-11.1-16.3 0-24.7 9.4-24.7 19.8s8.5 15.3 16.3 18.4c8.8 3.6 9.4 3.8 10.5 4.2 2.7 1.1 6 2.8 6 5.9 0 3.1-3.6 5.9-9.1 5.9-5.1 0-10.9-2.1-13.3-8-.3-.8-1.3-1.2-2.1-.7l-10.3 5.9c-.6.4-.9 1.1-.6 1.8 3 7.8 11.9 14.7 26.3 14.7 15.6 0 26-8.3 26-20s-8-15.8-16.7-19zm58.6-13.4c6.5 0 11.3 2 15.8 5.2.7.5 1.7.3 2.1-.4l6-10.4c.4-.7.2-1.5-.5-1.9-6.2-4.2-13.9-8.1-24.3-8.1-10.3 0-19.8 2.8-26.6 9.7-6.8 6.8-9.9 14.9-9.9 24.5 0 11.6 4.8 19 10 24.2 5.2 5.2 14.6 9.6 26.6 9.6 10.8 0 18.8-4.5 24.3-8.1.6-.4.8-1.3.4-1.9l-5.9-10.3c-.4-.7-1.4-1-2.1-.5-3.9 2.8-9.5 5.2-15.8 5.2-7.1 0-20-4-20-18.4 0-14.4 12.8-18.4 19.9-18.4zm294.2 38c-5.8 0-11.3-1.4-15.3-4.6-4-3.2-5.9-6.5-5.9-10.4H859c.8 0 1.5-.7 1.5-1.5-.3-15.4-5.3-22.6-10.1-27.5-5-5-13.5-9.6-24.7-9.6s-19.8 4.1-25.7 9.9c-5.8 5.8-10.2 13.2-10.2 24.4s4.5 18.6 10 24.1 14.5 9.6 27.4 9.6c12.2 0 22.5-4.3 29.9-12.8.6-.7.4-1.8-.4-2.2l-10.3-6c-.5-.3-1.2-.3-1.7.2-5.1 4.8-11.6 6.4-16.3 6.4zM825.6 66c8.3 0 15.9 5 17.1 14h-34.9c2.3-9.7 9.5-14 17.8-14z"></path></svg>
                    </div>
                    <p data-v-6c702a1b="" style="text-align: center; color: white; font-size: 32px; width: 100%; font-weight: bolder; margin-top: 0vh;">Forget Password</p>
                    
                </a>

                <div class="login-container" style="z-index: 2002; background-color: #001e3c; padding: 30px 0px; border-radius: 8px; max-width: 440px; margin: 30px;">
                    <form data-v-5fd34f82="" action="javascript:void(0)" method="post" class="van-form" id="forgetPassowrdForm">
                        @csrf

                        <!-- PHONE NUMBER -->
                        <div style="margin-bottom: 20px;text-align:left">
                            <label for="mobileNumber" style="color: #fff; font-weight: bold; margin-bottom: 6px; display: block;">Phone Number</label>
                            <div style="display: flex; align-items: center; padding:6px;background: #fff; border-radius: 5px; overflow: hidden;">
                                <div style="padding: 10px 12px; background-color: #f0f0f0; font-weight: bold;color:black;">+880</div>
                                    <input 
                                        type="text" 
                                        name="phone" 
                                        id="phone" 
                                        placeholder="Please Enter Mobile Phone Number" 
                                        class="van-field__control" 
                                        inputmode="numeric" 
                                        pattern="\d*" 
                                        maxlength="11" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    >
                            </div>
                            <div class="error-message" style="color:red" id="error-phone"></div>
                        </div>

                        <div style="margin-bottom: 20px; text-align: left;">
                            <label for="mobileNumber" style="color: #fff; font-weight: bold; margin-bottom: 6px; display: block;">
                                Graphic Verification Code
                            </label>

                            <div style="display: flex; align-items: center; background: #fff; border-radius: 5px; overflow: hidden; padding: 0px;">
                                
                                <!-- Placeholder / input message -->
                                <div style="flex: 1; padding-left: 10px; color: #999;">
                                    
                                    <input type="text" inputmode="decimal" name="captchaCode" id="captchaCode" placeholder="Please Enter The Graphic Verification Code" class="van-field__control">
                                </div>

                                <!-- CAPTCHA container on the right -->
                                <div style="margin-left: auto; display: flex; align-items: center;">
                                    <div class="captcha-container" aria-label="CAPTCHA image" style="cursor: pointer;">
                                        <div class="captcha-text"></div>
                                        <div class="captcha-line"></div>
                                        <div class="captcha-line"></div>
                                        <div class="captcha-line"></div>
                                        <div class="noise-dot dot1"></div>
                                        <div class="noise-dot dot2"></div>
                                        <div class="noise-dot dot3"></div>
                                        <div class="noise-dot dot4"></div>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- PASSWORD -->
                        <div style="margin-bottom: 20px;text-align:left">
                            <label for="password" style="color: #fff; font-weight: bold; margin-bottom: 6px; display: block;">Password</label>
                            <div style="background: #fff; border-radius: 5px; padding: 10px;color:black;">
                                <input type="password" name="password" id="password" placeholder="Please Enter Password" class="van-field__control">
                            </div>
                            <div class="error-message" style="color:red" id="error-password"></div>
                        </div>
                        <div style="margin-bottom: 20px;text-align:left">
                            <label for="password" style="color: #fff; font-weight: bold; margin-bottom: 6px; display: block;">Confirm Password</label>
                            <div style="background: #fff; border-radius: 5px; padding: 10px;color:black;">
                                <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Please Confirm Your Password" class="van-field__control">
                            </div>
                            <div class="error-message" style="color:red" id="error-confirmPassword"></div>
                        </div>
                  
                        <!-- Error Message -->
                        <div id="error-password" style="color: red; margin-bottom: 10px;"></div>
                        <div class="error-message" style="color:red" id="error-captchCode"></div>
                        <!-- Login Button -->
                        <button data-v-5fd34f82=""  id="btnForgetPassword" class="buts van-button van-button--default van-button--normal">
                            <div data-v-5fd34f82="" class="van-button__content" >
                                <span data-v-5fd34f82="" class="van-button__text" style="color:white;">Reset Password</span>
                            </div>
                        </button>
                    </form>

                    <!-- Sign Up Link -->
                    <div style="margin-top: 30px; color: white; text-align: center; font-size: 15px;">
                        Don't have an account?
                        <a href="/login" style="color: #339af0; text-decoration: underline;">
                            Sign In
                        </a>
                    </div>
                </div>
            </div>
        </header>
    </div>

    <div id="alertMessage"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>

        let currentCaptcha = '';

        function randomCaptchaJS(length = 4) {
            const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; 
            let captcha = '';
            for (let i = 0; i < length; i++) {
                captcha += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return captcha;
        }

        function setCaptcha() {
            currentCaptcha = randomCaptchaJS();
            $('.captcha-text').text(currentCaptcha);
        }

  
        $(document).ready(function () {
            setCaptcha();
        });

  
        $('.captcha-container').on('click', function () {
            setCaptcha();
        });


        $(document).ready(function () {
            const loading = `
                <span class="loading">
                    <span style="background-color: #fff;"></span>
                    <span style="background-color: #fff;"></span>
                    <span style="background-color: #fff;"></span>
                </span>`;

                $('#forgetPassowrdForm').submit(function (e) {
                    e.preventDefault();
                    const enteredCaptcha = $('#captchaCode').val().trim().toUpperCase();
                    if (enteredCaptcha !== currentCaptcha) {
                        e.preventDefault();
                        $('#error-captchCode').text('Your captcha does not match!');
                        return;
                    }

                    $('.error-message').text('');
                    $('#btnForgetPassword').html(loading);
                    $('#btnForgetPassword').prop('disabled', true);
                    const formData = $(this).serialize();

                    $.ajax({
                        url: "{{ route('reset.forget-password') }}",
                        method: 'POST',
                        data: formData,
                        success: function (response) {
                            $('#btnForgetPassword').text('Sign Up');

                            $('#alertMessage').html(`
                                <div class="van-overlay" style="z-index: 2020;"></div>
                                <div role="dialog" tabindex="0" class="van-dialog van-dialog--round-button singDialog" style="z-index: 2021;" aria-labelledby="NOTICE">
                                    <div class="van-dialog__header">NOTICE</div>
                                    <div class="van-dialog__content">
                                        <div class="van-dialog__message van-dialog__message--has-title">${response.message}</div>
                                    </div>
                                    <div class="van-goods-action van-dialog__footer">
                                        <button id="confirmOk" class="van-button van-button--danger van-button--large van-goods-action-button van-dialog__confirm" size="large">
                                            <div class="van-button__content">
                                                <span class="van-button__text">OK</span>
                                            </div>
                                        </button>
                                    </div>
                                </div>`);

                            $('#confirmOk').on('click', function () {
                                window.location.href = '/login';
                            });
                        },
                        error: function (xhr) {
                            $('#btnForgetPassword').prop('disabled', false);
                            $('#btnForgetPassword').text('Sign Up');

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

        </script>
    </body>
</html>
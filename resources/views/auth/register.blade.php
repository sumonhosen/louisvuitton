@extends('layouts.frontend-app')
@section('content')
<style>
    .vh[data-v-901b9c1e]{height:100vh}.top-box[data-v-901b9c1e]{-webkit-box-sizing:border-box;box-sizing:border-box;margin-top:.26667rem;padding:0 .53333rem;-webkit-box-pack:justify;-ms-flex-pack:justify;justify-content:space-between;color:#fff;font-size:.32rem;width:100%}.top-box[data-v-901b9c1e],.top-box b[data-v-901b9c1e]{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-align:center;-ms-flex-align:center;align-items:center}.top-box b[data-v-901b9c1e]{-webkit-box-pack:end;-ms-flex-pack:end;justify-content:flex-end}.top-box b img[data-v-901b9c1e]{margin-right:.4rem;width:.8rem;margin:0}.top-box b span[data-v-901b9c1e]{color:#fff}.Loginpwdbox[data-v-901b9c1e]{height:100%;width:100%;position:absolute;top:0;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-align:center;-ms-flex-align:center;align-items:center;-webkit-box-orient:vertical;-webkit-box-direction:normal;-ms-flex-direction:column;flex-direction:column;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center;background-color:transparent;max-width:12rem;margin:0 auto}.Loginpwdbox .Loginpwdmain[data-v-901b9c1e]{width:100%;background:#fff;z-index:200;height:100vh;overflow:auto;text-align:left}.Loginpwdbox .Loginpwdmain[data-v-901b9c1e] .van-cell{font-weight:700!important}.Loginpwdbox .Loginpwdmain .line-title[data-v-901b9c1e]{font-size:.45333rem;font-weight:700;color:#fff;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-align:center;-ms-flex-align:center;align-items:center}.Loginpwdbox .Loginpwdmain .line-title p[data-v-901b9c1e]{-webkit-box-flex:1;-ms-flex:1;flex:1;text-align:start;margin-top:.26667rem}.Loginpwdbox .Loginpwdmain .ptit[data-v-901b9c1e]{font-weight:500;font-size:.74667rem;color:#333;padding:.4rem}.Loginpwdbox .Loginpwdmain .inputbox[data-v-901b9c1e]{padding:.4rem;width:90%;margin:0 auto}.Loginpwdbox .Loginpwdmain .inputbox input[data-v-901b9c1e]{background:rgba(148,109,255,0);border:none;color:#333}.Loginpwdbox .Loginpwdmain .inputbox input[data-v-901b9c1e]::-webkit-input-placeholder{color:#7667ce}.Loginpwdbox .Loginpwdmain .inputbox input[data-v-901b9c1e]::-moz-placeholder{color:#7667ce}.Loginpwdbox .Loginpwdmain .inputbox input[data-v-901b9c1e]::-ms-input-placeholder{color:#7667ce}.Loginpwdbox .Loginpwdmain .inputbox input[data-v-901b9c1e]::placeholder{color:#7667ce}.Loginpwdbox .Loginpwdmain .lxkf_div[data-v-901b9c1e]{height:2.13333rem;text-align:right}.Loginpwdbox .Loginpwdmain .lxkf_img[data-v-901b9c1e]{width:1.6rem;height:1.6rem;margin-right:.53333rem;margin-top:.53333rem}.Loginpwdbox .Loginpwdmain .loginpwdbut[data-v-901b9c1e]{width:100%;line-height:1.33333rem;height:1.33333rem;border-radius:.26667rem;border:none;color:#fff;margin-top:.53333rem;background-color:#3da500}.Loginpwdbox .icon-box[data-v-901b9c1e]{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-align:center;-ms-flex-align:center;align-items:center;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center;margin-top:.53333rem;z-index:100}.Loginpwdbox .icon-box img[data-v-901b9c1e]{width:.8rem}.tac[data-v-901b9c1e]{text-align:right;padding-right:.66667rem}.f14[data-v-901b9c1e]{display:inline-block;color:#3da500;width:3.2rem;height:.98667rem;line-height:.98667rem;text-align:center;border-radius:.13333rem}.van-cell[data-v-901b9c1e]:not(:last-child):after{left:0;border-width:0}.tac.f12.fff[data-v-901b9c1e]{font-size:.32rem;padding-bottom:.53333rem}.register_box[data-v-901b9c1e]{border-radius:.13333rem;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-align:center;-ms-flex-align:center;align-items:center;border:.02667rem solid #aaa;background:#f9f9f9}.jc-sb[data-v-901b9c1e],.register_box[data-v-901b9c1e]{position:relative}.jc-sb img[data-v-901b9c1e]{height:.48rem;position:absolute;right:.26667rem}.country[data-v-901b9c1e]{display:-webkit-box;display:-ms-flexbox;display:flex}.country[data-v-901b9c1e] .country-intl-input{width:1.33333rem}.country[data-v-901b9c1e] .vue-country-intl{font-size:.13333rem}.countryintl[data-v-901b9c1e]{color:#000;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-align:center;-ms-flex-align:center;align-items:center;margin-left:.4rem;font-weight:700}[data-v-901b9c1e] .van-dropdown-menu__title{color:#fe5967;line-height:1.06667rem}[data-v-901b9c1e] [data-v-37dfd6fc] .van-dropdown-menu{width:2.66667rem;background:transparent!important}.changelang1[data-v-901b9c1e]{position:absolute;top:.61333rem;right:.85333rem}.changelang1[data-v-901b9c1e] .van-hairline--top-bottom:after{border-width:0}[data-v-901b9c1e] .van-dropdown-menu__title:after{border-color:transparent transparent #fe5967 #fe5967}[data-v-901b9c1e] .van-dropdown-menu__bar{background:transparent!important;-webkit-box-shadow:none;box-shadow:none}.download-box[data-v-901b9c1e]{background:#fe5967;float:left;color:#fff;border-radius:.26667rem;width:2.13333rem;font-size:.34667rem;height:.64rem;-webkit-box-align:center;-ms-flex-align:center;align-items:center}.box2 .box2-1[data-v-901b9c1e],.download-box[data-v-901b9c1e]{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center}.box2 .box2-1[data-v-901b9c1e]{font-size:.32rem;font-weight:700}.box2 .box2-1 span[data-v-901b9c1e]{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center;-webkit-box-align:center;-ms-flex-align:center;align-items:center;width:2.53333rem;height:.8rem;border-radius:.26667rem .26667rem 0 0;margin:0 .42667rem}.box2 .box2-1 .span1[data-v-901b9c1e]{color:#fe5967;background:#fff}.box2 .box2-1 .span2[data-v-901b9c1e]{color:#666;background:#999}.box2 .box2-3[data-v-901b9c1e]{margin:.53333rem 0 .4rem;width:100%;-ms-flex-pack:distribute;justify-content:space-around}.box2 .box2-3[data-v-901b9c1e],.box2 .box2-4[data-v-901b9c1e]{display:-webkit-box;display:-ms-flexbox;display:flex}.box2 .box2-4[data-v-901b9c1e]{-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center;height:1.6rem}.box3[data-v-901b9c1e]{margin-top:.26667rem;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:justify;-ms-flex-pack:justify;justify-content:space-between}.aicvan-hairline--bottom[data-v-901b9c1e]{border-bottom:.02667rem solid #fff}.code-box[data-v-901b9c1e]{border-radius:.13333rem;margin-left:.26667rem;border-width:0;font-size:.37333rem;display:block;text-align:center;width:2.66667rem}.img-box[data-v-901b9c1e]{position:relative}.placeholder-text[data-v-901b9c1e]{position:absolute;color:#c2bfbf;font-size:.34667rem;font-weight:700;width:60%;pointer-events:none;line-height:1.4;left:0;text-align:left;margin-left:.4rem}.eye-icon[data-v-901b9c1e]{height:.26667rem;margin-right:.26667rem}.van-popup.van-popup--center[data-v-901b9c1e]{border-radius:.26667rem;width:8rem;padding:0 .26667rem;background-color:#fff;border:.05333rem solid #fd8300}.van-popup.van-popup--center .top[data-v-901b9c1e]{height:1.33333rem;width:100%;display:-webkit-box;display:-ms-flexbox;display:flex;border-bottom:.02667rem solid #d5d7d3;position:relative;font-size:.37333rem;font-weight:600}.van-popup.van-popup--center .top .top-text[data-v-901b9c1e]{width:100%;text-align:center;line-height:1.33333rem;color:#fc8100}.van-popup.van-popup--center .top .icon[data-v-901b9c1e]{position:absolute;right:.26667rem;top:.4rem}.van-popup.van-popup--center .h5-bj[data-v-901b9c1e]{background-size:100%;height:auto}.van-popup.van-popup--center .h5-bj .h5-popup[data-v-901b9c1e]{border-radius:.26667rem;width:6.72rem;height:auto;margin:0 auto;padding:.53333rem;position:relative;text-align:center}.van-popup.van-popup--center .h5-bj .h5-popup .ld[data-v-901b9c1e]{height:3.14667rem;width:3.14667rem;background:url(img/ld.9e239c47.png) no-repeat top;background-size:100%;position:absolute;left:50%;top:-.8rem;margin-left:-1.57333rem}.van-popup.van-popup--center .h5-bj .h5-popup p[data-v-901b9c1e]:nth-child(2){color:#333;font-size:.4rem;margin-top:-.48rem}.van-popup.van-popup--center .h5-bj .h5-popup p[data-v-901b9c1e]:last-child{color:#666;font-size:.34667rem;line-height:.64rem;word-wrap:break-word}.van-popup.van-popup--center .van-button--round[data-v-901b9c1e]{display:block;width:2.66667rem;height:.8rem;margin:.69333rem auto .53333rem;color:#fff;background:#ff5d63}[data-v-901b9c1e] .van-checkbox__icon{margin-top:-.48rem}[data-v-901b9c1e] .van-cell__value--alone{font-size:.34667rem}[data-v-901b9c1e] .van-checkbox__label{color:#b6b8b7}[data-v-901b9c1e] .van-field__label{color:#fc4353}.buts[data-v-901b9c1e]{color:#fff;background:#3da500;border-radius:.26667rem;padding:0 .53333rem;height:1.33333rem;width:100%}
    .font1[data-v-901b9c1e]{font-weight:700;padding:.36667rem 0 .3333rem 0}.button_1[data-v-901b9c1e]{width:100%;background:#000;border-radius:.13333rem;color:#fff;margin-top:.48rem;font-size:.50667rem;border:none}
    .captcha-container {
        width: 73px;
        height: 45px;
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
    
    body{
        background:rgba(0,0,0,.8) !important;
    }
    .van-dialog{position:fixed;top:45%;left:50%;width:8.53333rem;overflow:hidden;font-size:.42667rem;background-color:#fff;border-radius:.42667rem;-webkit-transform:translate3d(-50%,-50%,0);transform:translate3d(-50%,-50%,0);-webkit-backface-visibility:hidden;backface-visibility:hidden;-webkit-transition:.3s;transition:.3s;-webkit-transition-property:opacity,-webkit-transform;transition-property:opacity,-webkit-transform;transition-property:transform,opacity;transition-property:transform,opacity,-webkit-transform}@media (max-width:321px){.van-dialog{width:90%}}.van-dialog__header{padding-top:.64rem;font-weight:500;line-height:.64rem;text-align:center}.van-dialog__header--isolated{padding:.64rem 0}.van-dialog__content--isolated{display:-webkit-box;display:-webkit-flex;display:flex;-webkit-box-align:center;-webkit-align-items:center;align-items:center;min-height:2.77333rem}.van-dialog__message{-webkit-box-flex:1;-webkit-flex:1;flex:1;max-height:60vh;padding:.69333rem .64rem;overflow-y:auto;font-size:.37333rem;line-height:.53333rem;white-space:pre-wrap;text-align:center;word-wrap:break-word;-webkit-overflow-scrolling:touch}.van-dialog__message--has-title{padding-top:.32rem;color:#7d7e80}.van-dialog__message--left{text-align:left}.van-dialog__message--right{text-align:right}.van-dialog__footer{display:-webkit-box;display:-webkit-flex;display:flex;overflow:hidden;-webkit-user-select:none;user-select:none}.van-dialog__cancel,.van-dialog__confirm{-webkit-box-flex:1;-webkit-flex:1;flex:1;height:1.28rem;margin:0;border:0}.van-dialog__confirm,.van-dialog__confirm:active{color:#f1c03d}.van-dialog--round-button .van-dialog__footer{position:relative;height:auto;padding:.21333rem .64rem .42667rem}.van-dialog--round-button .van-dialog__message{padding-bottom:.42667rem;color:#323233}.van-dialog--round-button .van-dialog__cancel,.van-dialog--round-button .van-dialog__confirm{height:.96rem}.van-dialog--round-button .van-dialog__confirm{color:#fff}.van-dialog-bounce-enter{-webkit-transform:translate3d(-50%,-50%,0) scale(.7);transform:translate3d(-50%,-50%,0) scale(.7);opacity:0}.van-dialog-bounce-leave-active{-webkit-transform:translate3d(-50%,-50%,0) scale(.9);transform:translate3d(-50%,-50%,0) scale(.9);opacity:0}
    
</style>
<header data-v-4b5885ea="" class="login">
    <div data-v-901b9c1e="" class="Loginpwdmain" style="width: 100%;
                     
                                    z-index: 200;
                                    height: 100vh;
                                    overflow: auto;
                                    text-align: left;">
        
        <div data-v-901b9c1e="" style="padding: 25px 20px;">
            <a href="/register">
                <p data-v-901b9c1e="" class="title_text" style="padding: 0px;">Home
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
                        <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
                    </svg>
                    Create Account
                </p>
            </a>
            
            <p data-v-901b9c1e="" style="font-size: 28px; font-weight: bold; margin-top: 25px;">Create Account</p>
            <div data-v-901b9c1e="" class="box2" >
                <div data-v-901b9c1e="" class="box2-2" style="margin-bottom:20px;">
                    <form data-v-901b9c1e="" class="van-form" id="registerForm">
                        @csrf
                        <p data-v-901b9c1e="" class="font1">Mobile number</p>
                        <div data-v-901b9c1e="" class="register_box inputBox country">
                            <div data-v-901b9c1e="" class="countryintl"> +880 </div>
                            <div data-v-901b9c1e="" class="van-cell van-field">
                                <div class="van-cell__value van-cell__value--alone van-field__value">
                                    <div class="van-field__body">
                                        <input type="tel" name="phone" id="phone" placeholder="Please Enter Mobile Phone Number" class="van-field__control">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="error-message" style="color:red" id="error-phone"></div>
                        <p data-v-901b9c1e="" class="font1" style="">Graphic Verification Code</p>

                        <div data-v-901b9c1e="" class="img-box jc-sb register_box">
                            <div data-v-901b9c1e="" class="van-cell van-field">
                                <div class="van-cell__value van-cell__value--alone van-field__value">
                                    <div class="van-field__body">
                        
                                        <input type="text" 
                                               placeholder="Please Enter the graphic verification code"
                                               name="captchaCode"
                                               id="captchaCode"
                                               class="van-field__control">
                        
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
                            </div>
                        </div>

                                    
                        <p data-v-901b9c1e="" class="font1">Please Enter Password</p>
                        <div data-v-901b9c1e="" class="register_box">
                            <div data-v-901b9c1e="" class="van-cell van-field">
                                <div class="van-cell__value van-cell__value--alone van-field__value">
                                    <div class="van-field__body">
                                        <input type="password" name="password" id="password" placeholder="Please Enter Password" class="van-field__control">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p data-v-901b9c1e="" class="font1">Please Confirm Your Password</p>
                        <div data-v-901b9c1e="" class="register_box">
                            <div data-v-901b9c1e="" class="van-cell van-field van-field--error">
                                <div class="van-cell__value van-cell__value--alone van-field__value">
                                    <div class="van-field__body">
                                        <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Please Confirm Your Password" class="van-field__control">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p data-v-901b9c1e="" class="font1">Invitation Code</p>
                        <div data-v-901b9c1e="" class="flex register_box">
                            <div data-v-901b9c1e="" class="van-cell van-field">
                                <div class="van-cell__value van-cell__value--alone van-field__value">
                                    <div class="van-field__body">
                                        <input type="text" name="invitationCode" id="invitationCode" placeholder="Invitation Code" class="van-field__control">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Error Message -->
                    <div id="error-password" style="color: red; margin-bottom: 10px;"></div>
                    <div class="error-message" style="color:red" id="error-captchCode"></div>
                    <div class="error-message" style="color:red;margin-top:4px;" id="error-invitationCode"></div>
                    
                    <button data-v-901b9c1e="" type="submit" id="btnRegister" class="button_1 van-button van-button--default van-button--normal">
                        <div data-v-901b9c1e="" class="van-button__content">
                            <span data-v-901b9c1e="" class="van-button__text">Create Account</span>
                        </div>
                    </button>
                </form>
                <br>
                <p data-v-901b9c1e="" style="text-align: center; padding: 10px 0px 0px;margin-bottom:70px;">Have an account? 
                    <a href="/"><b data-v-901b9c1e="">Log in</b></a>
                </p>
            </div>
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
    </div>
</header>

<div id="alertMessage"></div>

@endsection

@section('script')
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
            const loading = `<div class="loading"></div> `;

            $('#registerForm').submit(function (e) {
                e.preventDefault();
                const enteredCaptcha = $('#captchaCode').val().trim().toUpperCase();
                let phone = $('#phone').val().trim();
                
                if (phone.startsWith('0')) {
                    e.preventDefault();
                    $('#error-phone').text('Please remove the leading phone 0.');
                    return false;
                }
                
                if (enteredCaptcha !== currentCaptcha) {
                    e.preventDefault();
                    $('#error-captchCode').text('Your captcha does not match!');
                    return;
                }
                
                $('.error-message').text('');

                $('#btnRegister')
                .html(loading)
                .prop('disabled', true)
                .css('background', '##000');
               
                const formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('register-member') }}",
                    method: 'POST',
                    data: formData,
                    success: function (response) {
                    
                        if(response.status=='success'){
                            $('#alertMessage').html(`
                                <div class="van-overlay" style="z-index: 2001;"></div>
                                <div role="dialog" tabindex="0" class="van-dialog van-dialog--round-button singDialog" style="z-index: 2006;" aria-labelledby="NOTICE">
                                    <div class="van-dialog__header">NOTICE</div>
                                    <div class="van-dialog__content">
                                        <div class="van-dialog__message van-dialog__message--has-title">Your account Registration Success</div>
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
                                window.location.href = '/';
                            });
                        }else if(response.status=='error'){
                            $('#error-invitationCode').text(response.message);
                        }
                        $('#btnRegister').prop('disabled', false);
                        $('#btnRegister')
                        .text('Create Account')
                        .prop('disabled', false)
                        .css('background', '#000');
                    },
                    error: function (xhr) {
                        $('#btnRegister')
                            .text('Create Account')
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

    </script>
@endsection
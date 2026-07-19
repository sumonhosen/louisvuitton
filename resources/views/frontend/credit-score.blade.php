
@extends('layouts.frontend-app')
@section('content')

<style>

    .van-nav-bar{position:relative;z-index:1;line-height:.58667rem;text-align:center;background-color:#fff;-webkit-user-select:none;user-select:none}.van-nav-bar--fixed{position:fixed;top:0;left:0;width:100%}.van-nav-bar--safe-area-inset-top{padding-top:constant(safe-area-inset-top);padding-top:env(safe-area-inset-top)}.van-nav-bar .van-icon{color:#c03131}.van-nav-bar__content{position:relative;display:-webkit-box;display:-webkit-flex;display:flex;-webkit-box-align:center;-webkit-align-items:center;align-items:center;height:1.22667rem}.van-nav-bar__arrow{margin-right:.10667rem;font-size:.42667rem}.van-nav-bar__title{max-width:60%;margin:0 auto;color:#000;font-weight:500;font-size:.42667rem}.van-nav-bar__left,.van-nav-bar__right{position:absolute;top:0;bottom:0;display:-webkit-box;display:-webkit-flex;display:flex;-webkit-box-align:center;-webkit-align-items:center;align-items:center;padding:0 .42667rem;font-size:.37333rem;cursor:pointer}.van-nav-bar__left:active,.van-nav-bar__right:active{opacity:.7}.van-nav-bar__left{left:0}.van-nav-bar__right{right:0}.van-nav-bar__text{color:#c03131}
    .credit-score[data-v-5b371482]{width:100%;height:100vh;overflow-y:auto;background:#fff;padding-bottom:.53333rem}

</style>

    <div data-v-5b371482="" class="credit-score main-bg">
        <div data-v-5b371482="" class="van-nav-bar van-hairline--bottom">

            <div class="van-nav-bar__content">
                <a href="/index" class="van-nav-bar__left">
                    <svg class="van-nav-bar__arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" width="24" height="24" role="img" aria-hidden="true">
                        <path d="M10 3 6 8l4 5" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="van-nav-bar__text">Credit Score</span>
                </a>
                <div class="van-nav-bar__title van-ellipsis"></div>
            </div>

        </div>
        @php
            $creditScore = max(0, min(100, (int) (auth()->user()->creditScore ?? 0)));
            $needleRotation = 282 - ($creditScore / 100) * (282 - 76);
        @endphp
        <div data-v-5b371482="" style="padding: 20px; font-weight: 1000;">
            <p data-v-5b371482="" style="margin-top: 20px;">Current Credit Score:{{ $creditScore }}/100</p>
        </div>
        <div data-v-5b371482="" style="display: flex; justify-content: center; position: relative; margin-top: 35px;">
            <img data-v-5b371482="" src="/img/xyf-bg1.806397a3.png" alt="" style="width: 80%;">
            <img data-v-5b371482="" src="/img/xyf-bg2.4de01575.png" alt="" style="position: absolute; width: 80%; transform: rotate({{ $needleRotation }}deg);">
        </div>
        <div data-v-5b371482="" style="padding: 0px 20px 20px; margin-top: -31%; text-align: left; overflow-wrap: break-word;margin-bottom:25px;">
            <p data-v-5b371482="" style="font-size: 18px; text-align: center;">
                <span data-v-5b371482="" style="margin-right: 5px; font-weight: bold; font-size: 25px;">{{ $creditScore }}</span> points
            </p>
            <p data-v-5b371482="" style="margin: 30px 0 10px; font-size: 20px; font-weight: 600;">Credit score rules</p>
            <p data-v-5b371482="" style="font-size: 13px; line-height: 1.55;">
                Your credit score may decrease if you do not continue your tasks regularly. To successfully make a withdrawal, a minimum credit score of 97 is required. If your score falls below this level, your withdrawal request will not be successful.
            </p>
        </div>
        <footer class="footer">
            <div class="footer-logo"><img src="/img/ctlogo.png" height="65px"></div>
            <div class="footer-links">
                <a href="#">Terms & Conditions</a>
                <a href="#">Privacy</a>
            </div>
        </footer>
    </div>

@endsection
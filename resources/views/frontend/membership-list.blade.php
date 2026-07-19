@extends('layouts.frontend-app')

@section('content')
<div class="main" style="  background: url('img/vip-bg.ac9da3c7.png') no-repeat;
        overflow: auto;
        background-size: 100% 100%;">
    <div class="van-nav-bar van-hairline--bottom">
        <div class="van-nav-bar__content">
        <a href="/topup" class="van-nav-bar__left">
            <i class="van-icon van-icon-arrow-left van-nav-bar__arrow"></i>
            <span class="van-nav-bar__text">LEVEL</span>
        </a>
        <div class="van-nav-bar__title van-ellipsis"></div>
        </div>
    </div>

  <style>
  
    .current {
        margin: .4rem 0;
        text-align: center;
        font-family: sans-serif;
    }
    .box2 .current {
        margin: .4rem 0;
        text-align: center;
        font-family: sans-serif;
    }
    .box2 {
        padding: .26667rem 4% 2.66667rem 4%;
        overflow: auto;
        position: relative;
        z-index: 10;
    }
    .p1 {
        font-size: .64rem;
    }
    .p2 {
        margin-top: .05333rem;
        font-size: .85333rem;
        font-weight: 600;
    }
  </style>

  <div class="box2">
    <div class="current" style="padding-bottom: 1vh;">
      <p class="p1">Current</p>
      <p class="p2">VIP 1</p>
    </div>

    <div>
      <img src="https://storage.ali123.co/bsw/1741453092378854066" alt="" style="width: 100%; margin-bottom: 1vh;">
    </div>
    <div>
      <img src="https://storage.ali123.co/bsw/1741453114186541588" alt="" style="width: 100%; margin-bottom: 1vh;">
    </div>
    <div>
      <img src="https://storage.ali123.co/bsw/1741453129171290721" alt="" style="width: 100%; margin-bottom: 1vh;">
    </div>
    <div>
      <img src="https://storage.ali123.co/bsw/1741453145008698277" alt="" style="width: 100%; margin-bottom: 1vh;">
    </div>
    <div>
      <img src="https://storage.ali123.co/bsw/1741453160845376577" alt="" style="width: 100%; margin-bottom: 1vh;">
    </div>
  </div>
</div>
@endsection

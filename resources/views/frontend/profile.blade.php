
@extends('layouts.frontend-app')
@section('content')
    <style>
    
        .personaldatabox{
            background: #f2f2f2;
            height: 21.33333rem;
            padding: 0 .26667rem;
        }
        .personaldatabox .personaldatatop {
            text-align: center;
            width: 94.5%;
            line-height: 1.2rem;
            color: #fff;
            position: fixed;
            top: 0;
            z-index: 99;
            border-bottom: .02667rem solid #b9babc;
            max-width: 11.2rem;
        }
        .pt-45 {
            padding-top: 1.2rem;
        }
        
        .f14.chui, .flex.aic.chui {
            font-size: .4rem;
        }
   
        .f14.chui {
            color: #fff;
        }
 


        
        .personaldatabox .personaldatamain .personaldatamsg{
            background: #1a1a1a;
            padding: 0 .26667rem;
        }
        
        .commonbox {
            margin: .26667rem;
        
            border-radius: .13333rem;
        }
        .personaldatabox .personaldatamain .personaldatamsg .touxiangbox {
    height: 1.46667rem;
}
    </style>
    <div class="personaldatabox" style="background: url('null') 0% 0% / 100% 100% no-repeat rgb(14, 14, 14);">
      <a href="/topup" class="personaldatatop fcc jc-sb aic">
        <div>
          <i class="van-icon van-icon-arrow-left"></i>
        </div>
        My Account
        <div>&emsp;</div>
      </a>
    
      <div class="personaldatamain pt-45">
        <div class="commonbox personaldatamsg">
    
          <!-- Profile -->
          <div class="flex jc-sb aic touxiangbox van-hairline--bottom">
            <div class="f14 chui">Profile</div>
            <div class="van-uploader">
              <div class="van-uploader__wrapper">
                <div class="van-uploader__input-wrapper">
                  <div class="flex aic chui">
                    <img alt="">
                    <i class="van-icon van-icon-arrow"></i>
                  </div>
                  <input type="file" accept="image/*" class="van-uploader__input">
                </div>
              </div>
            </div>
          </div>
    
          <!-- UID -->
          <div class="flex jc-sb aic touxiangbox">
            <div class="f14 chui">UID</div>
            <div class="flex aic chui">{{auth()->user()->uaccid}}</div>
          </div>
    
          <!-- Nickname -->
          <div class="flex jc-sb aic touxiangbox van-hairline--bottom">
            <div class="f14 chui">{{auth()->user()->name}}</div>
            <div class="flex aic chui">
              <div class="chuiName">05</div>
              <i class="van-icon van-icon-arrow"></i>
            </div>
          </div>
    
          <!-- Phone Number -->
          <div class="flex jc-sb aic touxiangbox">
            <div class="f14 chui">Phone Number</div>
            <div class="flex aic chui">
              <div class="chuiName">{{auth()->user()->mobileNumber}}</div>
            </div>
          </div>
    
        </div>
      </div>
    </div>
    @endsection

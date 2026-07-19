@extends('layouts.frontend-app')

@section('content')
<style>

    .Loginpwdbox {
        background: #f7f8fd;
        height: 100vh;
    }
    .Loginpwdbox .Loginpwdmain {
        padding-top: .26667rem;
        margin: .26667rem;
    }
    .Loginpwdbox .hasBor {
        border-radius: .13333rem;
        background: #fff;
        overflow: hidden;
    }

    .dgjz{
        position: relative;
        margin-top: .53333rem;
    }

    .dgjz {
        width: 100%;
        text-align: center;
        padding: .53333rem 0;
        margin: 0 auto;
        position: absolute;
        bottom: 0;
        left: 0;
    }

    .buts{
        font-size: .42667rem;
        width: 100%;
        line-height: 1rem;
        border: none;
        color: #fff;
        background-color: #f1c03d;
        border-radius: .13333rem;
    }

</style>
<div class="Loginpwdbox" style="background-repeat: no-repeat; background-size: 100% 100%;">
    <div class="van-nav-bar van-hairline--bottom">
        <div class="van-nav-bar__content">
            <a href="/topup" class="van-nav-bar__left">
                <i class="van-icon van-icon-arrow-left van-nav-bar__arrow"></i>
                <span class="van-nav-bar__text">Set Withdrawal Password</span>
            </a>
            <div class="van-nav-bar__title van-ellipsis"></div>
        </div>
    </div>

    <div class="Loginpwdmain">
        <div class="vanFormWap">
            <form class="van-form" method="post" action="javascript:void(0)" id="witdraPasswordForm">
                @csrf
                <div class="hasBor change">
                    <div class="hei50 van-cell van-field">
                        <div class="van-cell__title van-field__label">
                            <span>Phone Number</span>
                        </div>
                        <div class="van-cell__value van-field__value">
                            <div class="van-field__body">
                                <input type="text" placeholder="Please Enter Mobile Phone Number" readonly="" value="{{auth()->user()->mobileNumber}}" class="van-field__control">
                            </div>
                        </div>
                    </div>

                    <div class="hei50 van-cell van-field">
                        <div class="van-cell__title van-field__label">
                            <span>Password</span>
                        </div>
                        <div class="van-cell__value van-field__value">
                            <div class="van-field__body">
                                <input type="password" name="password" placeholder="Set Password" class="van-field__control" required="">
                            </div>
                        </div>
                    </div>

                    <div class="hei50 van-cell van-cell--borderless van-field">
                        <div class="van-cell__title van-field__label">
                            <span>Confirm Password</span>
                        </div>
                        <div class="van-cell__value van-field__value">
                            <div class="van-field__body">
                                <input type="password" name="confirm_password" placeholder="Confirm Password" class="van-field__control" required="">
                            </div>
                        </div>
                    </div>
                </div>
                <div id="withdrawMessage" style="margin-top:28px"></div>
                <div class="dgjz">
                    <button type="submit" id="btnWithdrawPassword" class="buts van-button van-button--default van-button--normal">
                        <div class="van-button__content">
                            <span class="van-button__text">Confirm The Changes</span>
                        </div>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
    
    <script>
        const loading = `
            <span class="loading">
                <span style="background-color: #fff;"></span>
                <span style="background-color: #fff;"></span>
                <span style="background-color: #fff;"></span>
            </span>`;
    
        $('#witdraPasswordForm').submit(function (e) {
            e.preventDefault();
    
            $('#btnWithdrawPassword .van-button__text').html(loading);
            $('#btnWithdrawPassword').prop('disabled', true);
    
            const formData = $(this).serialize();
    
            $.ajax({
                url: "{{ route('user.withdraw.password-add') }}",
                method: 'POST',
                data: formData,
                success: function (response) {
                    $('#btnWithdrawPassword').prop('disabled', false);
                    $('#btnWithdrawPassword .van-button__text').text('Submit');
    
                    if (response.status === 'success') {
                        $('#withdrawMessage').html(`<p style="color:green;font-weight:bold;">${response.message}</p>`);
                        location.reload();
                    } else {
                        $('#withdrawMessage').html(`<p style="color:red;font-weight:bold;">${response.message}</p>`);
                    }
                },
                error: function () {
                    $('#btnWithdrawPassword').prop('disabled', false);
                    $('#btnWithdrawPassword .van-button__text').text('Submit');
                    $('#withdrawMessage').html(`<p style="color:red">Something went wrong. Please try again.</p>`);
                }
            });
        });
    </script>
@endsection


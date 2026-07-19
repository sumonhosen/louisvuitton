@extends('layouts.frontend-app')

@section('content')
<style>

.buts{
        font-size: .42667rem;
        width: 100%;
        line-height: 1rem;
        border: none;
        color: #fff;
        background-color: #f1c03d;
        border-radius: .13333rem;
    }
    .van-cell__title{
        font-weight: bold;
        color:black !important;
        font-size:19px;
    }

</style>
<div class="Loginpwdbox">
    <div class="van-nav-bar van-hairline--bottom">
        <div class="van-nav-bar__content">
            <a href="/topup" class="van-nav-bar__left">
    
                <i class="van-icon van-icon-arrow-left van-nav-bar__arrow"></i>
                <span class="van-nav-bar__text">Invitation Code</span>
            </a>
            <div class="van-nav-bar__title van-ellipsis"></div>
        </div>
    </div>

    <div class="Loginpwdmain pt-45">
        <div class="vanFormWap">
            
         <!-- Invitation Code Section -->
            <div class="hasBor" style="padding: 10px; border: 1px solid #ddd; border-radius: 8px; margin-top: 20px;">
                <div class="hei50 van-cell van-field" style="display: flex; align-items: center; justify-content: space-between;">
                    <div class="van-cell__title van-field__label">
                        <span><strong>Invitation Code</strong></span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <b id="invitationCode">FF011</b>
                        <svg id="copyCode" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#555" viewBox="0 0 24 24" style="cursor: pointer;">
                            <path d="M19 21H9a2 2 0 0 1-2-2V7h2v12h10v2z"/>
                            <path d="M17 3H5a2 2 0 0 0-2 2v14h2V5h12V3z"/>
                        </svg>
                    </div>
                </div>
            </div>
            
            <!-- Success Message -->
            <div id="copySuccess" style="display: none; margin-top: 10px; color: green;">Copied to clipboard!</div>

        </div>
    </div>
</div>
@endsection

@section('script')
    <!-- jQuery (ensure jQuery is included before this script) -->
    <script>
        $(document).ready(function() {
            $('#copyCode').click(function() {
                var code = $('#invitationCode').text().trim();
                var tempInput = $('<input>');
                $('body').append(tempInput);
                tempInput.val(code).select();
                document.execCommand('copy');
                tempInput.remove();
    
                $('#copySuccess').fadeIn(200).delay(1000).fadeOut(200);
            });
        });
    </script>

@endsection

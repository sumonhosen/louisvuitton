@extends('layouts.frontend-app')
@section('content')
<style>
    .buts[data-v-490ef706]{
        height:6.5vh !important;
    }
    .explain{
        text-align:left !important;
    }
     #type {
      width: 100%;
      max-width: 500px;
      padding: 10px 14px;
      border: 1px solid #ccc;
      border-radius: 8px;
      background-color: #fff;
      font-size: 16px;
      appearance: none; /* Removes default arrow */
      -webkit-appearance: none;
      -moz-appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg fill='gray' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 12px center;
      background-size: 16px 16px;
    }

    #type:hover,
    #type:focus {
      border-color: #007bff;
      outline: none;
      box-shadow: 0 0 0 2px rgba(0,123,255,0.25);
    }
    .van-cell{
        padding:.46667rem .12667rem;
    }
    .address{
        margin-top: 0.1rem !important;
    }
     
</style>
    <div data-v-490ef706="" data-v-38448419="" class="rechargebox" >
        <div data-v-490ef706="" class="van-nav-bar van-hairline--bottom" >
            <a href="/topup" class="van-nav-bar__content" >
                <div class="van-nav-bar__left" >
                    <i class="van-icon van-icon-arrow-left van-nav-bar__arrow"><!----></i>
                    <span class="van-nav-bar__text">Recharge</span>
                </div>
                <div class="van-nav-bar__title van-ellipsis" ></div>
            </a>
        </div>
        <div data-v-490ef706="" class="rbox1" >
            <p data-v-490ef706="" style="font-size: 16px; white-space: nowrap;margin-left: -10px;">Account Available Balance</p>
            <p data-v-490ef706="" style="font-size: 22px; font-weight: bolder; margin-top: 10px;">৳{{auth()->user()->balance}} </p>
        </div>
        <div data-v-490ef706="" class="rechargemain" >
            <div data-v-490ef706="" class="rechargeway" >
                <div data-v-490ef706="" role="radiogroup" class="moneyType van-radio-group" >
                    <div data-v-490ef706="" class="van-cell-group van-hairline--top-bottom" >
                        <div data-v-490ef706="" role="button" tabindex="0" class="van-cell van-cell--clickable" >
                            <div data-v-490ef706="" class="van-cell__title" >
                                <img data-v-490ef706="" src="img/bank.402e20d1.png" class="itemimg"><!---->
                                <span data-v-490ef706="" class="van-tag van-tag--default">Bank</span><!---->
                                <div data-v-490ef706="" role="radio" tabindex="0" aria-checked="true" class="van-radio" slot="right-icon" >
                                    <div class="van-radio__icon van-radio__icon--round van-radio__icon--checked" >
                                        <i class="van-icon van-icon-success" style="border-color: rgb(0, 0, 0); background-color: rgb(0, 0, 0);"><!----></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <form id="rechargeForm" action="javascript:void(0)" method="post" action="/customer-service">
                @csrf
                <div data-v-490ef706="" class="ci_box" >
                    <p data-v-490ef706="">UID:</p>
                    <div data-v-490ef706="" class="van-cell van-field" >
                        <div class="van-cell__value van-cell__value--alone van-field__value" >
                            <div class="van-field__body" >
                                <input type="text" readonly="readonly" class="van-field__control" name="" value="{{auth()->user()->uaccid}}">
                            </div>
                        </div>
                    </div>
                </div>
                <div data-v-490ef706="" class="ci_box" >
                    <p data-v-490ef706="">Amount</p>
                    <div data-v-490ef706="" class="van-cell van-field" >
                        <div class="van-cell__title van-field__label" >
                            <span>৳</span>
                        </div>
                        <div class="van-cell__value van-field__value" >
                            <div class="van-field__body" >
                                <input type="number" class="van-field__control" id="amount" name="amount">
                            </div>
                        </div>
                    </div>
                </div>
                    
                <div data-v-490ef706="" class="ci_box" style="display:none">
                    <p data-v-490ef706="">Payment type</p>
                    <div class="van-cell__value van-field__value" >
                        <div class="van-field__body" >
                            <div data-v-30584379="" role="button" tabindex="0" style="padding-top: 15px;padding-bottom: 20px;" >
                                <div data-v-30584379="" class="van-cell__title" ><!----><!---->
                                    <span data-v-30584379="">
                                        <select style="width:300px" id="type" name="type">
                                            <option value="bank" >Bank</option>
                                            <option value="bkash" >Bkash</option>
                                            <option value="nagad">Nagad</option>
                                        </select>
                                    </span>
                    
                                    <div data-v-30584379="" role="radio" tabindex="0" aria-checked="true" class="van-radio" slot="right-icon" >
                                        <div data-v-c269558c="" class="icon" >
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
      
                <div id="showAccMessage" style="color:green;font-weight:bold;;bacground:#f3f3f3;padding:10px;"></div>
                <button data-v-490ef706="" id="btnCashIn" class="buts van-button van-button--default van-button--normal">
                    <div data-v-490ef706="" class="van-button__content" >
                        <span data-v-490ef706="" class="van-button__text"> Recharge </span>
                    </div>
                </button>
            </form>
            <p data-v-490ef706="" style="font-size: 17px; font-weight: bolder; padding: 2vh 0px 1vh;">Recharge description:</p>
            <div data-v-490ef706="" class="explain" >
                <p>Cash in rules:</p>
                <p>1.If your account balance is 0, you need to go the customer service link, contact the customer service and recharge your working account.</p>
                <p>2. This page only allows Senior agent transfer from own account to other UID accounts.</p>
            </div>
        </div><!---->
    </div>
</div>
<div id="alertMessage"></div>



@endsection

@section('script')
<script>

    $(document).ready(function () {
        const loading = `
        <span class="loading">
            <span style="background-color: #fff;"></span>
            <span style="background-color: #fff;"></span>
            <span style="background-color: #fff;"></span>
        </span>`;

        $('#rechargeForm').submit(function (e) {
            e.preventDefault();
            var amount = $('#amount').val();
            if (amount === '') {
                $('#alertMessage').html(`
                <div class="van-overlay" style="z-index: 2020;"></div>
                <div role="dialog" tabindex="0" class="van-dialog van-dialog--round-button singDialog" style="z-index: 2021;" aria-labelledby="NOTICE">
                    <div class="van-dialog__header">Notice</div>
                    <div class="van-dialog__content">
                        <div class="van-dialog__message van-dialog__message--has-title">Please Select Deposit Amount</div>
                    </div>
                    <div class="van-goods-action van-dialog__footer">
                        <button id="confirmOk" class="van-button van-button--danger van-button--large van-goods-action-button van-dialog__confirm" size="large">
                            <div class="van-button__content">
                                <span class="van-button__text">Yes</span>
                            </div>
                        </button>
                    </div>
                </div>`);
                return false;
            }
            $('#showAccMessage').text('');
            $('#btnCashIn .van-button__text').html(loading);
            $('#btnCashIn').prop('disabled', true);
            const formData = $(this).serialize();
            
             window.location.replace('/customer-service');
             
            // $.ajax({
            //     url: "{{ route('user.recharge-add') }}",
            //     method: 'POST',
            //     data: formData,
            //     success: function (response) {
            //         if(response.status === 'success') {
            //             $('#amount').val('');
            //             $('#showAccMessage').text(response.message);
            //             $('#btnCashIn').prop('disabled', false);
            //             $('#btnCashIn .van-button__text').text('Recharge');
            //             window.location.replace('/customer-service');
            //         }
            //     },
            //     error: function (xhr) {
            //         $('#btnCashIn').prop('disabled', false);
            //         $('#btnCashIn .van-button__text').text('Recharge');

            //         if (xhr.status === 422) {
            //             const errors = xhr.responseJSON.errors;
            //             $.each(errors, function (key, value) {
            //                 $('#error-' + key).text(value[0]);
            //             });
            //         } else {
            //             alert('Something went wrong!');
            //         }
            //     }
            // });
        });

        $(document).on('click', '#confirmOk', function () {
            $('#alertMessage').html('');
        });
    });

</script>
@endsection
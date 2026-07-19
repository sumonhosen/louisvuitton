@extends('layouts.frontend-app')
@section('content')

    <style>
        .personaldatamsg {
            margin-bottom: 20px;
        }
    
        .bLabel {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 8px;
            color: #333;
        }
    
        .van-cell.van-field {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
            padding: 5px 5px;
            border:.02667rem solid #aaa;
            transition: all 0.3s ease;
        }
    
        .van-cell.van-field:hover {
            box-shadow: 0 3px 8px rgba(0,0,0,0.12);
        }
    
        .van-field__body {
            display: flex;
            align-items: center;
        }
    
        .van-field__control:focus,
        .van-field__control:active {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background-color: #fff;
        }
        .van-field__control {
            width: 100%;
            border: none;
            outline: none;
            font-size: 15px;
            padding: 5px 10px;
            border-radius: 8px;
            background-color: #f9fafb;
            color: #333;
            transition: background-color 0.3s, box-shadow 0.3s;
        }
    
        .van-field__control:focus {
            background-color: #fff;
            box-shadow: 0 0 0 2px #007bff33;
        }
    
        .van-field__control:disabled {
            background-color: #f0f0f0;
            color: #888;
            cursor: not-allowed;
        }
    
        .error-message {
            margin-top: 5px;
            font-size: 13px;
            color: #e74c3c;
        }
    
    </style>
    
    <div data-v-0776b611="" class="select-usdt">
        <div data-v-ab94d572="" data-v-0776b611="" style="position: fixed; z-index: 5; top: 0px; width: 100%; max-width: 450px;">
            <div data-v-ab94d572="" style="display: flex; align-items: center; justify-content: space-between; padding: 0px 20px; background: rgb(255, 255, 255); height: 50px; box-shadow: rgba(0, 0, 0, 0.2) 0px 0px 5px 1px;">
                <div data-v-ab94d572="" style="display: flex; align-items: center;">
                    <img data-v-ab94d572="" id="popupOpenIcon" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABICAYAAABV7bNHAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAACVSURBVHgB7dixDYMwEIbRP5kgmRhvQDJCJkw2ICDkDlO4QvCedJUrX3HFlwAAAHA0wzzfeaaTzvK3MZ3GJNNFprSWcEvbst1HruE3z3Pr4R527S3onev4pNMr5z/SJQAAAABUQ0T7JtE+on0l2vcS7VeifdpHugQAAACAaoho3yTaR7SvRPteov1KtE/7SJcAAABwKH+2vw6NREt6DQAAAABJRU5ErkJggg==" alt="" style="width: 25px;">
                    <a href="/index">
                        <img data-v-ab94d572=""  src="/img/ctlogoblack.png" alt="" style="width: 100%;height:35px; margin-left: 15px;">
                    </a>
                </div>
    
                <div data-v-ab94d572="" style="display: flex; align-items: center;">
                    <a href="/select-usdt">
                        <img data-v-ab94d572="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABJCAYAAACesWDiAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAP7SURBVHgB7ZuBcdswDEV/ex3AGxQbNN2AI2QDsxPEncDqBGknkDdIN2A2SDeQO4HTCVKptu4clQBBkZblmO8Od4lNQCQEgiQsAYVCoVAoFAqFwowh5WcXiW3loZWmlZeZSNcXd+jb2bjBvJwiOYswMZ1zdpi/c3rZHfo8CYTLiBxfJC0wATWAlwsVh0jeIY67Vr57Pt+28qOVX9DZuGVsfDn8vW7FeNo8tvINYehggzzffYV/DMkQ+DtDGWzYo3Y3QjsDHZyNk+WjhrlgpTfB2qg9bSuk55JVBhsq7pE+p+/Ad5Y87RfgHXoPPS6DDRGLuIH56Npx2wIr6BmkTzUSrn2LRAj8XbTQU0M/tYZ8Z3SfoOcWfD4iJOAYwzGrgE3snDTVKujhHO0wkjX4qaWFwA9uFWHHID0CFpn68g8CP/cpwk6N9OnR84D0CJCOSEZrJJenLfI4+bhfuwz9Sl76ubuuSag9hDx5Ywg3uNhk6xg7waWfwHuXoOdesJMKN7iYqSbNkldR9GGgaBiDz9gnbS2W+XyLuEiMwWCfp56V7bfw3/RuS7Dp/xk6yKfQcYM85xeD05K88cPAB++lL6+Uj8f/DB2kDc+3zB/pSwN+ab4WeZVKfAUzBz5XPCLMAv58tT1IDlKvYZjPu4LfZwSQilWaEgGnH7MMh6iZaxiF7hr8+AhKrGBkrdB3UOwxRkIYv8eSnBN9HqsEY8uArmH0KqRjGds2oLcEP54KI+FKBJq67o7RS42iBvHRIx1Skwv4DnxIk6BXMXopmznD2KwFHQJ/rBhTVfgP6dzSgI+IBfIna67kQUx7wri+R0MYdxe4ARmM60Osw58wLvpHIc3jmtExyDfva8QlZ66ikFyHluCK352sGR2HPMm6gT8SfKyFfuY40IqshIuvItrnqE5aT9s7oX8VJqISOmEGbblSacwK4qBLzgYzcE7PBvo5zu2nDMJwR5d60I7A58gNzkAXGdpVwiB+BeqpEXYuQV5ls/4OHwNB3zHHtFsE7HM3oCe0TyOcGQIf2scRwq2AlWDbIpycub3WLJzToymRcMl6J9j1RcZx9KyF6+aooWfFgu/s+tCmQjif9BjIyVlyTnTpYioq8J1eIu58Jp27lsJ1KsycUInEITwlCLwjpemcXLqYCs4JnZMswne+Fto00EfhbAktvZzz+iU/VrfBGfc6YyHEP3DeJVcbqdPggn/wjH1lwYGfnlzUES4cg7iIiJGTly6mQiqRjJUKb4wKxTlBNkh3zgZvGKlEopEsP9PMHcK4980aXNHzS4Q4J12Vc3q0e6RJX6ecGwQ5khzO7JzYNw5PhcF+0/cJ+8cAf7fyE7oHtgqFQqFQKBTG8Be7rhyTHOSdsAAAAABJRU5ErkJggg==" alt="" style="width: 25px;">
                    </a>
                    <a href="/credit/score">
                        <img data-v-ab94d572="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABJCAYAAACesWDiAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAR2SURBVHgB7ZyNcdNAEIUfDAWYClgqIFSAqIBQQUQFCRVYVJBQgU0FTgd2B4QKrFSAqQBu56QZcd7T/eikkxN/MzsTK5IsPe3b+9ElwJkzZ87k4wXyslBxqYJUvDF+96jioYkazwgW5UbFVsVfz+B9S2ghnyyFipWK3/AXRopVc64nAalYYrgoUuyhxSKcGDEWam+4GyHH/sQJWLBAmIV4v21z3EI436L53RphYvE1XGImEMItxKJwhi0Cvof3LRGWlXtktCAh7GJZwAppiiupuEOYDScVitPXJ2O6FhqLAv4W5Ou5wchceVxIjIWGEmLBJUbiAm4LXSA/BLcFkxdxsnwhC1NivpSwX3fSDL+F3EoQ5g9BFmmFRBDkNCWcDgS5YXFm0Uu4KYRt33BaI+xaxXdhe5JWbYtj/xJOD84WM4u2SIB50nukp22mK+inWmAc1jh+2IMxfVshHQR734UL6xJpuUFEHXIxlkC+PfKUrWUpnP9N3wE+RXoMCLqZ9Xl6vO8GmcglENsqJLW5h14hAzkEKnBsmYOKzypeq3gL3Y0wuUYGcggkjYNYHG4dWagaOlvMfgtn3ORjvRwCmUWRX+vshP2k7sSzEMiXg+e2Uckh0KPxmbOChP2uhG3PQiDJOtyqtfbhWsMF2Rwn1ZCtOCqvMD076Julzjb+mV/dtBkidQF+IAO5atAXy/YFZHFq6FnCyckl0A5yX0eiVvERGeoPk7MVq6BvvO7ZZ63iPTLOPeWoQV120D3nognuI/2BFmSNTFnTJbdALTtkaKF8mItATLdAHzCD7GFyCtTOIn6C7gOZrRcLxMMQbt53mPEceOoJMxaCZwpD1wzdYvjsX4nACTMfUgpECF/7k3J2scSMZxQJekhBiIcQPtk2iClr0BKyOFxreHz2C/8PNT5AXlzF52C72Xrjk5PCYgTZMhX6s2HR7CMdG5NFJWZqMWmi6yv0zfc154dmH2lYUiCcYFF9BDJvIKbqSxe2gz/3SAMJ2x77DvARqDY+x0x71sK2FfwKNkFeiRHTkXxnfH5AAniawfRtjEhSv4eb7VvL+QrY+0t7hEMYaQlMgTSF+gZ+/Zy9x34lwpHWOF0iEeZTjF3hUSG+kzi0FTWFj8lCKxWOL3SLODiTYv40Ycgq1RXSCG1FWlvDsUQcBD3fs4efMBXie89LpB+yiNhqSKxILUVzbm4MVk3cNdtiGoMu/HZEuubYTHSysXwh3xRhPnC2SbYaUhq8v9hmC94+9ImngK+h7xoJI0Porx1DLTcEtpStAZhEnBbOpDXsIm0wreX6LNXaarIpki59nb+pLNdnqVELsi+EfJa7Rv8DKjATprbcAvYWNaulXLgsV2A4s7eUC8J4lnNZag7dDC9clmMLEPxxWWqDmVrKhWuKY4X+p17A/Q5tVEtN8b87CO6M4dnBh87P1ERfVtTQq2OTzArmhm9UmpmMjZO1lIsSw96sTvKXy7khhAs1dE4omilqUB9coAvot6jm8pca+m2rbaH5mTNnzjx5/gG7TSny6nFjlgAAAABJRU5ErkJggg==" alt="" style="width: 25px; margin-left: 10px;">
                    </a>
                </div>
            </div>
        <!----> 
        </div>
 
        <a href="/bind/acc" id="" data-v-4b154b6e="" class="title_text">
            Home
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
            </svg>
            Bind Account 
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
            </svg>
    
            @if($detail=='bank')
                <span style="color:green">Bank Account</span>
            @else
                <span style="color:green">Wallet Account</span>
            @endif
        </a>
    
    
        <form id="bindAccountForm" action="javascrpt:void(0)" method="post">
            @csrf
            <input type="hidden" name="bindId" value="{{$bindacc->id??''}}">
            
            <div class="main-box">
                <div style="margin:20px;">
                    <!-- Account Holder Number -->
                    <input type="hidden" name="method" value="{{ $detail }}">
                    <!-- //bkash nagad -->
       
                    @php
                        $isWallet = isset($bindacc->id) ? $bindacc->type :$detail;
                        $isBank = isset($bindacc->id) ? $bindacc->type : $detail;
                    @endphp
    
                    @if($detail==='wallet')
                        <div class="personaldatamsg">
                            <p class="bLabel">Account Holder</p>
                            <div class="flex aic touxiangbox van-hairline--bottom">
                                <div class="van-cell van-cell--borderless van-field">
                                    <div class="van-cell__value van-cell__value--alone van-field__value">
                                        <div class="van-field__body">
                                            <input type="text" placeholder="Please enter account name"
                                                value="{{ $bindacc->mobileAccName ?? '' }}"   id="mobileAccName"  name="mobileAccName" class="van-field__control"
                                                {{ isset($bindacc->mobileAccName) ? 'disabled' : '' }}>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="error-message text-danger" id="error-mobileAccName"></div>
                        </div>
    
                        <div class="personaldatamsg">
                            <p class="bLabel">Phone Number</p>
                            <div class="country">
                                <div class="van-cell van-field">
                                    <div class="van-cell__value van-cell__value--alone van-field__value">
                                        <div class="van-field__body">
                                            <input type="text"
                                                placeholder="Mobile Account Number Cannot Be Empty"
                                                value="{{ $bindacc->mobileAccNumber ?? '' }}"
                                                id="mobileAccNumber"
                                                name="mobileAccNumber"
                                                class="van-field__control"
                                                {{ isset($bindacc->mobileAccNumber) ? 'disabled' : '' }}>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                            <div class="error-message text-danger" id="error-mobileAccNumber"></div>
                        </div>
                        
                        <div class="personaldatamsg">
                            <p class="bLabel">Wallet Type</p>
                            <div class="country">
                                <div class="van-cell van-field">
                                    <div class="van-cell__value van-cell__value--alone van-field__value">
                                        <div class="van-field__body">
                                            <input type="text"
                                                placeholder="Enter Bkash/Nogad wallet"
                                                value="{{ $bindacc->walletType ?? '' }}"
                                                id="walletType"
                                                name="walletType"
                                                class="van-field__control"
                                                {{ isset($bindacc->walletType) ? 'disabled' : '' }} required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="error-message text-danger" id="error-walletType"></div>
                        </div>
                        
                      
                        
                        
                        
    
                    @elseif($detail==='bank')
                    
                        @include('frontend.bank-info')
                       
                    @endif
                    
                    
                    
                    <div class="personaldatamsg">
                        <p class="bLabel">Withdraw Password</p>
                        <div class="country">
                            <div class="van-cell van-field">
                                <div class="van-cell__value van-cell__value--alone van-field__value">
                                    <div class="van-field__body">
                                        <input type="password"
                                            placeholder="Set withdraw password"
                                            value="{{ auth()->user()->withdrawPassword ?? '' }}"
                                            id="withdrawPass"
                                            name="withdrawPass"
                                            class="van-field__control"
                                            {{ isset(auth()->user()->withdrawPassword) ? 'disabled' : '' }} required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="error-message text-danger" id="error-withdrawPass"></div>
                    </div>
                
    
                    <!-- Instructions --> 
                    <div class="text">
                        <p class="bLabel" style="padding:5px;">Instructions for binding your Bank account:</p>
                        
                        @if(isset($bindacc->id) && $bindacc->accNumber && $detail == 'bank')

                        
                            <button disabled
                                id="btnBind"
                                class="van-button van-button--default van-button--normal"
                                style="color:#fff; border-radius:5px; width:100%; background:#000; font-size:20px; height:47px; border:none; box-shadow:rgba(0,0,0,0.4) 0px 0px 5px 1px; margin-top:10px;">
                                <div class="van-button__content">
                                    <span class="van-button__text">Bind Address</span>
                                </div>
                            </button>

                        @elseif(isset($bindacc->id) && $bindacc->mobileAccNumber && $detail == 'wallet')

                   
                            <button disabled
                                id="btnBind"
                                class="van-button van-button--default van-button--normal"
                                style="color:#fff; border-radius:5px; width:100%; background:#000; font-size:20px; height:47px; border:none; box-shadow:rgba(0,0,0,0.4) 0px 0px 5px 1px; margin-top:10px;">
                                <div class="van-button__content">
                                    <span class="van-button__text">Bind Address</span>
                                </div>
                            </button>

                        @else

               
                            <button 
                                id="btnBind"
                                class="van-button van-button--default van-button--normal"
                                style="color:#fff; border-radius:5px; width:100%; background:#000; font-size:20px; height:47px; border:none; box-shadow:rgba(0,0,0,0.4) 0px 0px 5px 1px; margin-top:10px;">
                                <div class="van-button__content">
                                    <span class="van-button__text">Bind Address</span>
                                </div>
                            </button>

                        @endif

                       
                           

                          


                        
                        <p></p>
                    </div>
                </div>
            </div>
        </form>
        
        
        <style>
            .sk {
                background-color : #C00017 !important;
            }
        </style>
        
        
        
        
        <footer class="footer sk">
            <div class="footer-logo"><img src="/img/ctlogo.png" height="50px"></div>
            <div class="footer-links">
                <a href="#">Terms & Conditions</a>
                <a href="#">Privacy</a>
            </div>
        </footer>
    
    </div>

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
    
            $('#bindAccountForm').submit(function (e) {
                e.preventDefault();
                $('.error-message').text('');
                $('#btnBind .van-button__text').html(loading);
                $('#btnBind').prop('disabled', true);
                const formData = $(this).serialize();
                $.ajax({
                    url: "{{ route('user.bind-acc') }}",
                    method: 'POST',
                    data: formData,
                    success: function (response) {
                        if(response.status=='success'){
                            $('#alertSuccess').show();
                            $('#btnBind').prop('disabled', false);
                            $('#btnBind .van-button__text').text('Bind Address');
                            window.location.replace('/withdraw');
                            
                        }
                    },
                    error: function (xhr) {
                        $('#btnBind').prop('disabled', false);
                        $('#btnBind .van-button__text').text('Bind Address');
    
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
    
        $('#okConfirm').on('click', function () {
            $('#alertSuccess').hide();
        })
        
    </script>
    
    @endsection
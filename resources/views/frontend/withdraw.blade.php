
@extends('layouts.frontend-app')
@section('content')
    
    <style>
        .van-radio__icon.van-radio__icon--checked circle {
            fill: #000;
        }
    </style>
            
    <div data-v-61181eee="" class="rechargebox">
        <form id="withdrawForm" method="post">
            @csrf
            <div data-v-ab94d572="" data-v-61181eee="" style="position: fixed; z-index: 5; top: 0px; width: 100%; max-width: 450px;">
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
            </div>


            <a href="javascript:void(0)" id="popupOpenBackIcon" data-v-61181eee="" class="title_text">
                Home   
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
                    <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
                </svg>Funds Out Flow
            </a>
            <div data-v-61181eee="" class="rechargemain">
                <p data-v-61181eee="" style="font-size: 25px; font-weight: bold;">Funds Out Flow</p>
                <div data-v-61181eee="" style="background: rgb(0, 0, 0); text-align: center; padding: 25px 0px; border-radius: 10px; color: rgb(255, 255, 255); margin-top: 20px;">
                    <p data-v-61181eee="" style="display: flex; align-items: center; justify-content: center;"> Wallet Balance 
                        <img data-v-61181eee="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABJCAYAAACesWDiAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAASxSURBVHgB7ZuLcds6EEXXrwJ38NiB3YGZCpIOolQQdyB34HQgd5B0QLkCJxWAqcBOBTdAAEYcGAAXS5C0MjgzOxpBwu8SXC4+JKpUKpVKpVKpVCr5XNDGALjUH422S++nF239xcXFC23IqgI5MVptN+6zodfC+BiBvjt71HbcWrSiGFG03WrrUI5O284Jfp44YfbanrEcSttBW0PnwkrChDi8eaF0Az9vIMwYpW1HBSnipN2VO5B1vBwGx/vDffbOBi5H1mq7In7ZhqO2T9qZ97Q1WpwPzFFj/nPQ1kLoXF1dD+ChzP9pS2B9DUeYOxR84pgRC/sUU4z697QFbjSsKkygDZeujinuaU0Y4nRY8YkCO6K6iTYdaA0Y4tzSRmB6NC0r0oQ4Sts1bYxpA9K+aRmRkHbICm8oSIO95VSivWUdN2wAeBbiDDBEYrmCyUDRdV5Ffu61vZsTkOnyW/1hbk0TDDYu2QSSJog0M/cjCXFt70bljjF1mLZ/Jymwj1FVeuQgb76m3H8bEjAxkky6PAxB3Ck/z2iwdL6mIJxnwTruWJ2yGAk2Uo2xIwHgRd5TiBzsRH9aygXxYfmFBDDEUbDBnrGpESa66qbtibr5txriaisSkBBnmI40gTyN65CK5M0OSJH2qXc5BcUKaSgT19EQT5zyXP4nhMWdzB8or421Z24BoggUYUffZRZjyukKtukh0seWkzk2n2koE4RHjxKWFbs9sh/TsE+1EHeczF0gI2/4vS4r5Mt2JCRSnmhyHBH7m/+//wJ5Q1dEGm2+976/6Mj1geSYDvh7Yi3JeAykXfkJIYFCM/IfJKPxvj/SDNyG4dFLviIZoYve+AkhgUJIdzJ9seXznhM/ve8NyWD1iSvQW2LVbeelBfI78z/NJ3TIYTFCAoUqlK4U9oXKGXPjfZfetk0g7VXfQwL1gTSpI/Sdsok/xCK5+MnPL32A3ATSXokdEij0pLmGbN3kWyDtM8nZM+vgELpQPU2B+ES1ZED2kTJBeNlXOnmO9fEDJ7MJ6UPLDQqysD7UmGdkbAsjvr29IwGIT8Z5/dN//BopQLoO00XK2yMxL4O9WPeRvKWXXvgTX8Rn9IaWMkF6XXg41HDr6jW2c2mxhTOFsksdyC4PpVbfTuVNbehxUZCvLKhImfmrpEivvmWv5zAauZg4ru4uUaZsZwPpISk+MQG75qTAZ9ZJEaTXw1uaA+K3mkG8hYvTGZ8uIYr57RYz9q4mxLmjEiB9tKTIPjesjxqcdEMFmBBH5CZiFaX8UTGRSoK1D1vA3hLP5yAS4rHTMuKMKr6eEOnrYpXz2mdGepdon2n7smeYGCIpzH0yyNrVIu0Glhdn1JgpkQyHNUYT0tOR9cUZNYwT9Jnf90sIBf4RGoWtbnvEt4VDjTyUaCjsrbQH7whNhw194l/AO6s8YAS9B/PEPexIaV0ezsUYEJ1C8Sn2Qh3Sx91SDO9tvNBpTXj8FmJDefRk39M40lsE+fOsUix+sr8YsL7pAetwPsL4IO+lk1ye1hBmtZd6YeOQHdntFmlMcqTTi71HWoFNXgt3V/3aWUN2x9UfCb22X+7zz1vP/9TbzpVKpVKpVLbmN2D21gzLG0QxAAAAAElFTkSuQmCC" alt="" id="balanceIcon" style="cursor:pointer;width: 7%; margin-left: 10px;">
                    </p><!---->
                    <p data-v-61181eee="" style="margin-top: 10px; font-size: 26px; font-weight: bolder;">
                        <span id="hideBalance" style="display:none">{{auth()->user()->balance}}</span><span id="hideStart">******</span>
                    </p>
                </div>
                <p data-v-61181eee="" style="font-weight: bold; margin-top: 20px;">Collection Address</p>
                <div data-v-61181eee="" class="rechargeinput">
                    <div data-v-61181eee="" class="rechargeway">
                        
                        <div data-v-61181eee="" role="radiogroup" class="van-radio-group">
                            <div data-v-61181eee="" class="van-cell-group van-hairline--top-bottom">
                                <div data-v-61181eee="" role="button" tabindex="0" class="van-cell van-cell--clickable" data-value="bank">
                          
                                    <div data-v-61181eee="" class="van-cell__title">
                                        <div data-v-61181eee="" class="left">
                                            <img data-v-61181eee="" src="data:image/png;base64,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" class="itemimg">
                                            <p data-v-61181eee="" style="margin-right: 15px;">Bank</p>
                                            @if(isset($bindacc) && $bindacc->bankName)
                                                <p data-v-61181eee=""> **{{$bindacc->bankName}}** </p>
                                            @endif
                                        </div><!---->

                                        <div data-v-61181eee="" style="display: flex;">
                                            <div data-v-61181eee="" role="radio" tabindex="-1" aria-checked="false" class="van-radio" slot="right-icon">
                                                <div class="van-radio__icon van-radio__icon--round van-radio__icon--checked">
                                        
                                                    <svg fill="none" viewBox="0 0 24 24" width="25" height="25">
                                                        <circle cx="12" cy="12" r="9" fill="#c9dbcd" />
                                                        <path d="M8.5 12.5l2.5 2.5 4.5-5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                        
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
                        <div data-v-61181eee="" role="radiogroup" class="van-radio-group">
                            <div data-v-61181eee="" class="van-cell-group van-hairline--top-bottom">
                                <div data-v-61181eee="" role="button" tabindex="0" class="van-cell van-cell--clickable" data-value="wallet">

                                    <div data-v-61181eee="" class="van-cell__title">
                                        <div data-v-61181eee="" class="left">
                                            <img data-v-61181eee="" src="data:image/png;base64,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" class="itemimg">
                                            <p data-v-61181eee="" style="margin-right: 15px;">Wallet</p>
                                     
                                            @if(isset($bindacc) && $bindacc->walletType)
                                                <p data-v-61181eee=""> ***{{$bindacc->walletType}}***  </p>
                                            @endif
                                            
                                        </div><!---->

                                        <div data-v-61181eee="" style="display: flex;">
                                            <div data-v-61181eee="" role="radio" tabindex="0" aria-checked="true" class="van-radio" slot="right-icon">
                                                <div class="van-radio__icon van-radio__icon--round ">
                                                
                                            
                                                    <svg fill="none" viewBox="0 0 24 24" width="25" height="25">
                                                        <circle cx="12" cy="12" r="9" fill="#c9dbcd" />
                                                        <path d="M8.5 12.5l2.5 2.5 4.5-5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                        
    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    
                                </div>
                            </div>
                        </div>
                        
                        
                    </div><!---->
                </div>
                
                <p data-v-61181eee="" style="font-weight: bold; margin-top: 20px;">Funds out amount</p>
                <div data-v-61181eee="" class="van-cell van-field" style="border-radius: 5px; background: rgb(249, 249, 249); border: 1px solid rgb(225, 225, 225); margin-top: 10px; font-size: 14px;">
                    <div class="" style="width: 20px;">
                        <span>৳</span>
                    </div>
                    <div class="van-cell__value van-field__value">
                        <div class="van-field__body">
                            <input type="number" inputmode="numeric" id="amount" name="amount" placeholder="ex:00000" required class="van-field__control">
                            <input type="hidden" id="selectedPaymentMethod" name="payment_method" value="bank">
                        </div>
                    </div>
                </div>
                <div class="error-message" style="color:red;" id="error-amount"></div>
                
                
                
                <p data-v-61181eee="" style="font-weight: bold; margin-top: 20px;">Withdrawal Pin</p>
                <div data-v-61181eee="" class="van-cell van-field" style="border-radius: 5px; background: rgb(249, 249, 249); border: 1px solid rgb(225, 225, 225); margin-top: 10px; font-size: 14px;">
                    <div class="" style="width: 20px;">
                        <span>🔒</span>
                    </div>
                    <div class="van-cell__value van-field__value">
                        <div class="van-field__body">
                            <input type="password" id="withdrawpin" name="withdrawpin" placeholder="enter pin" required class="van-field__control">
                        </div>
                    </div>
                </div>
                <div class="error-message" style="color:red;" id="error-withdrawpin"></div>
                
                 
                
                
            </div><!----><!---->
            
            <div id="showAccMessage" style="color:green;font-weight:bold;;bacground:#f3f3f3;padding:10px;"></div>
    
            <div data-v-61181eee="" class="rechargeinput" style="background: none; margin-top: 20px; padding: 0px 20px;">
                <span data-v-61181eee="">Tips:</span>
                <p data-v-61181eee="" class="explain-center">
                    Please bind in the correct bank account information. If the withdrawal is successful but the bank account details are wrong, platform will not be responsible. Therefore, please double-check your bank account information.
                </p>
            </div>
            <div data-v-61181eee="" style="padding: 10px 20px 20px;">
                <button data-v-61181eee="" id="btnWithdraw" class="van-button van-button--default van-button--normal" style="background: rgb(0, 0, 0); width: 100%; border: none; height: 50px; border-radius: 5px; color: rgb(255, 255, 255); font-size: 18px;">
                    <div data-v-61181eee="" class="van-button__content">
                        <span data-v-61181eee="" class="van-button__text">Funds Out Flow </span>
                    </div>
                </button>
            </div>
        </form>
    
        <div data-v-61181eee="" class="content-div"></div>
        
        <footer class="footer">
            <div class="footer-logo"><img src="/img/ctlogo.png" height="65px"></div>
            <div class="footer-links">
                <a href="#">Terms & Conditions</a>
                <a href="#">Privacy</a>
            </div>
        </footer>
        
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

        $('#withdrawForm').submit(function (e) {
            e.preventDefault();

            var amount = $('#amount').val();
            $('#error-amount').text('');
            $('#showAccMessage').text('');
 
            if (amount === '') {
                $('#error-amount').text(`Please input your withdraw amount`);
                return false;
            }
            

            $('#btnWithdraw .van-button__text').html(loading);
            $('#btnWithdraw').prop('disabled', true);
            let formData = $(this).serialize();
          
            $.ajax({
                url: "{{ route('user.withdraw-add') }}",
                method: 'POST',
                data: formData,
                success: function (response) {
                    if(response.status === 'success') {
                        $('#showAccMessage').text(response.message);
                        window.location.href = '/account';

                    }else if((response.status === 'error')  || (response.status === 'errorPassword')){
                        $('#alertMessage').html(`<div class="van-overlay" style="z-index: 2007;"></div>
                                                    <div role="dialog" tabindex="0" class="van-dialog van-dialog--round-button singDialog" aria-labelledby="NOTICE" style="z-index: 2008;">
                                                        <div class="van-dialog__header">NOTICE</div>
                                                        <div class="van-dialog__content">
                                                            <div class="van-dialog__message van-dialog__message--has-title">${response.message}</div>
                                                        </div>
                                                        <div class="van-goods-action van-dialog__footer">
                                                            <button id="confirmNo" class="van-button van-button--danger van-button--large van-goods-action-button van-goods-action-button--first van-goods-action-button--last van-goods-action-button--danger van-dialog__confirm" size="large"><div class="van-button__content">
                                                                <span class="van-button__text">Confirm</span></div>
                                                            </button>
                                                        </div>
                                                    </div>`);

                    }else if(response.status === 'bindError'){
                        $('#alertMessage').html(`
                        <div class="van-overlay" style="z-index: 2007;"></div>
                        <div role="dialog" tabindex="0" class="van-dialog van-dialog--round-button singDialog" aria-labelledby="NOTICE" style="z-index: 2008;">
                            <div class="van-dialog__header">NOTICE</div>
                            <div class="van-dialog__content">
                                <div class="van-dialog__message van-dialog__message--has-title">${response.message}</div>
                            </div>
                            <div class="van-goods-action van-dialog__footer">
                                <button id="confirmNo" class="van-button van-button--danger van-button--large van-goods-action-button van-goods-action-button--first van-goods-action-button--last van-goods-action-button--danger van-dialog__confirm" size="large"><div class="van-button__content">
                                    <span class="van-button__text">Confirm</span></div>
                                </button>
                            </div>
                        </div>`);
                    }
                    $('#amount').val('');
                    $('#withdrawpin').val('');
                    $('#btnWithdraw').prop('disabled', false);
                    $('#btnWithdraw .van-button__text').text('Funds Out Flow');
                },
                error: function (xhr) {
                    $('#btnWithdraw').prop('disabled', false);
                    $('#btnWithdraw .van-button__text').text('Funds Out Flow');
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

        $(document).on('click', '#confirmNo', function () {
            $('#alertMessage').html('');
        });

        $('#balanceIcon').on('click', function(){
            $('#hideBalance, #hideStart').toggle();
        });
        
     
        $(document).on('click', '.van-cell--clickable', function () {
        
            // remove checked from ALL radios
            $('.van-radio__icon--round').removeClass('van-radio__icon--checked');
            $('[role="radio"]').attr('aria-checked', 'false');
        
            // add checked to the one you clicked
            $(this).find('.van-radio__icon--round').addClass('van-radio__icon--checked');
            $(this).find('[role="radio"]').attr('aria-checked', 'true');
        
            // set hidden input value for form submit
            let selectedValue = $(this).data('value'); // bank or wallet
            $('#selectedPaymentMethod').val(selectedValue);
        });



        
    });

</script>
@endsection
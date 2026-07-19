@extends('layouts.frontend-app')
@section('content')

<style>

</style>

<div data-v-70b3257c="" class="accountdelbox">
    <div data-v-ab94d572="" data-v-70b3257c="" style="position: fixed; z-index: 5; top: 0px; width: 100%; max-width: 450px;">
        <div data-v-ab94d572="" style="display: flex; align-items: center; justify-content: space-between; padding: 0px 20px; background: rgb(255, 255, 255); height: 50px; box-shadow: rgba(0, 0, 0, 0.2) 0px 0px 5px 1px;">
            
            <div data-v-ab94d572="" style="display: flex; align-items: center;">
                <img data-v-ab94d572="" id="popupOpenIcon" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABICAYAAABV7bNHAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAACVSURBVHgB7dixDYMwEIbRP5kgmRhvQDJCJkw2ICDkDlO4QvCedJUrX3HFlwAAAHA0wzzfeaaTzvK3MZ3GJNNFprSWcEvbst1HruE3z3Pr4R527S3onev4pNMr5z/SJQAAAABUQ0T7JtE+on0l2vcS7VeifdpHugQAAACAaoho3yTaR7SvRPteov1KtE/7SJcAAABwKH+2vw6NREt6DQAAAABJRU5ErkJggg==" alt="" style="width: 25px;">
                <a href="/index">
                    <img data-v-ab94d572=""  src="/img/ctlogoblack.png" alt="" style="width: 100%;height:40px; margin-left: 15px;">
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
            

        </div><!---->
    </div>
    <a href="javascript:void(0)" id="popupOpenBackIcon" data-v-70b3257c="" class="title_text">Home
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
        </svg>
        DETAILS
    </a>
    <div data-v-70b3257c="" class="accountdelmain">
        <div data-v-70b3257c="" class="van-tabs van-tabs--line" style="margin-top:20px;">

            <div class="van-tabs__wrap">
                <div role="tablist" class="van-tabs__nav van-tabs__nav--line" 
                    style="display:flex; border-color: rgb(0, 0, 0); background: rgb(255, 255, 255);">
                    <div role="tab" class="van-tab van-tab--active" data-tab="accountTab" 
                        aria-selected="true" style="color: rgb(0, 0, 0); flex-basis: 25%;">
                        <span class="van-tab__text van-tab__text--ellipsis">Account</span>
                    </div>
                    <div role="tab" class="van-tab" data-tab="profitSharingTab" 
                        style="color: rgb(79, 79, 79); flex-basis: 25%;">
                        <span class="van-tab__text van-tab__text--ellipsis">Profit Sharing</span>
                    </div>
                    <div role="tab" class="van-tab" data-tab="fundsOutTab" 
                        style="color: rgb(79, 79, 79); flex-basis: 25%;">
                        <span class="van-tab__text van-tab__text--ellipsis">Funds Out</span>
                    </div>
                    <div role="tab" class="van-tab" data-tab="fundsInTab" 
                        style="color: rgb(79, 79, 79); flex-basis: 25%;">
                        <span class="van-tab__text van-tab__text--ellipsis">Funds In</span>
                    </div>
                </div>
            </div>

            <div class="van-tabs__content" >
                <div class="van-tab__pane" >
                    <div role="feed" class="van-list" style="height: calc(-250px + 100vh); margin-top: 10px; overflow-y: auto;">
                        <div data-v-70b3257c="" id="accountTab">
                           
                            
                            
                            @foreach($allLogs as $log)

                                @if($log->acctype == 'profit')
                                    <div data-v-70b3257c="" class="walletLogbox">
                                        <div data-v-70b3257c="" class="flex jc-sb aic"> 
                                            <div data-v-70b3257c=""> 
                                                <p>Received</p>
                                            </div>
                                            <div data-v-70b3257c=""> 
                                                <p data-v-70b3257c=""> <b data-v-70b3257c="" class="b1" style="color:red"> ৳ {{ $log->comission }} </b> </p> 
                                                <p>{{ $log->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            
                                @if($log->acctype == 'withdraw')
                     
                                    
                                    <div data-v-70b3257c="" class="walletLogbox">
                                        <div data-v-70b3257c="" class="flex jc-sb aic">
                                            <div data-v-70b3257c="">
                                                <p data-v-70b3257c=""></p>
                                                
                                                @if($log->status == 1)
                                                    <p data-v-70b3257c="">Success</p>  
                                                @elseif($log->status == 2)
                                                    <p data-v-70b3257c="" style="color:red">Rejected</p>  
                                                @else
                                                    <p data-v-70b3257c="">Auditing</p>  
                                                @endif
                                                
                                                <span data-v-70b3257c="">{{ $log->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</span>
    
                                                <div data-v-70b3257c=""
                                                    style="width: 220px; word-break: break-word; font-size: 12px;">
                                                </div>
                                            </div>
    
                                            <p data-v-70b3257c="" class="p-tx">
                                                <span data-v-70b3257c="" class="b2">
                                                    ৳{{ number_format($log->amount) }}
                                                </span>
                                                <span data-v-70b3257c="" class="withdrawRate">
                                                    Withdrawal Fee: ৳{{ $log->fee ?? 0 }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                    
                                    
                                @endif
                            
                                @if($log->acctype == 'recharge')
                                    <div data-v-70b3257c="" class="walletLogbox">
                                        <div data-v-70b3257c="" class="flex jc-sb aic"> 
                                            <div data-v-70b3257c=""> 
                                    
                                                {!! strtolower(trim($log->type)) == 'bonus'
                                                    ? '<span style="color: green;">Bonus Amount</span>'
                                                    : '<span style="color: blue;">Deposit</span>'
                                                !!}
                                            </div>
                                            <div data-v-70b3257c=""> 
                                                <p data-v-70b3257c=""> <b data-v-70b3257c="" class="b1" style="color:green">৳{{ $log->amount }}</b></p>
                                                <p>{{ $log->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            
                            @endforeach
                            
                            
                            @if(auth()->user()->trailBalance>0) 
                                <div data-v-70b3257c="" class="walletLogbox"> 
                                    <div data-v-70b3257c="" class="flex jc-sb aic"> 
                                        <div data-v-70b3257c=""> 
                                            <p data-v-70b3257c=""> Support Funds In</p> 
                                        </div> 
                                        <div data-v-70b3257c=""> 
                                            <p data-v-70b3257c=""> <b data-v-70b3257c=""  style="color:green" class="b1"> ৳{{auth()->user()->trailBalance}} </b> </p> 
                                            <span data-v-70b3257c="">{{auth()->user()->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A')}}</span>
                                        </div> 
                                    </div> 
                                </div>
                            @else
                                <div data-v-70b3257c="" class="walletLogbox"> 
                                    <div data-v-70b3257c="" class="flex jc-sb aic"> 
                                        <div data-v-70b3257c=""> 
                                            <p data-v-70b3257c=""> Support Funds Out</p> 
                                        </div> 
                                        <div data-v-70b3257c=""> 
                                            <p data-v-70b3257c=""> <b data-v-70b3257c="" class="b1" style="color:red"> ৳ 9000 </b> </p> 
                                           
                                        </div> 
                                    </div> 
                                </div>
                            @endif

                            
                            
                            
                            
                        </div>
                        
                        <div data-v-70b3257c=""  id="profitSharingTab" style="display:none;">
                            
                            
                            @foreach($profits as $profit)
                            <div data-v-70b3257c="" class="flex jc-sb aic walletLogbox">
                                <div data-v-70b3257c="">
                                    <p data-v-70b3257c="">Receive</p>
                                </div>
                                <div data-v-70b3257c="">
                                    <p data-v-70b3257c="">
                                        <b data-v-70b3257c="" class=""> ৳{{$profit->comission}} </b>
                                    </p>
                                    <span data-v-70b3257c=""> {{$profit->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A')}} </span>
                                </div>
                            </div>
                            @endforeach

                        </div>

                        <div data-v-70b3257c=""  id="fundsOutTab" style="display:none;">

                            @forelse($withdraws as $withdraw)
                                <div data-v-70b3257c="" class="walletLogbox">
                                    <div data-v-70b3257c="" class="flex jc-sb aic">
                                        <div data-v-70b3257c="">
                                            <p data-v-70b3257c=""></p>
                                            
                                            @if($withdraw->status == 1)
                                                <p data-v-70b3257c="">Success</p>  
                                            @elseif($withdraw->status == 2)
                                                <p data-v-70b3257c="" style="color:red">Rejected</p>  
                                            @else
                                                <p data-v-70b3257c="">Auditing</p>  
                                            @endif
                                            
                                            <span data-v-70b3257c="">{{ $withdraw->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</span>

                                            <div data-v-70b3257c=""
                                                style="width: 220px; word-break: break-word; font-size: 12px;">
                                            </div>
                                        </div>

                                        <p data-v-70b3257c="" class="p-tx">
                                            <span data-v-70b3257c="" class="b2">
                                                ৳{{ number_format($withdraw->amount) }}
                                            </span>
                                            <span data-v-70b3257c="" class="withdrawRate">
                                                Withdrawal Fee: ৳{{ $withdraw->fee ?? 0 }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <div data-v-70b3257c="" class="walletLogbox">
                                    <div data-v-70b3257c="" class="flex jc-sb aic" style="display:flex;justify-content:center;text-align:center;">
                                        <div data-v-70b3257c="">
                                            <p data-v-70b3257c="">No Data Found</p>
                                        </div>
                                    </div>
                                </div>
                            @endforelse

                        </div>
                    
                        <div data-v-70b3257c=""  id="fundsInTab" >
                            @forelse($recharges as $recharge)
                                <div data-v-70b3257c="" class="walletLogbox">
                                    <div data-v-70b3257c="" class="flex jc-sb aic">
                                        <div data-v-70b3257c="">
                                            <p data-v-70b3257c="">
                                           
                                                {!! strtolower(trim($recharge->type)) == 'bonus'
                                                    ? '<span style="color: green;">Bonus Amount</span>'
                                                    : '<span style="color: blue;">Deposit</span>'
                                                !!}
                                            </p>

                                            <div data-v-70b3257c="" style="width: 220px; word-break: break-word; font-size: 12px;">  </div>
                                        </div>
                                        <div data-v-70b3257c="">
                                            <b data-v-70b3257c="" class=""> ৳{{$recharge->amount??0}} <p data-v-70b3257c="" class="p1">Success</p> </b>
                                        </div>
                                        <span data-v-70b3257c="">{{ $recharge->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</span>
                                    </div>
                                </div><!---->
                            @empty
                                <div data-v-70b3257c="" class="walletLogbox">
                                    <div data-v-70b3257c="" class="flex jc-sb aic" style="display:flex;justify-content:center;text-align:center;">
                                        <div data-v-70b3257c="">
                                            <p data-v-70b3257c="">No Data Found</p>
                                        </div>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    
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
        
    $(document).ready(function() {
        $('.van-tab').on('click', function() {
   
            $('.van-tab').removeClass('van-tab--active').css('color', 'rgb(79, 79, 79)').attr('aria-selected', 'false');
            $(this).addClass('van-tab--active').css('color', 'rgb(0, 0, 0)').attr('aria-selected', 'true');
            $('#accountTab, #profitSharingTab, #fundsOutTab, #fundsInTab').hide();
            const tabId = $(this).data('tab');
            $('#' + tabId).fadeIn(200);

        });
    });

</script>

@endsection
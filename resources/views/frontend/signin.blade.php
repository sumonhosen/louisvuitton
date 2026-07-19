@extends('layouts.frontend-app')
@section('content')

    <style>
       

        
        /* Highlight Checked */
        .sbox1.checked {
            background: #000000 !important;
            color: #fff;
            box-shadow: 0px 0px 15px rgba(76,175,80,0.7);
        }
        
        .sbox1.checked img {
            filter: brightness(10);
        }
    </style>

    
    <div data-v-c8720118="" class="signIn">
        <div data-v-ab94d572="" data-v-c8720118="" style="position: fixed; z-index: 5; top: 0px; width: 100%; max-width: 450px;">
            <div data-v-ab94d572="" style="display: flex; align-items: center; justify-content: space-between; padding: 0px 20px; background: rgb(255, 255, 255); height: 50px; box-shadow: rgba(0, 0, 0, 0.2) 0px 0px 5px 1px;">
                <div data-v-ab94d572="" style="display: flex; align-items: center;">
                    <img data-v-ab94d572="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABICAYAAABV7bNHAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAACVSURBVHgB7dixDYMwEIbRP5kgmRhvQDJCJkw2ICDkDlO4QvCedJUrX3HFlwAAAHA0wzzfeaaTzvK3MZ3GJNNFprSWcEvbst1HruE3z3Pr4R527S3onev4pNMr5z/SJQAAAABUQ0T7JtE+on0l2vcS7VeifdpHugQAAACAaoho3yTaR7SvRPteov1KtE/7SJcAAABwKH+2vw6NREt6DQAAAABJRU5ErkJggg==" alt="" style="width: 25px;" id="popupOpenIcon">
                    <a href="/index">
                        <img data-v-ab94d572="" src="/img/ctlogoblack.png" alt="" style="width: 100%;height:35px; margin-left: 15px;">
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
        
        <a href="javascript:void(0)" id="popupOpenBackIcon"  data-v-c8720118="" class="title_text">Home
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
            </svg>Sign in
        </a>
        
        <div data-v-c8720118="" style="padding: 0px 20px 20px;">
            <img data-v-c8720118="" src="/img/bg.70faaa23.png" alt="" style="width: 100%;">
            <form id="signinForm" method="post" >
              @csrf
                <div data-v-c8720118="" style="background: rgb(249, 249, 249); border: 1px solid rgb(225, 225, 225); border-radius: 10px; padding: 15px; margin-top: 15px;">
                    <div data-v-c8720118="" style="display: flex; align-items: center; justify-content: space-between;">
                        <p data-v-c8720118="" style="font-weight: bold;">Daily Check in</p>
                        <p data-v-c8720118="">{{ count($bonusDays) }}/7Day</p>
                    </div>
                    
                    <div data-v-c8720118="" style="display: flex; flex-wrap: wrap; justify-content: center; width: 100%; margin-top: 10px;">
                        
                        @for($i = 1; $i <= 7; $i++)
                            <div data-v-c8720118="" class="sbox1 {{ in_array($i, $bonusDays) ? 'checked' : '' }}">
                                <img data-v-c8720118="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAFcAAABWCAYAAAC6lArJAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAKISURBVHgB7dzhbdswEIbht0UHyAjsBM0I2qDdwNqg3UDqBu0E8gjdQOoEcSdQOoGzgSvC5p8mgS2BRx6Ze4APyQ8DlM5niaZpgzHGGGOMMcYYY4wxxkTzjnS+LblDpx4BH0jHF7ZDnz0V8MU9Ljkpi0PIe9J5WvITXfZLHqmEtu51CErZuZ6m7t1TUdcGWrrXISx153oaundPhV0b5O5eR+V68hR24A3I1b2ON6LHulZM6u51JJRybeElfubwfcln5P2m4hmCMaYIKRfLX7Jb0pDOAX0rcyLuSTsNC9lRObdkJk9x/dTvnko58hU2ZKbSd2ojeQsb8oDeD0w36dBR2JCBSmgrbEhH4Rp0FjZkR6Ec+W9g11LkDMKhv7AhM4XNIEbKKGxIMTOIjrIKGzKgXIfcyfvr44zsInuHUg0yJzzyfJHHcf6YXGK8Hco4ZG5g/ZVxe4Exjyi7wQ3EP8nhxrF/CIw9ooQj/smduL177oTGb1BgIP6JHVnnQeAYRjJzyHTN2hMbhY5j09w31ka8BhkOHVoyGpDpmDVdI3XN9fnFBrE61yGnu/FxX5HziYxm5LrGZ3dl/EZ4/BMZnRKk4/krJHz9KsX4q8Xat5DymZ047/lynNdgU61ira5VrOLO1L/vdXWtYt3QnqjbgQ1iFfcPdfvLBrGKO1G3iQ1iXXPDDvFafWTDxumY19yJOk0o2JHekGa+mTotSuwpq3DXMqCIv/bOlFXA1zKjcO7u3zVp/NGKtfmCUi1lFfL/tCjnn/nSOtgfb0shHGXtFStyO3+L3iL7bu2pYJd5i47NecfLcYj+1lnO76H5l6DjfHIOeY+Xv4fL/7Wv5BljjDHGGGOMMcaY1/wDtxohKuEzo+gAAAAASUVORK5CYII=" alt="">
                                <p data-v-c8720118="">{{$i}}Day</p>
                            </div>
                          
                        @endfor

                    </div>
                    <button data-v-c8720118="" id="btnSignin" class="van-button van-button--default van-button--normal" style="color: rgb(255, 255, 255); border-radius: 5px; width: 100%; background: rgb(0, 0, 0); font-size: 20px; height: 47px; border: none; box-shadow: rgba(0, 0, 0, 0.4) 0px 0px 5px 1px; margin-top: 30px;">
                        <div data-v-c8720118="" class="van-button__content">
                            <span data-v-c8720118="" class="van-button__text">Sign in </span>
                        </div>
                    </button>
                    <p data-v-c8720118="" style="text-align: center; margin-top: 15px; font-size: 14px;">
                        <span data-v-c8720118="" style="font-weight: bold;">+৳9000</span> You can get Reward for signing in for 
                    </p>
                </div>
              
            </form>
            <div data-v-c8720118="" style="display: flex; align-items: center; padding: 25px 0px;">
                <p data-v-c8720118="" style="font-weight: bold;">Check in rules</p>
                <img data-v-c8720118="" src="data:image/png;base64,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" alt="" style="width: 20px; margin-left: 8px;">
            </div>
            <div data-v-c8720118="" class="text-box">
                1. Everyday member must finish their daily workload , 3 x 90 Order . After 90 Order , membership may click on log in to do daily sign in , everyday the reward goes higher , from 300 Taka to 9000 Taka.
                <br><br>
                2. Accumulated sign in for 7 days in a row , user may qualified to get reward up to 17490 Taka .
                <br><br>
                3. Every membership can refresh the check in after 7 days , the reward can be claimed every week.
                <br><br>
                4. Any inquiries please contact customer service for further info. Thank you for joining Cartier.
            </div>
        </div>
        
        
        
         <style>
            .sk {
                background-color : #C00017 !important;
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

        $('#signinForm').submit(function (e) {
            e.preventDefault();

            $('#showAccMessage').text('');
            $('#btnSignin .van-button__text').html(loading);
            $('#btnSignin').prop('disabled', true);
            const formData = $(this).serialize();
             
            $.ajax({
                url: "{{ route('user.signin-bonus') }}",
                method: 'POST',
                data: formData,
                success: function (response) {
                    
                    if(response.status === 'success') {
                 
                        $('#alertMessage').html(`<div class="van-overlay" style="z-index: 2003;"></div><div role="dialog" tabindex="0" class="van-dialog van-dialog--round-button singDialog" aria-labelledby="NOTICE" style="z-index: 2004;">
                                                        <div class="van-dialog__header">NOTICE</div>
                                                        <div class="van-dialog__content">
                                                          <div class="van-dialog__message van-dialog__message--has-title">
                                                                ${response.message}
                                                          </div>
                                                        </div>
                                                        <div class="van-goods-action van-dialog__footer">
                                                            <button id="confirmOk" class="van-button van-button--danger van-button--large van-goods-action-button van-goods-action-button--first van-goods-action-button--last van-goods-action-button--danger van-dialog__confirm" size="large">
                                                                <div class="van-button__content"><span class="van-button__text">Confirm</span></div>
                                                            </button>
                                                        </div>
                                                    </div>`);
                   
                    }else if(response.status === 'error'){
                          $('#alertMessage').html(`<div class="van-overlay" style="z-index: 2003;"></div><div role="dialog" tabindex="0" class="van-dialog van-dialog--round-button singDialog" aria-labelledby="NOTICE" style="z-index: 2004;">
                                                        <div class="van-dialog__header">NOTICE</div>
                                                        <div class="van-dialog__content">
                                                          <div class="van-dialog__message van-dialog__message--has-title">
                                                                ${response.message}
                                                          </div>
                                                        </div>
                                                        <div class="van-goods-action van-dialog__footer">
                                                            <button id="confirmOk" class="van-button van-button--danger van-button--large van-goods-action-button van-goods-action-button--first van-goods-action-button--last van-goods-action-button--danger van-dialog__confirm" size="large">
                                                                <div class="van-button__content"><span class="van-button__text">Confirm</span></div>
                                                            </button>
                                                        </div>
                                                    </div>`);
                            $('#btnSignin').prop('disabled', false);
                            $('#btnSignin .van-button__text').text('Sign in');
                            return false;
                    }
                    $('#btnSignin').prop('disabled', false);
                    $('#btnSignin .van-button__text').text('Sign in');
                },
                error: function (xhr) {
                    $('#btnSignin').prop('disabled', false);
                    $('#btnSignin .van-button__text').text('Sign in');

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

        $(document).on('click', '#confirmOk', function () {
            $('#alertMessage').html('');
            location.reload();
        });
    });
</script>
@endsection

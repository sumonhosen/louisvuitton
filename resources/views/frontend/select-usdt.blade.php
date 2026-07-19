@extends('layouts.frontend-app')
@section('content')
<style>
    .my-swipe {
        position: relative;
        overflow: hidden;
        width: 100%;
        max-width: 412px;
        margin: auto;
        border-radius: 10px;
    }

    .van-swipe__track {
        display: flex;
        transition: transform 0.5s ease-in-out;
    }

    .van-swipe-item {
        flex: 0 0 100%;
    }

    .van-swipe-item img {
        width: 100%;
        height: auto;
        border-radius: 10px;
    }

    .van-swipe__indicators {
        position: absolute;
        bottom: 8px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 6px;
    }

    .van-swipe__indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.4);
    }

    .van-swipe__indicator--active {
        background: white !important;
    }

    .van-nav-bar .van-icon {
        color: #000 !important;
        font-size: .58667rem !important;
        font-weight: 700;
    }

    .van-icon {
        position: relative;
        font: normal normal normal .37333rem / 1 vant-icon;
        text-rendering: auto;
        -webkit-font-smoothing: antialiased;
    }

    .van-nav-bar__arrow {
        margin-right: .10667rem;
    }

    .main .box2 .racMoney p:nth-of-type(2) .box[data-v-049648e1] {
        border-radius: 1.33333rem;
        background: #fff;
        width: 2.13333rem;
        color: #24c802;
        font-weight: 600;
        font-size: .48rem;
        text-align: center;
        line-height: 1.06667rem;
    }
</style>

<div data-v-049648e1="" class="main">
    <div data-v-ab94d572="" data-v-049648e1="" page="3" style="position: fixed; z-index: 5; top: 0px; width: 100%; max-width: 450px;">
        <div data-v-ab94d572="" style="display: flex; align-items: center; justify-content: space-between; padding: 0 20px; background: #fff; height: 50px; box-shadow: rgba(0, 0, 0, 0.2) 0 0 5px 1px;">
            <div style="display: flex; align-items: center;">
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

    <div data-v-049648e1 class="box2" style="margin-top: 10px;">
        <div data-v-049648e1 class="racMoney"  style="
                        text-align: center;
                        background: url('/img/bg4.73d9dd37.png') no-repeat center center;
                        background-size: cover;
                        width: 100%;
                        height: 150px;
                        align-items: center;
                        justify-content: center;">
                    <br> 
            <p data-v-049648e1>Wallet Balance</p><br>
            <p data-v-049648e1><span data-v-049648e1>৳{{auth()->user()->balance}}</span> <span class="box" data-v-049648e1>GET</span></p>
        </div>


        <div class="my-swipe van-swipe" style="margin-top:5px;">
            <div class="van-swipe__track">
                <div class="van-swipe-item"><img src="/img/gorjana12.jpg" alt=""></div>
                <div class="van-swipe-item"><img src="/img/gorjana2.jpg" alt=""></div>
                <div class="van-swipe-item"><img src="/img/gorjanask.jpg" alt=""></div>
                <div class="van-swipe-item"><img src="/img/gorjana3.jpg" alt=""></div>
                <div class="van-swipe-item"><img src="/img/gorjana4.jpg" alt=""></div>
            </div>
        
            <div class="van-swipe__indicators">
                <i class="van-swipe__indicator"></i>
                <i class="van-swipe__indicator"></i>
                <i class="van-swipe__indicator"></i>
                <i class="van-swipe__indicator"></i>
                <i class="van-swipe__indicator"></i>
            </div>
        </div>

        
        
        
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    
    $(document).ready(function() {
        const $track = $('.van-swipe__track');
        const $items = $('.van-swipe-item');
        const $indicators = $('.van-swipe__indicator');
        let index = 0;
        const total = $items.length;
        let autoSlide;
    
        function goToSlide(i) {
            index = i;
            const slideWidth = $('.my-swipe').width();
            $track.css('transform', `translateX(-${slideWidth * index}px)`);
            $indicators.removeClass('van-swipe__indicator--active')
                       .eq(index).addClass('van-swipe__indicator--active');
        }
    
        function nextSlide() {
            index = (index + 1) % total;
            goToSlide(index);
        }
    
        function startAuto() {
            autoSlide = setInterval(nextSlide, 1000);
        }
    
        function stopAuto() {
            clearInterval(autoSlide);
        }
    
        $('.my-swipe').hover(stopAuto, startAuto);
    
        $indicators.click(function() {
            goToSlide($(this).index());
        });
    
        goToSlide(0);
        startAuto();
    
        $(window).on('resize', function() {
            goToSlide(index);
        });
    });
    
</script>


@endsection

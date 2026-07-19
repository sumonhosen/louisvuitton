
@extends('layouts.frontend-app')
@section('content')

<style>

    .main .item-box .footer[data-v-69ed1d44] {
        margin-top: .53333rem;
        padding: 0 .53333rem;
    }
    
    .main .item-box[data-v-69ed1d44] {
        display: flex
        -webkit-box-orient: vertical;
        -webkit-box-direction: normal;
        -ms-flex-direction: column;
        border-radius: .26667rem;
        width: 100%;
        position: relative;
    }
    
    
    .main .item-box .footerevent[data-v-69ed1d44] {
        margin-top: .53333rem;
        padding: 0 .53333rem;
    }
    .main .item-box .progress[data-v-69ed1d44] {
        margin-top: .26667rem;
    }
    
    .van-progress {
        position: relative;
        background: #e5e5e5;
        border-radius: .10667rem;
    }
    
    .van-progress__portion {
        position: absolute;
        left: 0;
        height: 100%;
        border-radius: inherit;
    }
    
    
</style>
<div data-v-69ed1d44="" class="main">
    <div data-v-ab94d572="" data-v-69ed1d44="" style="position: fixed; z-index: 5; top: 0px; width: 100%; max-width: 450px;">
        <div data-v-ab94d572="" style="display: flex; align-items: center; justify-content: space-between; padding: 0px 20px; background: rgb(255, 255, 255); height: 50px; box-shadow: rgba(0, 0, 0, 0.2) 0px 0px 5px 1px;">
           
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

        </div><!---->
    </div>
    <p data-v-69ed1d44="" class="title_text">Home 
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
        </svg>LEVEL</p>

        <p data-v-69ed1d44="" style="padding: 0px 0px 0px 20px; font-size: 26px; font-weight: bolder;">Your current level</p>
        <p data-v-69ed1d44="" style="padding: 5px 0px 0px 20px; font-size: 26px; font-weight: bolder;">{{ auth()->user()->memberLevel ?? 'VIP 0' }}</p>
        <p data-v-69ed1d44="" style="font-size: 15px; font-weight: bold; padding: 30px 20px;">Membership Level Details</p>
        <div data-v-69ed1d44="" class="item-box">
            <div data-v-69ed1d44="" style="padding: 0px 20px;">
                <img data-v-69ed1d44="" alt="" src="/img/ctlogoblack.png" style="width: 100%;height:200px;">
            </div>
            <div data-v-69ed1d44="" class="footerevent">
                <p data-v-69ed1d44="" style="font-size: 14px;">Current Highest Level {{ auth()->user()->memberLevel ?? 'VIP 0' }}</p>
                <div data-v-69ed1d44="" class="progress">
                    <div data-v-69ed1d44="" class="van-progress" style="height: 8px; margin: 10px 0px;">
                        <span class="van-progress__portion" style="background: rgb(0, 0, 0); width: 390px;">
                            <span class="van-progress__pivot" style="left: 390px; background: rgb(0, 0, 0);">100.00%</span>
                        </span>
                    </div>
                    <div data-v-69ed1d44="" style="width: 100%; text-align: right; font-size: 14px;">
                        <span data-v-69ed1d44="">3015816</span>
                        <span data-v-69ed1d44="">/800000</span>
                    </div>
                </div>
                <div data-v-69ed1d44="" class="footerBox">
                    <p data-v-69ed1d44="" style="font-weight: bold; border-bottom: 1px solid rgb(225, 225, 225); padding-bottom: 20px;">Cartier Gold Members Level Description</p>
                    <div data-v-69ed1d44="" class="number-tasks"> Profit rate: 1.2% </div>
                    <div data-v-69ed1d44="" class="number-tasks"> Number of assignments:30 Reservation </div>
                    <div data-v-69ed1d44="" class="number-tasks"> Point period 365 days </div>
                    <div data-v-69ed1d44="" style="white-space: pre-line; font-size: 14px; line-height: 1.3; margin-top: 10px;">  </div>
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
        const swipeTrack = document.getElementById('swipeTrack');
        const indicators = [document.getElementById('dot0'), document.getElementById('dot1')];
        const slides = swipeTrack.children;
        let index = 0;
    
        function getSlideWidth() {
            return slides[0].offsetWidth;
        }
    
        function updateSlide() {
            const slideWidth = getSlideWidth();
            swipeTrack.style.transform = `translateX(-${index * slideWidth}px)`;
    
            indicators.forEach((dot, i) => {
                dot.classList.toggle('van-swipe__indicator--active', i === index);
            });
        }
    
        setInterval(() => {
            index = (index + 1) % slides.length;
            updateSlide();
        }, 2000);
    
        window.addEventListener('resize', updateSlide);
    
        // Initial update
        window.addEventListener('load', updateSlide);
    </script>

@endsection
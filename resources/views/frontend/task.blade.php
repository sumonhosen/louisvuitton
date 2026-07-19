@extends('layouts.frontend-app')
@section('content')
    <style>

        @keyframes moveSide {
            0% { transform: translateX(-10px); }
            100% { transform: translateX(10px); }
        }
        .van-toast{
            top:35% !important;
        }
        .van-overflow-hidden{overflow:hidden!important}.van-popup{position:fixed;max-height:100%;overflow-y:auto;background-color:#fff;-webkit-transition:-webkit-transform .3s ease-out;transition:-webkit-transform .3s ease-out;transition:transform .3s ease-out;transition:transform .3s ease-out,-webkit-transform .3s ease-out;-webkit-overflow-scrolling:touch}.van-popup--center{top:50%;left:50%;-webkit-transform:translate3d(-50%,-50%,0);transform:translate3d(-50%,-50%,0)}.van-popup--center.van-popup--round{border-radius:.53333rem}.van-popup--top{top:0;left:0;width:100%}.van-popup--top.van-popup--round{border-radius:0 0 .53333rem .53333rem}.van-popup--right{top:50%;right:0;-webkit-transform:translate3d(0,-50%,0);transform:translate3d(0,-50%,0)}.van-popup--right.van-popup--round{border-radius:.53333rem 0 0 .53333rem}.van-popup--bottom{bottom:0;left:0;width:100%}.van-popup--bottom.van-popup--round{border-radius:.53333rem .53333rem 0 0}.van-popup--left{top:50%;left:0;-webkit-transform:translate3d(0,-50%,0);transform:translate3d(0,-50%,0)}.van-popup--left.van-popup--round{border-radius:0 .53333rem .53333rem 0}.van-popup--safe-area-inset-bottom{padding-bottom:constant(safe-area-inset-bottom);padding-bottom:env(safe-area-inset-bottom)}.van-popup-slide-bottom-enter-active,.van-popup-slide-left-enter-active,.van-popup-slide-right-enter-active,.van-popup-slide-top-enter-active{-webkit-transition-timing-function:ease-out;transition-timing-function:ease-out}.van-popup-slide-bottom-leave-active,.van-popup-slide-left-leave-active,.van-popup-slide-right-leave-active,.van-popup-slide-top-leave-active{-webkit-transition-timing-function:ease-in;transition-timing-function:ease-in}.van-popup-slide-top-enter,.van-popup-slide-top-leave-active{-webkit-transform:translate3d(0,-100%,0);transform:translate3d(0,-100%,0)}.van-popup-slide-right-enter,.van-popup-slide-right-leave-active{-webkit-transform:translate3d(100%,-50%,0);transform:translate3d(100%,-50%,0)}.van-popup-slide-bottom-enter,.van-popup-slide-bottom-leave-active{-webkit-transform:translate3d(0,100%,0);transform:translate3d(0,100%,0)}.van-popup-slide-left-enter,.van-popup-slide-left-leave-active{-webkit-transform:translate3d(-100%,-50%,0);transform:translate3d(-100%,-50%,0)}.van-popup__close-icon{position:absolute;z-index:1;color:#969799;font-size:.48rem;cursor:pointer}.van-popup__close-icon:active{color:#969799}.van-popup__close-icon--top-left{top:.42667rem;left:.42667rem}.van-popup__close-icon--top-right{top:.42667rem;right:.42667rem}.van-popup__close-icon--bottom-left{bottom:.42667rem;left:.42667rem}.van-popup__close-icon--bottom-right{right:.42667rem;bottom:.42667rem}
    
        #giftbox-body {
          background: transparent;
          display: flex;
          justify-content: center;
          align-items: center;
          height: 60vh;
          margin: 0;
          flex-direction: column;
          text-align: center;
          font-weight: bold;
        }
        
        .gift-container {
          position: relative;
          width: 250px;
          height: 200px;
          margin-top: 55px;
          cursor: pointer;
        }
        
        .gift-image {
          position: absolute;
          width: 220px;
          height: 180px;
          object-fit: contain;
          top: 10px;
          left: 10px;
          transition: opacity 0.5s ease;
        }
        
        .open-box, .money {
          opacity: 0;
        }
        
        .gift-container.open .closed-box {
          opacity: 0;
        }
        
        .gift-container.open .open-box {
          opacity: 1;
        }
        
        .gift-container.open .money {
          opacity: 1;
          animation: fly-money 1s ease-out forwards;
        }
        
        @keyframes fly-money {
          0% {
            transform: translateY(0) scale(0.8);
            opacity: 0;
          }
          100% {
            transform: translateY(-100px) scale(1.2);
            opacity: 1;
          }
        }
    
    
        .van-giftdialog {
            background: transparent !important;
            z-index: 2012 !important;
        }

    
    </style>

    <div class="van-overflow-hidden"></div>
    
    <div data-v-123c0cf8="" class="main">
        <div data-v-ab94d572="" data-v-123c0cf8="" style="position: fixed; z-index: 5; top: 0px; width: 100%; max-width: 450px;">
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
            </div><!---->
        </div>
        <a href="/index" data-v-123c0cf8="" class="title_text">Home
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"></path>
            </svg>Go Shopping
        </a>
        <div data-v-123c0cf8="" style="padding: 0px 20px;">
            <p data-v-123c0cf8="" style="font-size: 23px; font-weight: bold; margin-top: 30px;">Cartier Order</p>
            <p data-v-123c0cf8="" style="display: flex; align-items: center; justify-content: space-between; width: 100%; padding: 20px 0px; border-bottom: 1px solid rgb(33, 27, 53);">
                <span data-v-123c0cf8="">No.Collection</span>
                <span data-v-123c0cf8="">Description</span>
            </p>

            <div data-v-123c0cf8="" class="task_box"><p data-v-123c0cf8="">1</p><img data-v-123c0cf8="" src="img/task-img1.c68179b1.png" alt="" class="img1"><div data-v-123c0cf8=""><span data-v-123c0cf8="">4.0mm Freshowater Cultured Pearl</span><p data-v-123c0cf8=""><img data-v-123c0cf8="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACcAAAAoCAYAAAB99ePgAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAFjSURBVHgB7Za9UQMxFIQXSBySkokKcAcoJKQDHxVACaIDOsAdQAeU4BJMBzgkM3qcbkYckqxnPfkU3DezY5+lk9arX2BmZqYaT2gUbfVldQkhziHHCr2x5tJTVnunLYSQSk5739XoeXIorb2nDzSCxl9jgzQKkRjWVeT3e0yMQjg1UvG2UppclyibfFsZL4RQekdzAR4KfSJLq0eruwP1F67+lfsc3l+48u/Uy2ejZ5rEt64Bv7FBNdh5erZ6j1UkAxukh6qWDDJZt2rs1AYNjmTdqrHaBg2EMGjUmLRBg0q8oMzYKxhwz9YdTgjX3A3K0JzKXHMKZSjUOwZFFoTO7IuV3DKjzmdGnZx2fuGYUwfK6UZxbfWAtMnSeRvEIDxMW/wfKoX4ybJBBd4CHdG+l5rgHcK3ZfFF4d/zQmnFICPjzTt73uV2kJtWDDI0pNhBEA1eWikM+j8ohoLsPKm2Ec8QP40wH0rB1+FiAAAAAElFTkSuQmCC" alt=""> 13289 reviews</p></div><img data-v-123c0cf8="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABEAAAAgCAYAAAD0S5PyAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAFASURBVHgBpdQ9TsMwFADg9/wY6FJ1ZOwB+pMIDpCRsWwWQshwA05AuUiFQEKwcQPECTAqYu4IEx3p0Lp2+qM0blP/PMmWYytf3ntKArCMXk80zICAYGbil9e3tTr7M+Ncr8EziHPRRMLXwl7W6aYw/Px4d0XYlIFVggLo+2RE30P50+okGSI2S2fOGeU9OSR1pp8vQzMiM0kp/0/S5GWq4BQAj3wzotUiBqLiRShE5Y0QyEJCoK2IL7QT8YEQHEII0ZjM8E1DiXWo4MYJ2QONnZEqiHwQ06N2+/gXEHhxn/kg+U+LgfUtOZdjgFqddCmq3JORE1IBgFJwtbecKkBncPf8OLjHGODpYdBfruOAnYgPsBXxBSwkBNhAQoE1EgOYyN+TGCBH+IXIYoBFJgcwigFM0JeU41Y3RX1jFgKYmAPXydGkVx/tYgAAAABJRU5ErkJggg==" alt="" class="img2"></div>
            <div data-v-123c0cf8="" class="task_box"><p data-v-123c0cf8="">2</p><img data-v-123c0cf8="" src="img/task-img2.6be48faa.png" alt="" class="img1"><div data-v-123c0cf8=""><span data-v-123c0cf8="">Sapphire Stacked Trio Single</span><p data-v-123c0cf8=""><img data-v-123c0cf8="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACcAAAAoCAYAAAB99ePgAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAFjSURBVHgB7Za9UQMxFIQXSBySkokKcAcoJKQDHxVACaIDOsAdQAeU4BJMBzgkM3qcbkYckqxnPfkU3DezY5+lk9arX2BmZqYaT2gUbfVldQkhziHHCr2x5tJTVnunLYSQSk5739XoeXIorb2nDzSCxl9jgzQKkRjWVeT3e0yMQjg1UvG2UppclyibfFsZL4RQekdzAR4KfSJLq0eruwP1F67+lfsc3l+48u/Uy2ejZ5rEt64Bv7FBNdh5erZ6j1UkAxukh6qWDDJZt2rs1AYNjmTdqrHaBg2EMGjUmLRBg0q8oMzYKxhwz9YdTgjX3A3K0JzKXHMKZSjUOwZFFoTO7IuV3DKjzmdGnZx2fuGYUwfK6UZxbfWAtMnSeRvEIDxMW/wfKoX4ybJBBd4CHdG+l5rgHcK3ZfFF4d/zQmnFICPjzTt73uV2kJtWDDI0pNhBEA1eWikM+j8ohoLsPKm2Ec8QP40wH0rB1+FiAAAAAElFTkSuQmCC" alt=""> 10267 reviews</p></div><img data-v-123c0cf8="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABEAAAAgCAYAAAD0S5PyAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAFASURBVHgBpdQ9TsMwFADg9/wY6FJ1ZOwB+pMIDpCRsWwWQshwA05AuUiFQEKwcQPECTAqYu4IEx3p0Lp2+qM0blP/PMmWYytf3ntKArCMXk80zICAYGbil9e3tTr7M+Ncr8EziHPRRMLXwl7W6aYw/Px4d0XYlIFVggLo+2RE30P50+okGSI2S2fOGeU9OSR1pp8vQzMiM0kp/0/S5GWq4BQAj3wzotUiBqLiRShE5Y0QyEJCoK2IL7QT8YEQHEII0ZjM8E1DiXWo4MYJ2QONnZEqiHwQ06N2+/gXEHhxn/kg+U+LgfUtOZdjgFqddCmq3JORE1IBgFJwtbecKkBncPf8OLjHGODpYdBfruOAnYgPsBXxBSwkBNhAQoE1EgOYyN+TGCBH+IXIYoBFJgcwigFM0JeU41Y3RX1jFgKYmAPXydGkVx/tYgAAAABJRU5ErkJggg==" alt="" class="img2"></div>
            <div data-v-123c0cf8="" class="task_box"><p data-v-123c0cf8="">3</p><img data-v-123c0cf8="" src="img/task-img3.cdbf909c.png" alt="" class="img1"><div data-v-123c0cf8=""><span data-v-123c0cf8="">Lab Grown Diamond Stud</span><p data-v-123c0cf8=""><img data-v-123c0cf8="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACcAAAAoCAYAAAB99ePgAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAFjSURBVHgB7Za9UQMxFIQXSBySkokKcAcoJKQDHxVACaIDOsAdQAeU4BJMBzgkM3qcbkYckqxnPfkU3DezY5+lk9arX2BmZqYaT2gUbfVldQkhziHHCr2x5tJTVnunLYSQSk5739XoeXIorb2nDzSCxl9jgzQKkRjWVeT3e0yMQjg1UvG2UppclyibfFsZL4RQekdzAR4KfSJLq0eruwP1F67+lfsc3l+48u/Uy2ejZ5rEt64Bv7FBNdh5erZ6j1UkAxukh6qWDDJZt2rs1AYNjmTdqrHaBg2EMGjUmLRBg0q8oMzYKxhwz9YdTgjX3A3K0JzKXHMKZSjUOwZFFoTO7IuV3DKjzmdGnZx2fuGYUwfK6UZxbfWAtMnSeRvEIDxMW/wfKoX4ybJBBd4CHdG+l5rgHcK3ZfFF4d/zQmnFICPjzTt73uV2kJtWDDI0pNhBEA1eWikM+j8ohoLsPKm2Ec8QP40wH0rB1+FiAAAAAElFTkSuQmCC" alt=""> 10217 reviews</p></div><img data-v-123c0cf8="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABEAAAAgCAYAAAD0S5PyAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAFASURBVHgBpdQ9TsMwFADg9/wY6FJ1ZOwB+pMIDpCRsWwWQshwA05AuUiFQEKwcQPECTAqYu4IEx3p0Lp2+qM0blP/PMmWYytf3ntKArCMXk80zICAYGbil9e3tTr7M+Ncr8EziHPRRMLXwl7W6aYw/Px4d0XYlIFVggLo+2RE30P50+okGSI2S2fOGeU9OSR1pp8vQzMiM0kp/0/S5GWq4BQAj3wzotUiBqLiRShE5Y0QyEJCoK2IL7QT8YEQHEII0ZjM8E1DiXWo4MYJ2QONnZEqiHwQ06N2+/gXEHhxn/kg+U+LgfUtOZdjgFqddCmq3JORE1IBgFJwtbecKkBncPf8OLjHGODpYdBfruOAnYgPsBXxBSwkBNhAQoE1EgOYyN+TGCBH+IXIYoBFJgcwigFM0JeU41Y3RX1jFgKYmAPXydGkVx/tYgAAAABJRU5ErkJggg==" alt="" class="img2"></div>
            <div data-v-123c0cf8="" class="task_box"><p data-v-123c0cf8="">4</p><img data-v-123c0cf8="" src="img/task-img4.1d420c8b.png" alt="" class="img1"><div data-v-123c0cf8=""><span data-v-123c0cf8="">Lab Grown Diamond Accent</span><p data-v-123c0cf8=""><img data-v-123c0cf8="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACcAAAAoCAYAAAB99ePgAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAFjSURBVHgB7Za9UQMxFIQXSBySkokKcAcoJKQDHxVACaIDOsAdQAeU4BJMBzgkM3qcbkYckqxnPfkU3DezY5+lk9arX2BmZqYaT2gUbfVldQkhziHHCr2x5tJTVnunLYSQSk5739XoeXIorb2nDzSCxl9jgzQKkRjWVeT3e0yMQjg1UvG2UppclyibfFsZL4RQekdzAR4KfSJLq0eruwP1F67+lfsc3l+48u/Uy2ejZ5rEt64Bv7FBNdh5erZ6j1UkAxukh6qWDDJZt2rs1AYNjmTdqrHaBg2EMGjUmLRBg0q8oMzYKxhwz9YdTgjX3A3K0JzKXHMKZSjUOwZFFoTO7IuV3DKjzmdGnZx2fuGYUwfK6UZxbfWAtMnSeRvEIDxMW/wfKoX4ybJBBd4CHdG+l5rgHcK3ZfFF4d/zQmnFICPjzTt73uV2kJtWDDI0pNhBEA1eWikM+j8ohoLsPKm2Ec8QP40wH0rB1+FiAAAAAElFTkSuQmCC" alt=""> 10155 reviews</p></div><img data-v-123c0cf8="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABEAAAAgCAYAAAD0S5PyAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAFASURBVHgBpdQ9TsMwFADg9/wY6FJ1ZOwB+pMIDpCRsWwWQshwA05AuUiFQEKwcQPECTAqYu4IEx3p0Lp2+qM0blP/PMmWYytf3ntKArCMXk80zICAYGbil9e3tTr7M+Ncr8EziHPRRMLXwl7W6aYw/Px4d0XYlIFVggLo+2RE30P50+okGSI2S2fOGeU9OSR1pp8vQzMiM0kp/0/S5GWq4BQAj3wzotUiBqLiRShE5Y0QyEJCoK2IL7QT8YEQHEII0ZjM8E1DiXWo4MYJ2QONnZEqiHwQ06N2+/gXEHhxn/kg+U+LgfUtOZdjgFqddCmq3JORE1IBgFJwtbecKkBncPf8OLjHGODpYdBfruOAnYgPsBXxBSwkBNhAQoE1EgOYyN+TGCBH+IXIYoBFJgcwigFM0JeU41Y3RX1jFgKYmAPXydGkVx/tYgAAAABJRU5ErkJggg==" alt="" class="img2"></div>
            <div data-v-123c0cf8="" class="task_box"><p data-v-123c0cf8="">5</p><img data-v-123c0cf8="" src="img/task-img5.ad1105aa.png" alt="" class="img1"><div data-v-123c0cf8=""><span data-v-123c0cf8="">Sapphire Ombre Hlngle Hoop</span><p data-v-123c0cf8=""><img data-v-123c0cf8="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACcAAAAoCAYAAAB99ePgAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAFjSURBVHgB7Za9UQMxFIQXSBySkokKcAcoJKQDHxVACaIDOsAdQAeU4BJMBzgkM3qcbkYckqxnPfkU3DezY5+lk9arX2BmZqYaT2gUbfVldQkhziHHCr2x5tJTVnunLYSQSk5739XoeXIorb2nDzSCxl9jgzQKkRjWVeT3e0yMQjg1UvG2UppclyibfFsZL4RQekdzAR4KfSJLq0eruwP1F67+lfsc3l+48u/Uy2ejZ5rEt64Bv7FBNdh5erZ6j1UkAxukh6qWDDJZt2rs1AYNjmTdqrHaBg2EMGjUmLRBg0q8oMzYKxhwz9YdTgjX3A3K0JzKXHMKZSjUOwZFFoTO7IuV3DKjzmdGnZx2fuGYUwfK6UZxbfWAtMnSeRvEIDxMW/wfKoX4ybJBBd4CHdG+l5rgHcK3ZfFF4d/zQmnFICPjzTt73uV2kJtWDDI0pNhBEA1eWikM+j8ohoLsPKm2Ec8QP40wH0rB1+FiAAAAAElFTkSuQmCC" alt=""> 4189 reviews</p></div><img data-v-123c0cf8="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABEAAAAgCAYAAAD0S5PyAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAFASURBVHgBpdQ9TsMwFADg9/wY6FJ1ZOwB+pMIDpCRsWwWQshwA05AuUiFQEKwcQPECTAqYu4IEx3p0Lp2+qM0blP/PMmWYytf3ntKArCMXk80zICAYGbil9e3tTr7M+Ncr8EziHPRRMLXwl7W6aYw/Px4d0XYlIFVggLo+2RE30P50+okGSI2S2fOGeU9OSR1pp8vQzMiM0kp/0/S5GWq4BQAj3wzotUiBqLiRShE5Y0QyEJCoK2IL7QT8YEQHEII0ZjM8E1DiXWo4MYJ2QONnZEqiHwQ06N2+/gXEHhxn/kg+U+LgfUtOZdjgFqddCmq3JORE1IBgFJwtbecKkBncPf8OLjHGODpYdBfruOAnYgPsBXxBSwkBNhAQoE1EgOYyN+TGCBH+IXIYoBFJgcwigFM0JeU41Y3RX1jFgKYmAPXydGkVx/tYgAAAABJRU5ErkJggg==" alt="" class="img2"></div>
        </div>

        <div data-v-123c0cf8="" style="display: flex; align-items: center; justify-content: space-between; padding: 20px 10px 0px; flex-wrap: wrap;">
            <button data-v-123c0cf8="" id="btnAccDetail" class="button_1 van-button van-button--default van-button--normal">
                <div data-v-123c0cf8="" class="van-button__content">
                    <span data-v-123c0cf8="" class="van-button__text"> Account Details </span>
                </div>
            </button>
            <a href="/records" data-v-123c0cf8="" class="button_1 van-button van-button--default van-button--normal">
                <div data-v-123c0cf8="" class="van-button__content">
                    <span data-v-123c0cf8="" class="van-button__text"> Order Record </span>
                </div>
            </a>
            <button data-v-123c0cf8="" id="btnGrabOrder" class="van-button van-button--default van-button--normal" style="background: rgb(0, 0, 0); border: none; color: rgb(255, 255, 255); width: 100%; height: 50px; margin-top: 20px;">
                <div data-v-123c0cf8="" class="van-button__content">
                    <span data-v-123c0cf8="" class="van-button__text">
                        <span data-v-123c0cf8=""><span id="ordersReceived">0</span>/30</span> Auto Grab 
                    </span>
                </div>
            </button>
        </div>

        <div data-v-123c0cf8="" style="background: rgb(245, 245, 247); margin: 20px; padding: 40px 30px; text-align: center;">
            <img data-v-123c0cf8="" src="img/task-img8.d948a546.png" alt="" style="width: 50%;">
            <p data-v-123c0cf8="" style="font-size: 18px; font-weight: 1000; margin: 20px 0px;">Keep things flexible</p>
            <p data-v-123c0cf8="" style="line-height: 1.2; font-size: 14px; font-weight: bold;">Use reserve now &amp; pay later to secure the activities you dont want to miss without being locked in.</p>
        </div>
        <div data-v-123c0cf8="" class="van-count-down" style="display: none;">00</div>

       <style>
           .sk {
               background: #C00017 !important;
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
</div>

<div style="display:none" id="walletDetails">
    <div class="van-overlay" style="z-index: 2001;"></div>
    <div data-v-123c0cf8="" class="box8 van-popup van-popup--center" style="z-index: 2002;">
        <div data-v-123c0cf8="" style="background: rgb(255, 255, 255); border-radius: 10px; font-weight: bold;">
            <p data-v-123c0cf8="" style="padding: 15px 0px;">Wallet Details</p>
            <div data-v-123c0cf8="" style="position: relative; display: flex; align-items: center; width: 100%;">
                <img data-v-123c0cf8="" src="img/qb-bg.0850d41c.png" alt="" style="width: 100%;">
                <div data-v-123c0cf8="" style="position: absolute; padding: 0px 20px; text-align: left;">
                    <p data-v-123c0cf8="" class="titile">Wallet Balance</p>
                    <p data-v-123c0cf8="" class="number">৳<span id="userBalance">0</span></p>
                </div>
            </div>
            <div data-v-123c0cf8="" style="display: flex; align-items: flex-start; justify-content: space-between; padding: 0px 20px 20px; flex-wrap: wrap;">
                <div data-v-123c0cf8="" class="task_box_1">
                    <p data-v-123c0cf8="" class="titile">Today Profit</p>
                    <p data-v-123c0cf8="" class="number">৳<span id="todayComission">0.00</span></p>
                </div>
                <div data-v-123c0cf8="" class="task_box_1">
                    <p data-v-123c0cf8="" class="titile">On-Hold</p>
                    <p data-v-123c0cf8="" class="number">৳<span id="pendingBalance">0.00</span></p>
                </div>
                <div data-v-123c0cf8="" class="task_box_1">
                    <p data-v-123c0cf8="" class="titile">Insufficient Balance</p>
                    <p data-v-123c0cf8="" class="number activeColor">৳<span id="insufficientBalance">0.00</span></p>
                </div>
                <div data-v-123c0cf8="" class="task_box_1">
                    <p data-v-123c0cf8="" class="titile">Support Funds</p>
                    <p data-v-123c0cf8="" class="number">৳<span id="trailBalance">0</span></p>
                </div>
            </div>
        </div>
        <img id="closeDetails" data-v-123c0cf8="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABICAYAAABV7bNHAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAG8SURBVHgB7dvtbYQwDIBhqxt0k47AJs1msEG72k3gA+ksWTrCBXASO/Yr8ae9S6xH94UQAFEURVEURVF0J0Sc1mNej7/1+AFjVZ1/WxDf+wUjbbPuzD+BVC91tIiUwdmaS57/BWU9Mn9fNCO9Zlsy//4GwY0mPE4d0sErhxL/HEpWkApwEtTIAlI3HDaAWqTuOGwQdUhqcNhAapDU4bDBuiOpxWEDdkNSj0P1QDKDQ7VEModDtUAyi0PVRDKPQ9VAGgaHkkQaDoeSQBoWh7qDNDwOdQXJDQ51BskdDlWChF5xqAIkvzjURaQEnjqJlMBjhUgJOlZ6XaxWKPSY8cLP31Y8M5e5RTqJ4wvpIo4PpAKchIau4IqGJ34hu0PCC6cPbpDwxrnV8EgocOI5LJIEDltrLCRJHLbmGEg1cNjatpFq4rA9bCK1wGF72UJqicP2tIHUA4ftrRupJw6bQSeSBhw2iy4kTThsJh1IGnHYbH2RNOOwGfsgWcChmiPh/v1iKnGoAqQJpML8/WIqcagPSDNItS62WMOhDpD+QSrcv18sgZEySFXuW93eajNKvn8bZX3+KIqiKIqiSFlPdTr50/0TK8MAAAAASUVORK5CYII=" alt="" style="width: 30px; margin-top: 20px;">
    </div>
</div>

<div id="showGrab"></div>

@endsection

@section('script')

    <script>

        $(document).ready(function() {

            let $btnOrder = $('#btnGrabOrder');

            $('#btnAccDetail').on('click', function() {
                $('#walletDetails').show();   
                $('#closeDetails').show();    
            });

        
            $('#closeDetails').on('click', function() {
                $('#walletDetails').hide();  
                $(this).hide();        
            });

            $(document).on('click', '#btnProClose,#btnOrderClose', function () {
                $('#orderPopup').html('');
            });
            
            let grabLoader =`<div class="van-overlay" style="position: fixed;top: 0;left: 0; z-index: 2031; width: 100%;height: 100%;
                                    background-color: rgba(0, 0, 0, .7);display: flex;justify-content: center;align-items: center;">
                                <h3 style=" color: #fff; font-size: 18px; font-weight: bold;  text-align: center; display: flex;
                                    align-items: center; gap: 10px;">

                                        <img src='/img/ctlogoblack.png' alt='Logo' 
                                        style='width: 50px;  height: 50px;
                                            animation: moveSide 1.2s ease-in-out infinite alternate;'>
                                    Grabbing Order...
                                </h3>
                            </div>`;

            $('#btnGrabOrder').on('click', function(e) {
                e.preventDefault();
                $('#showGrab').html(grabLoader);
                const formData = new FormData();
                formData.append('type', 'order');
                $btnOrder.prop('disabled', true);
                orderAjax(formData);
            });

            function orderAjax(formData) {
                $.ajax({
                    url: "{{ route('user.order-add') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                    
                        if (response.status === 'success') {
                            if (response.targetOrderMessage) {
                                $('#orderPopup').html(`<div class="van-overlay" style="z-index: 2011;" ></div>
                                    <div role="dialog" tabindex="0" class="van-dialog" style="z-index: 2012;" aria-labelledby="NOTICE" >
                                        <div class="van-dialog__header" >NOTICE</div>
                                        <div class="van-dialog__content" >
                                            <div class="van-dialog__message van-dialog__message--has-title" >${response.targetOrderMessage}</div>
                                        </div>
                                        <div class="van-hairline--top van-dialog__footer" >
                                            <button id="btnOrderClose" class="van-button van-button--default van-button--large van-dialog__confirm van-hairline--left">
                                                <div class="van-button__content" >
                                                    <span class="van-button__text">YES</span>
                                                </div>
                                            </button>
                                        </div>
                                    </div>`);
                                    resetOrderButton(); 
                            }else if (response.targetMystryImage) {
                                
                                $('#orderPopup').html(`<div class="van-overlay" style="z-index: 2011;" ></div>
                                    <div role="dialog" tabindex="0" class="van-dialog van-giftdialog"  aria-labelledby="NOTICE">
                                        <img src="img/close.c36eed3e.png" alt="Close" id="btnMystryClose" style="height: 22px;width: 22px;position: absolute;
                                            top: 38px;background: white;right: 35px;border-radius: 50%;cursor: pointer;z-index: 1000;">
                                        
                                        <div id="giftbox-body">
                                            <div class="gift-container" onclick="openGift(this)">
                                            <!-- You can add the closed box image here if needed -->
                                            <img src="img/gift/1.png" alt="Closed Box" class="gift-image closed-box">
                                            <img src="img/gift/2.png" alt="Open Box" class="gift-image open-box">
                                            <img src="img/gift/4.png" alt="Money" class="gift-image money">
                                            </div>
                                            <p style="color:white;font-weight:bold">Congratulations! You have got a mystry box!</p>
                                        </div>
                                    </div>`); 
                                
                                window.openGift = function(el) {
                                    el.classList.toggle('open');
                                };
                                resetOrderButton();
                                return;
                            } else {
                                setTimeout(function () {
                                    $('#goldapp').html(response.html); 
                                    resetOrderButton();
                                }, 2000);
                            }
                        } else if (response.status === 'balanceError') {
                            $('#balanceError')
                                .html('<div class="alert alert-danger mb-0">' + response.message + '</div>')
                                .fadeIn();
                        
                            setTimeout(function () {
                                $('#balanceError').fadeOut();
                                resetOrderButton();
                            }, 2000);
                        }else{
                            $('#trailBalance').text(response.trailBalance);
                            $('#orderPopup').html(`<div class="van-overlay" style="z-index: 2011;" ></div>
                                <div role="dialog" tabindex="0" class="van-dialog" style="z-index: 2012;" aria-labelledby="NOTICE" >
                                    <div class="van-dialog__header" >NOTICE</div>
                                    <div class="van-dialog__content" >
                                        <div class="van-dialog__message van-dialog__message--has-title" >${response.message}</div>
                                    </div>
                                    <div class="van-hairline--top van-dialog__footer" >
                                        <button id="btnProClose" class="van-button van-button--default van-button--large van-dialog__confirm van-hairline--left">
                                            <div class="van-button__content" >
                                                <span class="van-button__text">YES</span>
                                            </div>
                                        </button>
                                    </div>
                                </div>`);
                            resetOrderButton();
                        }
                    },
                    error: function () {
                        resetOrderButton();
                    }
                });
            }

            function resetOrderButton() {
                $('#showGrab').html('');
                $btnOrder.prop('disabled', false);
            }

            $(document).on('click', '#btnMystryClose', function () {
                $('#orderPopup').html('');
            });
        });

    </script>

@endsection


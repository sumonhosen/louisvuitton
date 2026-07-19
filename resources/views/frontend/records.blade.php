@extends('layouts.frontend-app')
@section('content')
<style>
   .van-tab {
        position: relative;
        padding-right: 50px;
        cursor: pointer;
    }

    .van-tab__text {
        display: inline-block;
        position: relative;
        padding-bottom: 4px; /* small spacing between text and border */
    }

    .van-tab--active .van-tab__text::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        height: 2px;
        width: 100%;
        background-color: #000;
        transition: width 0.3s ease;
    }
    .vh[data-v-470f03c6]{height:100vh;background:#fff;padding:1.33333rem 0 1.86667rem 0}.recordBox[data-v-470f03c6]{height:100%}.recordBox .flr[data-v-470f03c6]{float:right}.recordBox .fll[data-v-470f03c6]{float:left}.recordBox .color99[data-v-470f03c6]{color:#bfbfbf;font-size:.32rem}.recordBox .psFix[data-v-470f03c6]{position:fixed;width:100%;z-index:3}.recordBox .grabtop[data-v-470f03c6]{text-align:center;color:#000;background:#fff;width:100%;line-height:1.2rem;font-size:.42667rem;font-weight:600;overflow:hidden}.recordBox .grabtop .leftIcon[data-v-470f03c6]{float:left;margin-left:.26667rem;position:absolute}.recordBox .recordTop[data-v-470f03c6]{background:#fff;position:fixed;width:100%;z-index:3;display:none}.recordBox .recordTop ul li[data-v-470f03c6]{height:1.17333rem;line-height:1.17333rem;font-size:.37333rem;color:#999;text-align:center;display:inline-block;width:33%;overflow:hidden;position:relative}.recordBox .recordTop ul li span[data-v-470f03c6]{display:inline-block;height:100%;line-height:1.17333rem}.recordBox .recordTop ul li .activeSpan[data-v-470f03c6]{color:#3256e1;border-bottom:.05333rem solid #3256e1}.recordBox .recordCont[data-v-470f03c6]{height:90%;padding:0 .53333rem;position:relative}.recordBox .recordCont[data-v-470f03c6] .van-icon{font-weight:600;font-size:.53333rem}.recordBox .recordCont .recordCont-box[data-v-470f03c6]{background:#fff;height:100%;overflow:auto;position:relative;border-radius:.26667rem}.recordBox .recordCont .recordList[data-v-470f03c6]{padding-top:1.09333rem}.recordBox .recordCont .recordList ul[data-v-470f03c6]{color:#000}.recordBox .recordCont .recordList ul li[data-v-470f03c6]{border-radius:.26667rem;position:relative;-webkit-box-sizing:border-box;box-sizing:border-box;margin-top:.4rem;padding:.53333rem;overflow:hidden;background:#f9f9f9}.recordBox .recordCont .recordList ul li .name[data-v-470f03c6]{font-weight:600;font-size:.42667rem;padding:.53333rem .8rem .53333rem 0;border-bottom:.02667rem solid #e0e0e0}.recordBox .recordCont .recordList ul li .name span[data-v-470f03c6]{margin-right:.13333rem}.recordBox .recordCont .recordList ul li .name span[data-v-470f03c6]:nth-of-type(2){font-weight:400}.recordBox .recordCont .recordList ul li .listImg[data-v-470f03c6]{vertical-align:top;width:100%;display:-webkit-box;display:-ms-flexbox;display:flex;position:relative}.recordBox .recordCont .recordList ul li .listImg .box1[data-v-470f03c6]{color:red;font-size:.32rem}.recordBox .recordCont .recordList ul li .listImg .van-image[data-v-470f03c6]{width:100%;height:2.66667rem;border-bottom:.10667rem solid #00a494}.recordBox .recordCont .recordList ul li .listImg .van-image-botton[data-v-470f03c6]{border-bottom:.10667rem solid #fdd900}.recordBox .recordCont .recordList ul li .listImg .top-box[data-v-470f03c6]{margin-right:.4rem;font-size:.48rem;display:-webkit-box;display:-ms-flexbox;display:flex;width:5.94667rem;color:#000;font-weight:600}.recordBox .recordCont .recordList ul li .listImg .top-box p[data-v-470f03c6]{-webkit-box-flex:1;-ms-flex:1;flex:1}.recordBox .recordCont .recordList ul li .box10[data-v-470f03c6]{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-orient:vertical;-webkit-box-direction:normal;-ms-flex-direction:column;flex-direction:column;-webkit-box-align:end;-ms-flex-align:end;align-items:end}.recordBox .recordCont .recordList ul li .img-box[data-v-470f03c6]{width:1.86667rem;position:relative}.recordBox .recordCont .recordList ul li .listTop[data-v-470f03c6]{overflow:hidden;padding:.26667rem .53333rem;font-size:.32rem;color:#fff}.recordBox .recordCont .recordList ul li .list-Cont[data-v-470f03c6]{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-sizing:border-box;box-sizing:border-box;padding:.26667rem 0}.recordBox .recordCont .recordList ul li .list-Cont .listDiv2 div[data-v-470f03c6]{margin-top:.4rem;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-align:start;-ms-flex-align:start;align-items:flex-start;-webkit-box-pack:justify;-ms-flex-pack:justify;justify-content:space-between;width:100%;text-align:right;font-size:.37333rem}.recordBox .recordCont .recordList ul li .buyEvaluate[data-v-470f03c6]{margin-left:.4rem;margin-right:.4rem;border-radius:.26667rem}.recordBox .recordCont .recordList ul li .buyEvaluate ul[data-v-470f03c6]{margin:.13333rem 0;-webkit-box-pack:justify;-ms-flex-pack:justify;justify-content:space-between;display:-webkit-box;display:-ms-flexbox;display:flex;-ms-flex-wrap:wrap;flex-wrap:wrap}.recordBox .recordCont .recordList ul li .buyEvaluate ul li[data-v-470f03c6]{margin-top:.21333rem;padding:.05333rem .26667rem;font-size:.32rem;border:.02667rem solid #fff}.recordBox .recordCont .recordList ul li .buyEvaluate ul .active[data-v-470f03c6]{color:#ed9c5d;border:.02667rem solid #ed9c5d}.recordBox .recordCont .recordList ul li .scrwwcjt[data-v-470f03c6]{padding-top:.66667rem;overflow:hidden}.recordBox .recordCont .recordList ul li .scrwwcjt .buts[data-v-470f03c6]{background-color:#07ca01;color:#fff;width:100%;border-radius:.13333rem}.recordBox .recordCont .recordList ul li .beizhu[data-v-470f03c6]{border-top:.02667rem solid #f5f5f5;margin-top:.37333rem;padding-top:.37333rem;font-size:.32rem;line-height:.48rem}.recordBox .recordCont .recordList ul li .beizhu span[data-v-470f03c6]:first-child{color:#999}.recordBox .recordCont .recordList ul li .beizhu span[data-v-470f03c6]:nth-child(2){color:#666}.recordBox .recordCont .recordList ul li .beizhu span[data-v-470f03c6]:nth-child(3){position:absolute;color:#fd1e42;font-weight:700;font-size:.4rem;right:.26667rem}.recordBox .recordCont .recordList ul li .list-money[data-v-470f03c6]{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:justify;-ms-flex-pack:justify;justify-content:space-between;font-size:.4rem;color:#333;margin-top:.53333rem}.recordBox .recordCont .recordList ul li .list-money[data-v-470f03c6]:nth-child(2n){margin-top:.26667rem;margin-bottom:.26667rem}.recordBox .recordCont .recordList ul li .list-money:nth-child(2n) p[data-v-470f03c6]:nth-child(2){color:#ff9e00}.recordBox .recordCont .recordList ul li .listCont[data-v-470f03c6]{overflow:hidden;margin-top:.4rem;font-size:.32rem;color:#333;line-height:1.3;position:relative}.recordBox .recordCont .recordList ul li .listCont .listImg[data-v-470f03c6]{display:inline-block;vertical-align:top;width:100%;height:1.86667rem;min-height:1.86667rem;margin-right:.32rem;border:.02667rem solid #e5e5e5;border-radius:.10667rem;overflow:hidden}.recordBox .recordCont .recordList ul li .listCont .listImg img[data-v-470f03c6]{width:100%;height:100%}.recordBox .recordCont .recordList ul li .listCont .listName[data-v-470f03c6]{width:67%;min-width:2.66667rem;position:absolute;left:2.13333rem;display:-webkit-box;-webkit-line-clamp:2;overflow:hidden;text-overflow:ellipsis;-webkit-box-orient:vertical;color:#333;font-size:.32rem}.recordBox .recordCont .recordList ul li .listCont .listMony[data-v-470f03c6]{position:absolute;bottom:0;left:2.13333rem;color:#f25223;font-size:.37333rem;margin-top:.16rem}.recordBox .recordCont .recordList ul li .list-btn[data-v-470f03c6]{position:relative;margin-top:1.06667rem}.recordBox .recordCont .recordList ul li .backMoneyBtn[data-v-470f03c6]{background-color:#fff;border:.02667rem solid #3256e1;color:#3256e1}.recordBox .recordCont .recordList ul li .dispose[data-v-470f03c6],.recordBox .recordCont .recordList ul li .thaw[data-v-470f03c6]{border:none;background-color:#000;color:#fff;min-width:1.6rem}.recordBox .recordCont .recordList ul .huise .listMony[data-v-470f03c6]{color:#999}.harder-title[data-v-470f03c6]{color:#fff;font-size:.53333rem;font-weight:700;padding:1.06667rem .53333rem .13333rem .53333rem}.buyerDiv[data-v-470f03c6]{pointer-events:none}[data-v-470f03c6] .van-tab{color:#000}[data-v-470f03c6] [class*=van-hairline]:after{border:none}[data-v-470f03c6] .van-tabs__line{width:.8rem!important;bottom:.53333rem}[data-v-470f03c6] .van-tab__text{font-size:.34667rem;line-height:.48rem;font-weight:700}[data-v-470f03c6] .van-tab--active{color:#000!important}[data-v-470f03c6] .van-icon-arrow-left{display:none}[data-v-470f03c6] .van-nav-bar__title{color:#fff}[data-v-470f03c6] 
    .van-tabs__wrap{height:1.22667rem;position:fixed;width:90%;z-index:100;background:#fff;max-width:9.86667rem}[data-v-470f03c6] .van-tabs__nav--line{padding-bottom:.48rem}
</style>
<div data-v-470f03c6="" class="vh">
    <div data-v-ab94d572="" data-v-470f03c6="" style="position: fixed; z-index: 5; top: 0px; width: 100%; max-width: 450px;">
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
    <a href="/task" data-v-470f03c6="" class="title_text">Home
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"></path>
        </svg>Go Shopping 
         <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"></path>
        </svg>Details 
    </a>
    <div data-v-470f03c6="" class="recordBox" style="margin-top:10px">
        <div data-v-470f03c6="" class="recordCont">
            <div data-v-470f03c6="" class="recordCont-box">
                <div data-v-470f03c6="" class="van-tabs van-tabs--line">
                    <div class="van-tabs__wrap">
                        <div role="tablist" class="van-tabs__nav van-tabs__nav--line" style="display:flex;border-color: rgb(0, 0, 0); background: rgb(255, 255, 255);">
                            <div role="tab" aria-selected="true" class="van-tab van-tab--active"  data-target="#allTab" style="padding-right:50px;">
                                <span class="van-tab__text van-tab__text--ellipsis">All</span>
                            </div>
                            <div role="tab" class="van-tab" data-target="#processTab" style="color: rgb(0, 0, 0);padding-right:50px;">
                                <span class="van-tab__text van-tab__text--ellipsis">Processing</span>
                            </div>
                            <div role="tab" class="van-tab" style="color: rgb(0, 0, 0);"  data-target="#completeTab">
                                <span class="van-tab__text van-tab__text--ellipsis">Completed</span>
                            </div>
                        </div>
                    </div>

                    <div class="van-tabs__content">
                        <div data-v-470f03c6="" role="tabpanel" class="van-tab__pane van-tab--active" id="allTab" style="display:block;">
                            <div data-v-470f03c6="" class="recordList">
                                <div data-v-470f03c6="" role="feed" class="van-list" sticky="">
                                    <div data-v-470f03c6="" class="van-row">
                                        <ul data-v-470f03c6="">
                                            @if($processOrder)
                                                <li data-v-470f03c6="" class="">
                                                    <img data-v-470f03c6="" src="img/gj-icon.7c7ffbd2.png" alt="" style="width: 70px; position: absolute; top: 0px; right: 0px;">
                                                    <div data-v-470f03c6="" style="display: flex; align-items: flex-start; flex-wrap: wrap; font-size: 20px;">
                                                      
                                                      
                                                        @if($processOrder->giftType)
                                                          <p data-v-470f03c6="">Golden {{ $processOrder->giftType === '4DxMystryGift' ? 'Momentum' : 'Surge' }}  Order</p>
                                                            <p data-v-470f03c6="" style="color: rgb(12, 166, 1); margin-left: 20px;">
                                                                {{
                                                                    $processOrder->giftType === '7xProfit'
                                                                        ? '8xcommission'
                                                                        : ($processOrder->giftType === '4DxMystryGift'
                                                                            ? '40xcommission'
                                                                            : '')
                                                                }}
                                                            </p>
                                                        @else
                                                              <p data-v-470f03c6="">Normal</p>
                                                        @endif
                                                        
                                                    </div>
                                                    <div data-v-470f03c6="" class="name">
                                                        <span data-v-470f03c6="">Gold Classic Thin Grain Ring</span>
                                                    </div>
                                                    <div data-v-470f03c6="" class="list-Cont">
                                                        <div data-v-470f03c6="" class="listDiv2 van-ellipsis">
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6="">Product Code: </p>
                                                                <span data-v-470f03c6="">{{$processOrder->product->product_id??''}}</span>
                                                            </div>
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6=""> Order time: </p>
                                                                <span data-v-470f03c6="">  {{$processOrder->created_at??''}} </span>
                                                            </div>
                                                            <div data-v-470f03c6="" style="display:none">
                                                                <p data-v-470f03c6="">Description：</p>
                                                                <span data-v-470f03c6="">A timeless piece with delicate grain tex...</span>
                                                            </div>
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6="">Price：</p>
                                                                <span data-v-470f03c6="">৳{{$processOrder->price}} X1 </span>
                                                            </div>
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6="">Total Price：</p>
                                                                <span data-v-470f03c6=""> ৳{{$processOrder->price+$processOrder->comission}} </span>
                                                            </div>
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6="">Profit Rate：</p>
                                                                <span data-v-470f03c6="">৳{{$processOrder->comission}}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <p data-v-470f03c6="" class="scrwwcjt">
                                                        <a href="/product-detail">
                                                            <button data-v-470f03c6=""  class="btnContinue buts status_1 van-button van-button--info van-button--normal" style="background: rgb(0, 0, 0);">
                                                                <div data-v-470f03c6="" class="van-button__content">
                                                                    <span data-v-470f03c6="" class="van-button__text">Continue</span>
                                                                </div>
                                                            </button> 
                                                        </a>
                                                    </p><!----><!---->
                                                </li>
                                            @endif
                                           
                                            @foreach($orders as $order)
                                                <li data-v-470f03c6="" class="">
                                                    <img data-v-470f03c6="" src="img/pt-icon.7e57753b.png" alt="" style="width: 70px; position: absolute; top: 0px; right: 0px;">
                                                    <div data-v-470f03c6="" style="display: flex; align-items: flex-start; flex-wrap: wrap; font-size: 20px;">
                                         
                                                        @if($order->giftType)
                                                            <p data-v-470f03c6="">Golden {{ $order->giftType === '4DxMystryGift' ? 'Momentum' : 'Surge' }}  Order</p>
                                                            <p data-v-470f03c6="" style="color: rgb(12, 166, 1); margin-left: 20px;">
                                                                {{
                                                                    $order->giftType === '7xProfit'
                                                                        ? '8xcommission'
                                                                        : ($order->giftType === '4DxMystryGift'
                                                                            ? '40xcommission'
                                                                            : '')
                                                                }}
                                                            </p>
                                                        @else
                                                              <p data-v-470f03c6="">Normal</p>
                                                        @endif
                                                        
                                                    </div>
                                                    <div data-v-470f03c6="" class="name">
                                                        <span data-v-470f03c6="">{{ $order->name}}</span>
                                                    </div>
                                                    <div data-v-470f03c6="" class="list-Cont">
                                                        <div data-v-470f03c6="" class="listDiv2 van-ellipsis">
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6="">Product Code: </p>
                                                                <span data-v-470f03c6="">{{ $order->product->product_id??''}}</span>
                                                            </div>
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6=""> Order time: </p>
                                                                <span data-v-470f03c6=""> {{$order->created_at}} </span>
                                                            </div>
                                                            <div data-v-470f03c6="" style="display:none">
                                                                <p data-v-470f03c6="">Description：</p>
                                                                <span data-v-470f03c6="">This is a pair of golden ginkgo leaf-sha...</span>
                                                            </div>
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6="">Price：</p>
                                                                <span data-v-470f03c6="">৳{{$order->price}} X1 </span>
                                                            </div>
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6="">Total Price：</p>
                                                                <span data-v-470f03c6=""> ৳{{($order->price+$order->comission)}} </span>
                                                            </div>
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6="">Profit Rate：</p>
                                                                <span data-v-470f03c6="">৳{{$order->comission}}</span>
                                                            </div>
                                                        </div>
                                                    </div><!---->
                                                    <p data-v-470f03c6="" class="scrwwcjt">
                                                        <button data-v-470f03c6="" class="buts van-button van-button--info van-button--normal">
                                                            <div data-v-470f03c6="" class="van-button__content"><span data-v-470f03c6="" class="van-button__text">Completed</span></div>
                                                        </button>
                                                    </p><!---->
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div data-v-470f03c6="" role="tabpanel" class="van-tab__pane" id="processTab" style="display:none;">
                            <div data-v-470f03c6="" class="recordList">
                                <div data-v-470f03c6="" role="feed" class="van-list" sticky="" aria-busy="true">
                                    <div data-v-470f03c6="" class="van-row">
                                        <ul data-v-470f03c6="">
                                            @if($processOrder)
                                                <li data-v-470f03c6="" class="">
                                                    <img data-v-470f03c6="" src="img/gj-icon.7c7ffbd2.png" alt="" style="width: 70px; position: absolute; top: 0px; right: 0px;">
                                                    <div data-v-470f03c6="" style="display: flex; align-items: flex-start; flex-wrap: wrap; font-size: 20px;">
                                                        
                                                        
                                                        @if($processOrder->giftType)
                                                            <p data-v-470f03c6="">Golden {{ $processOrder->giftType === '4DxMystryGift' ? 'Momentum' : 'Surge' }}  Order</p>
                                                            <p data-v-470f03c6="" style="color: rgb(12, 166, 1); margin-left: 20px;">
                                                                {{
                                                                    $processOrder->giftType === '7xProfit'
                                                                        ? '8xcommission'
                                                                        : ($processOrder->giftType === '4DxMystryGift'
                                                                            ? '40xcommission'
                                                                            : '')
                                                                }}
                                                            </p>
                                                        @else
                                                              <p data-v-470f03c6="">Normal</p>
                                                        @endif
                                  
                                                    </div>
                                                    <div data-v-470f03c6="" class="name">
                                                        <span data-v-470f03c6="">{{$processOrder->name}}</span>
                                                    </div>
                                                    <div data-v-470f03c6="" class="list-Cont">
                                                        <div data-v-470f03c6="" class="listDiv2 van-ellipsis">
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6="">Product Code: </p>
                                                                
                                                                <span data-v-470f03c6="">{{$processOrder->product->product_id??''}}</span>
                                                            </div>
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6=""> Order time: </p>
                                                                <span data-v-470f03c6=""> {{$processOrder->created_at}} </span>
                                                            </div>
                                                            <div data-v-470f03c6="" style="display:none">
                                                                <p data-v-470f03c6="">Description：</p>
                                                                <span data-v-470f03c6="">A timeless piece with delicate grain tex...</span>
                                                            </div>
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6="">Price：</p>
                                                                <span data-v-470f03c6="">৳{{$processOrder->price??''}} X1 </span>
                                                            </div>
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6="">Total Price：</p>
                                                                <span data-v-470f03c6=""> ৳{{$processOrder->price+$processOrder->comission}} </span>
                                                            </div>
                                                            <div data-v-470f03c6="">
                                                                <p data-v-470f03c6="">Profit Rate：</p>
                                                                <span data-v-470f03c6="">৳{{$processOrder->comission}}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <p data-v-470f03c6="" class="scrwwcjt">
                                                        <button data-v-470f03c6=""  class="btnContinue buts status_1 van-button van-button--info van-button--normal" style="background: rgb(0, 0, 0);">
                                                            <div data-v-470f03c6="" class="van-button__content">
                                                                <span data-v-470f03c6="" class="van-button__text">Continue</span>
                                                            </div>
                                                        </button>
                                                    </p><!----><!---->
                                                    
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                    <div class="van-list__finished-text">No More</div>
                                    <div class="van-list__placeholder"></div>
                                </div>
                            </div>
                        </div>

                        <div data-v-470f03c6="" role="tabpanel" class="van-tab__pane" id="completeTab" style="display:none;">
                            
                            <div data-v-470f03c6="" class="recordList">
                                <div data-v-470f03c6="" role="feed" class="van-list" sticky="">
                                    <div data-v-470f03c6="" class="van-row">
                                        <ul data-v-470f03c6="">
                                        
                               
                                        @foreach($orders as $order)
                                            <li data-v-470f03c6="" class="">
                                                <img data-v-470f03c6="" src="img/pt-icon.7e57753b.png" alt="" style="width: 70px; position: absolute; top: 0px; right: 0px;">
                                                <div data-v-470f03c6="" style="display: flex; align-items: flex-start; flex-wrap: wrap; font-size: 20px;">
                                                    
                                                    
                                                    @if($order->giftType)
                                                        <p data-v-470f03c6="">Golden {{ $processOrder->giftType === '4DxMystryGift' ? 'Momentum' : 'Surge' }}  Order</p>
                                                        <p data-v-470f03c6="" style="color: rgb(12, 166, 1); margin-left: 20px;">
                                                            {{
                                                                $order->giftType === '7xProfit'
                                                                    ? '8xcommission'
                                                                    : ($order->giftType === '4DxMystryGift'
                                                                        ? '40xcommission'
                                                                        : '')
                                                            }}
                                                        </p>
                                                    @else
                                                          <p data-v-470f03c6="">Normal</p>
                                                    @endif
                                                    
                                                    
                                                </div>
                                                <div data-v-470f03c6="" class="name">
                                                    <span data-v-470f03c6="">{{ $order->name}}</span>
                                                </div>
                                                <div data-v-470f03c6="" class="list-Cont">
                                                    <div data-v-470f03c6="" class="listDiv2 van-ellipsis">
                                                        <div data-v-470f03c6="">
                                                            <p data-v-470f03c6="">Product Code: </p>
                                                            <span data-v-470f03c6="">{{ $order->product->product_id??''}}</span>
                                                        </div>
                                                        <div data-v-470f03c6="">
                                                            <p data-v-470f03c6=""> Order time: </p>
                                                            <span data-v-470f03c6=""> {{$order->created_at}} </span>
                                                        </div>
                                                        <div data-v-470f03c6="" style="display:none">
                                                            <p data-v-470f03c6="">Description：</p>
                                                            <span data-v-470f03c6="">This is a pair of golden ginkgo leaf-sha...</span>
                                                        </div>
                                                        <div data-v-470f03c6="">
                                                            <p data-v-470f03c6="">Price：</p>
                                                            <span data-v-470f03c6="">৳{{$order->price}} X1 </span>
                                                        </div>
                                                        <div data-v-470f03c6="">
                                                            <p data-v-470f03c6="">Total Price：</p>
                                                            <span data-v-470f03c6=""> ৳{{($order->price+$order->comission)}} </span>
                                                        </div>
                                                        <div data-v-470f03c6="">
                                                            <p data-v-470f03c6="">Profit Rate：</p>
                                                            <span data-v-470f03c6="">৳{{$order->comission}}</span>
                                                        </div>
                                                    </div>
                                                </div><!---->
                                                <p data-v-470f03c6="" class="scrwwcjt">
                                                    <button data-v-470f03c6="" class="buts van-button van-button--info van-button--normal">
                                                        <div data-v-470f03c6="" class="van-button__content"><span data-v-470f03c6="" class="van-button__text">Completed</span></div>
                                                    </button>
                                                </p><!---->
                                            </li>
                                        @endforeach
                                        </ul>
                                    </div>
                                </div>    
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-logo"><img src="/img/ctlogo.png" height="65px"></div>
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
                $('.van-tab').removeClass('van-tab--active').attr('aria-selected', 'false');
                $(this).addClass('van-tab--active').attr('aria-selected', 'true');
                $('.van-tab__pane').hide();
                const target = $(this).data('target');
                $(target).fadeIn(150);
            });
        });

        const loading = `
            <span class="loading">
                <span style="background-color: #fff;"></span>
                <span style="background-color: #fff;"></span>
                <span style="background-color: #fff;"></span>
            </span>`;

        $(document).on('click', '.btnContinue', function (e) {
            e.preventDefault();

            $(this).find('.van-button__text').html(loading);
            $(this).prop('disabled', true);
            const formData = new FormData();
            formData.append('type', 'order');

            $.ajax({
                url: "{{ route('user.order-add') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    $('#goldapp').html(response.html); 
                }
            });
        });


    </script>
@endsection
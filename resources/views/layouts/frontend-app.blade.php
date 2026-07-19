@include('layouts.header')
<style>

    .font1[data-v-4b5885ea]{
        padding:.36667rem 0 .3333rem 0 !important;
    }
    .van-toast{position:fixed;top:50%;left:50%;display:-webkit-box;display:-webkit-flex;display:flex;-webkit-box-orient:vertical;-webkit-box-direction:normal;-webkit-flex-direction:column;flex-direction:column;-webkit-box-align:center;-webkit-align-items:center;align-items:center;-webkit-box-pack:center;-webkit-justify-content:center;justify-content:center;box-sizing:content-box;width:2.4rem;max-width:70%;min-height:2.4rem;padding:.42667rem;color:#fff;font-size:.37333rem;line-height:.53333rem;white-space:pre-wrap;text-align:center;word-break:break-all;background-color:rgba(50,50,51,.88);border-radius:.10667rem;-webkit-transform:translate3d(-50%,-50%,0);transform:translate3d(-50%,-50%,0)}.van-toast--unclickable{overflow:hidden}.van-toast--unclickable *{pointer-events:none}.van-toast--html,.van-toast--text{width:-webkit-fit-content;width:fit-content;min-width:2.56rem;min-height:0;padding:.21333rem .32rem}.van-toast--html .van-toast__text,.van-toast--text .van-toast__text{margin-top:0}.van-toast--top{top:1.33333rem}.van-toast--bottom{top:auto;bottom:1.33333rem}.van-toast__icon{font-size:1.06667rem}.van-toast__loading{padding:.10667rem;color:#fff}.van-toast__text{margin-top:.21333rem}
    
    .van-dialog{position:fixed;top:45%;left:50%;width:8.53333rem;overflow:hidden;font-size:.42667rem;background-color:#fff;border-radius:.42667rem;-webkit-transform:translate3d(-50%,-50%,0);transform:translate3d(-50%,-50%,0);-webkit-backface-visibility:hidden;backface-visibility:hidden;-webkit-transition:.3s;transition:.3s;-webkit-transition-property:opacity,-webkit-transform;transition-property:opacity,-webkit-transform;transition-property:transform,opacity;transition-property:transform,opacity,-webkit-transform}@media (max-width:321px){.van-dialog{width:90%}}.van-dialog__header{padding-top:.64rem;font-weight:500;line-height:.64rem;text-align:center}.van-dialog__header--isolated{padding:.64rem 0}.van-dialog__content--isolated{display:-webkit-box;display:-webkit-flex;display:flex;-webkit-box-align:center;-webkit-align-items:center;align-items:center;min-height:2.77333rem}.van-dialog__message{-webkit-box-flex:1;-webkit-flex:1;flex:1;max-height:60vh;padding:.69333rem .64rem;overflow-y:auto;font-size:.37333rem;line-height:.53333rem;white-space:pre-wrap;text-align:center;word-wrap:break-word;-webkit-overflow-scrolling:touch}.van-dialog__message--has-title{padding-top:.32rem;color:#7d7e80}.van-dialog__message--left{text-align:left}.van-dialog__message--right{text-align:right}.van-dialog__footer{display:-webkit-box;display:-webkit-flex;display:flex;overflow:hidden;-webkit-user-select:none;user-select:none}.van-dialog__cancel,.van-dialog__confirm{-webkit-box-flex:1;-webkit-flex:1;flex:1;height:1.28rem;margin:0;border:0}.van-dialog__confirm,.van-dialog__confirm:active{color:#309c68}.van-dialog--round-button .van-dialog__footer{position:relative;height:auto;padding:.21333rem .64rem .42667rem}.van-dialog--round-button .van-dialog__message{padding-bottom:.42667rem;color:#000}.van-dialog--round-button .van-dialog__cancel,.van-dialog--round-button .van-dialog__confirm{height:.96rem}.van-dialog--round-button .van-dialog__confirm{color:#fff}.van-dialog-bounce-enter{-webkit-transform:translate3d(-50%,-50%,0) scale(.7);transform:translate3d(-50%,-50%,0) scale(.7);opacity:0}.van-dialog-bounce-leave-active{-webkit-transform:translate3d(-50%,-50%,0) scale(.9);transform:translate3d(-50%,-50%,0) scale(.9);opacity:0}
</style>
    <body style="font-size: 12px;">

        <noscript> 
            <strong>
                We're sorry but maizuo-h6 doesn't work properly without JavaScript enabled. Please enable it to continue.
            </strong>
        </noscript>

        <div class="van-overlay" id="popOverlay" style="z-index: 2027;display:none"></div>
        <div data-v-ab94d572="" class="Mine van-popup van-popup--left" id="popupSidebar" style="z-index: 2028;">
            <div data-v-ab94d572="">
                <div data-v-37edc87c="" data-v-ab94d572="" class="mine-box">
                    <div data-v-37edc87c="" style="display: flex; align-items: center; justify-content: space-between; height: 50px; box-shadow: rgba(0, 0, 0, 0.1) 0px 0px 5px 1px; padding: 0px 20px;">
                        <div data-v-37edc87c="" style="display: flex; align-items: center;">
                            <img data-v-37edc87c="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABICAYAAABV7bNHAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAACVSURBVHgB7dixDYMwEIbRP5kgmRhvQDJCJkw2ICDkDlO4QvCedJUrX3HFlwAAAHA0wzzfeaaTzvK3MZ3GJNNFprSWcEvbst1HruE3z3Pr4R527S3onev4pNMr5z/SJQAAAABUQ0T7JtE+on0l2vcS7VeifdpHugQAAACAaoho3yTaR7SvRPteov1KtE/7SJcAAABwKH+2vw6NREt6DQAAAABJRU5ErkJggg=="  alt="" style="width: 25px;">
                            <img data-v-37edc87c="" src="/img/ctlogoblack.png" alt="" style="width:140px;height:45px; margin-left: 15px;">
                        </div>
                        <div data-v-37edc87c="" style="display: flex; align-items: center;">
                            <img data-v-37edc87c="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABJCAYAAACesWDiAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAP7SURBVHgB7ZuBcdswDEV/ex3AGxQbNN2AI2QDsxPEncDqBGknkDdIN2A2SDeQO4HTCVKptu4clQBBkZblmO8Od4lNQCQEgiQsAYVCoVAoFAqFwowh5WcXiW3loZWmlZeZSNcXd+jb2bjBvJwiOYswMZ1zdpi/c3rZHfo8CYTLiBxfJC0wATWAlwsVh0jeIY67Vr57Pt+28qOVX9DZuGVsfDn8vW7FeNo8tvINYehggzzffYV/DMkQ+DtDGWzYo3Y3QjsDHZyNk+WjhrlgpTfB2qg9bSuk55JVBhsq7pE+p+/Ad5Y87RfgHXoPPS6DDRGLuIH56Npx2wIr6BmkTzUSrn2LRAj8XbTQU0M/tYZ8Z3SfoOcWfD4iJOAYwzGrgE3snDTVKujhHO0wkjX4qaWFwA9uFWHHID0CFpn68g8CP/cpwk6N9OnR84D0CJCOSEZrJJenLfI4+bhfuwz9Sl76ubuuSag9hDx5Ywg3uNhk6xg7waWfwHuXoOdesJMKN7iYqSbNkldR9GGgaBiDz9gnbS2W+XyLuEiMwWCfp56V7bfw3/RuS7Dp/xk6yKfQcYM85xeD05K88cPAB++lL6+Uj8f/DB2kDc+3zB/pSwN+ab4WeZVKfAUzBz5XPCLMAv58tT1IDlKvYZjPu4LfZwSQilWaEgGnH7MMh6iZaxiF7hr8+AhKrGBkrdB3UOwxRkIYv8eSnBN9HqsEY8uArmH0KqRjGds2oLcEP54KI+FKBJq67o7RS42iBvHRIx1Skwv4DnxIk6BXMXopmznD2KwFHQJ/rBhTVfgP6dzSgI+IBfIna67kQUx7wri+R0MYdxe4ARmM60Osw58wLvpHIc3jmtExyDfva8QlZ66ikFyHluCK352sGR2HPMm6gT8SfKyFfuY40IqshIuvItrnqE5aT9s7oX8VJqISOmEGbblSacwK4qBLzgYzcE7PBvo5zu2nDMJwR5d60I7A58gNzkAXGdpVwiB+BeqpEXYuQV5ls/4OHwNB3zHHtFsE7HM3oCe0TyOcGQIf2scRwq2AlWDbIpycub3WLJzToymRcMl6J9j1RcZx9KyF6+aooWfFgu/s+tCmQjif9BjIyVlyTnTpYioq8J1eIu58Jp27lsJ1KsycUInEITwlCLwjpemcXLqYCs4JnZMswne+Fto00EfhbAktvZzz+iU/VrfBGfc6YyHEP3DeJVcbqdPggn/wjH1lwYGfnlzUES4cg7iIiJGTly6mQiqRjJUKb4wKxTlBNkh3zgZvGKlEopEsP9PMHcK4980aXNHzS4Q4J12Vc3q0e6RJX6ecGwQ5khzO7JzYNw5PhcF+0/cJ+8cAf7fyE7oHtgqFQqFQKBTG8Be7rhyTHOSdsAAAAABJRU5ErkJggg==" alt="" style="width: 25px;">
                            <img data-v-37edc87c="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABJCAYAAACesWDiAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAR2SURBVHgB7ZyNcdNAEIUfDAWYClgqIFSAqIBQQUQFCRVYVJBQgU0FTgd2B4QKrFSAqQBu56QZcd7T/eikkxN/MzsTK5IsPe3b+9ElwJkzZ87k4wXyslBxqYJUvDF+96jioYkazwgW5UbFVsVfz+B9S2ghnyyFipWK3/AXRopVc64nAalYYrgoUuyhxSKcGDEWam+4GyHH/sQJWLBAmIV4v21z3EI436L53RphYvE1XGImEMItxKJwhi0Cvof3LRGWlXtktCAh7GJZwAppiiupuEOYDScVitPXJ2O6FhqLAv4W5Ou5wchceVxIjIWGEmLBJUbiAm4LXSA/BLcFkxdxsnwhC1NivpSwX3fSDL+F3EoQ5g9BFmmFRBDkNCWcDgS5YXFm0Uu4KYRt33BaI+xaxXdhe5JWbYtj/xJOD84WM4u2SIB50nukp22mK+inWmAc1jh+2IMxfVshHQR734UL6xJpuUFEHXIxlkC+PfKUrWUpnP9N3wE+RXoMCLqZ9Xl6vO8GmcglENsqJLW5h14hAzkEKnBsmYOKzypeq3gL3Y0wuUYGcggkjYNYHG4dWagaOlvMfgtn3ORjvRwCmUWRX+vshP2k7sSzEMiXg+e2Uckh0KPxmbOChP2uhG3PQiDJOtyqtfbhWsMF2Rwn1ZCtOCqvMD076Julzjb+mV/dtBkidQF+IAO5atAXy/YFZHFq6FnCyckl0A5yX0eiVvERGeoPk7MVq6BvvO7ZZ63iPTLOPeWoQV120D3nognuI/2BFmSNTFnTJbdALTtkaKF8mItATLdAHzCD7GFyCtTOIn6C7gOZrRcLxMMQbt53mPEceOoJMxaCZwpD1wzdYvjsX4nACTMfUgpECF/7k3J2scSMZxQJekhBiIcQPtk2iClr0BKyOFxreHz2C/8PNT5AXlzF52C72Xrjk5PCYgTZMhX6s2HR7CMdG5NFJWZqMWmi6yv0zfc154dmH2lYUiCcYFF9BDJvIKbqSxe2gz/3SAMJ2x77DvARqDY+x0x71sK2FfwKNkFeiRHTkXxnfH5AAniawfRtjEhSv4eb7VvL+QrY+0t7hEMYaQlMgTSF+gZ+/Zy9x34lwpHWOF0iEeZTjF3hUSG+kzi0FTWFj8lCKxWOL3SLODiTYv40Ycgq1RXSCG1FWlvDsUQcBD3fs4efMBXie89LpB+yiNhqSKxILUVzbm4MVk3cNdtiGoMu/HZEuubYTHSysXwh3xRhPnC2SbYaUhq8v9hmC94+9ImngK+h7xoJI0Porx1DLTcEtpStAZhEnBbOpDXsIm0wreX6LNXaarIpki59nb+pLNdnqVELsi+EfJa7Rv8DKjATprbcAvYWNaulXLgsV2A4s7eUC8J4lnNZag7dDC9clmMLEPxxWWqDmVrKhWuKY4X+p17A/Q5tVEtN8b87CO6M4dnBh87P1ERfVtTQq2OTzArmhm9UmpmMjZO1lIsSw96sTvKXy7khhAs1dE4omilqUB9coAvot6jm8pca+m2rbaH5mTNnzjx5/gG7TSny6nFjlgAAAABJRU5ErkJggg==" alt="" style="width: 25px; margin-left: 15px;">
                            <img id="popupCloseIcon" data-v-37edc87c="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEgAAABICAYAAABV7bNHAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAGhSURBVHgB7dvLbcMwEEXRi1SUEtSJX2dOB06HibV4m8R/U+IMOReYnWEODiRBG0FVVVVVVVVVvdlynuN5Tuf5JF8LG+6//uHPnzmQp3XXv/svNOx04YAsSJdw1jnSsK8rh0RHuoazzjcNW24cFBXpFs46zZ9DIg/SPRyxUSI+UjccJ+IidcdxIh5SGBwn4iCFw3GiP1JYHCf6IYXHcWJ/pDQ4TuyHlA7Hie2R0uI4sR1Sehwn2iMNg+NEO6ThcJx4H2lYHCdeRxoex4nnkabBceJxpOlwnLiPNC2OE7cBpsZxonDuJgrnbiI4zgd9+2n0myE78PgtdmCynsGZDukVnGmQHnkJFJMiPYLjxGRIz+A4MQnSKzhODI70Do4TgyK1wHFiMKSWOE4MgrQFjhPJkbbEcSIp0h44TiRD2hPHiSRIPXCcCI7UE8eJoEgRcJwIhhQJx4kgSBFxnOiMFBnHiU5IGXCc2Bnpkzw4TtzeeaFhJ3LhOHF97yMN+yIfjhOXd9/8ezGRJ/F//02+W11vtfXSXMhX9v2rqqqqqqqqSP0COHDuXTn/A2cAAAAASUVORK5CYII=" alt="" style="width: 25px; margin-left: 15px;">
                        </div>
                    </div>

                    <div data-v-37edc87c="" style="padding: 0px 20px; text-align: center; margin-top: 60px;">
                        <img data-v-37edc87c="" src="img/tx11.b82fb361.png" alt="" style="width: 24%;">

                        @php
                            $mobile = auth()->user()->mobileNumber??'';
                        
                            $maskedMobile = substr($mobile, 0, 3) . str_repeat('*', 3) . substr($mobile, -3);
                        @endphp
                        
                        <p data-v-37edc87c="" style="font-size: 25px; font-weight: bold; margin-top: 10px;">
                            {{$maskedMobile}}
                        </p>
                        <p data-v-37edc87c="" style="font-size: 14px; margin-top: 10px;">UID:{{auth()->user()->uaccid??''}} </p>

                        <a href="/customer-service" data-v-37edc87c="" class="van-button van-button--default van-button--normal" style="width: 100%; background: rgb(0, 0, 0); color: rgb(255, 255, 255); margin-top: 20px; border-radius: 5px; height: 50px;">
                            <div data-v-37edc87c="" class="van-button__content">
                                <span data-v-37edc87c="" class="van-button__text"> Funds In Flow </span>
                            </div>
                        </a>
                        <div data-v-37edc87c="" class="my_box">
                            <div data-v-37edc87c="">
                                <a href="/withdraw">
                                    <img data-v-37edc87c="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEQAAABDCAYAAAAlFqMKAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAG3SURBVHgB7dvLTcNAGATg4XGHDrJUQDrAdMCRY0pIKkjoADqgA0QFCR1QQo7cgApgV7ZkZ+S11o5J/Jv5pF+xnIeyY+/6DYiISG/OME7OV+br3teXr4/UL57ANudrWrxeV6Yv6XO3vjZIcA4bQgOnRTU1POYORgMJDXQoGx6mM6Q3POYi9YPHDKS6xB3KpX5UhwjEYbefZxhAw2P6DMQhbYAbtC6BVAe4SWXaVMNjUgNZomy4w4ilBDLztUK6ua9vDMsWPVr7+mlRExh2CtnxF5vdBfLjh6F7Rseu1LbLWKlP1Gwg/nOXCbsJGc/UGEIUCFEgRIEQBUIUCFEgRIEQBUIUCFEgRIEQBUIUCLEeyAb5ddtwjfrK1wMOYI1hnuB5ifzfrMVvzPjLlteQRWT+BokXtutYDeQdzedDX9HRWAfVzie5rQbi0Hzp9AYdWQ0khDGPvOdQM1imstxllkVVZci3ip1ZuaUqZoV8bdiivCthL9YDCRx6vCNBu+5EgRAFQhQIUSBEgRAFQhQIUSBEgRAFQhQIUSAkJZA3jNeWZ6Qc/j+ifORjFE88FJ6wx9l5ERERkb79AqnelzfY+N+JAAAAAElFTkSuQmCC" alt="">
                                    <p data-v-37edc87c="">Funds Out Flow</p>
                                </a>
                            </div>
                            <div data-v-37edc87c="">
                                <a href="/customer-service">
                                    <img data-v-37edc87c="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEQAAABDCAYAAAAlFqMKAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAIWSURBVHgB7ZvhTcMwEIUfiP90AzwCG7QjsAEwAR0hTECZAG8ATECZgDJB2QA2KD6cSCii1Ikv9sW5T3pq1VpJ9CVx7EsCKIqiKIqi5OEIvMxcLlwMeNm4PGFk3Lh8uuwGyhZe9iggGbtEuYRwDPze20Gl/ECH8S5DBpFyjHjOkQeLAaRwCMmJBbOUsQshLBillCCEsGCSUooQwoJBSklCCItIKaUJISwipJQohLDoKaVUIYRFDyklCyEsOkopXQixQodyxBSEUI1mGdp4CkKIeWjDqQiZhTacipBgVEiLE8jhy+UevqBM3w18aTJXvaU3FeKrX2/Yf55zLH+LhFSI39hDnd6KYR1BSOhDbuFPkf+oAtqwIEFIyA0okrFBAiQICd3zkzlCzgLbBQ+uYpAg5DqgjXFZIAEShNBYwxxoc4dESBBCp8IL/pZC/z0g4U1uKSNVAz9WWLu81r9R30IikvQdDZKG7sQCifqKfejkroWEI2Tt8g4/8GomdsSsDk3u5vWnwQio0G9uQWW9rv3DAr5wPNhchoMK3TZuhXiu0O3xLbFCHsHHEgUI4S72bMEsJOVVZogZ6zOYSS1E/DJTX3YNeDkFMymFGCTu3PqgI9UWKqSFCmmhQlpMRUjw5ZlDyBrySXIL4zehQ+hcSX5/mFY45MtDMamQCQNfLJYignZQ8KNUDdzv3BFNlSsnH3UURVEURRDfOMayCidbc3IAAAAASUVORK5CYII=" alt="">
                                    <p data-v-37edc87c="">Contact us</p>
                                </a>
                            </div>
                            <div data-v-37edc87c="">
                                <a href="/event">
                                    <img data-v-37edc87c="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEQAAABDCAYAAAAlFqMKAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAJ3SURBVHgB7ZuNkZswEIW/pIJLB0oHlw5IBymBEtyB1UHcAXRw6YB04HQgd3AlEDSByWQM4kcrkIi+mTc3N7Z3189Cs15kyGQymYwYH/Cj7KRIg0enmoDcO7WJ6U4gSqBNVBcCYIA2URmEKYE2cZUIYoA2cTUIUQLtSVQgQAO0J1GDJwXQnkwFHjRAezI1bOQVaE+qgg1UcFjB0a0SBRxddFSrpIJDi41qlSg4vNi9pFhAxfGF7qXKvmHXPEQR4ItQ5Hz+6Hjwij+/On3lj/H27wM5Hn3MT52+9Ll8KaceUPgvwXeer0v7vxGIbUZiv/Q5fWse5SJQ9I+J2Ao/U8bMGKg94g4a5U0gsGtcZzvfLZ/me//aKZqNtc4aogUCWxXImvI6E0+i5lHs9SgxRJ77RMsVsUrcZvjuH1bGkUNsAxzbXFlpymWHOg0LmrO9kmnHa3UE9f2D5HJUjjyaY8yYu6xHKQQSrzVFO573gtyw+xsbkehNrO79G5ri1msKqQ1/zvRFaKFC5kxx0QjVoBHiJlRQxXoqodw3hKmRKWyNKd+Fcr4RAMnr+Log31Uol8+lOovkTu8yRcoMW6siMIqwpiRlxoBCpnEbTLHx7OqT2jPmvjoEIeYbWQUHURKfGUFOC61BE48ZmkjQZDOeqDnOjJpIadjfjGDHLiWQ7GaXyBCwC5VCsc8hPUM6J6qDm5KUGQNSY8gxrR7/xUKJvBkliSM1hrTSnARNNuMJnzGk+PgvFmrWmxFk/BcLaxs3QwKNly+KZT2KIcFeYysKtyn/lRkDU43bpvuuZ6Hg2ZDN91234vszVWkUf8d+9ozaTzKZTCaTOQ2/AVgmiW1Ch9JrAAAAAElFTkSuQmCC" alt="">
                                    <p data-v-37edc87c="">LEVEL</p>
                                </a>
                            </div>
                            <div data-v-37edc87c="">
                                <a href="/account">
                                    <img data-v-37edc87c="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEMAAABDCAYAAADHyrhzAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAGySURBVHgB7duBTcJAFMbxT+MAbOC5ARuIG7iBOIFsYDfQDXQD3UA2UCdAJxAmwPelJLwQEmi5a++a75e8xJgmkH/gri0AiIiIiKRxhnZGNg82483fMUxtflEYRvizWUeeS/cYjByQuUfEj7AvxsRmgYyDBKQLsS8G/8dX4BgdOW9wbGdPyuF69GFziw7kHoMY5M3mDok1idG3V9RrVjIlxaAKCYOUFoMqJApSYgyqbJ4QWakxaIZ6YY11Blx0DOKWy603SpDSYxC3/E9EOFsdQgwKqF8hAScYSgwKODHIkGJQQB2k1dny0GJQQMvrmSHGoFbXMxfIxxW2d7q+bOY4fYeobFY278ccnFOMCeoAtLS5QcdyepvwemOCHuW2ZnDhY5SAHjS5O14h8f2EHcvNxDC3uT90UE5rxq4R4l2EhWMOGurW2opiOIrhKIajGI5iOIrhKIajGI5iOIrhKIajGI5iOIrhKIajGI5iOIrhKIajGI5iOIrhKIbTJMYPyrVCZPx0K8XvTLqYKRKYAVgXNi9IiEEWANYFzDMafF7b9jdqAfV3Ka6Rp29sv/0jIiLSoX+LHfEFHmtwUwAAAABJRU5ErkJggg==" alt="">
                                    <p data-v-37edc87c="">DETAILS</p>
                                </a>
                            </div>
                        </div>
                        <a href="/recharge-rewards">
                            <div data-v-37edc87c="" style="display: flex; align-items: center; position: relative; color: rgb(194, 146, 46); font-size: 16px; background: rgb(255, 255, 255); margin: 20px 0px; border-radius: 10px; padding: 15px 0px; border: 1px solid rgb(195, 146, 46);">
                                <img data-v-37edc87c="" src="img/icon1.8e022688.png" alt="" style="height: 26px; margin-right: 5px; margin-left: 15px;">
                                <u data-v-37edc87c="" style="font-weight: bolder;">Cash rebate rewards</u>
                            
                                <b data-v-37edc87c="">&gt;&gt;</b>
                                <span data-v-37edc87c="" style="background: rgb(195, 146, 46); position: absolute; right: 10px; color: rgb(255, 255, 255); height: 40px; display: flex; align-items: center; width: 40px; justify-content: center; border-radius: 10px;">
                                    0<b data-v-37edc87c="" style="font-size: 16px; margin-left: 2px; font-weight: bolder;">%</b>
                                </span>
                            </div>
                        </a>
                            
                        <div data-v-37edc87c="" class="my_box_1">
                            <a href="/bind/acc">
                                <div data-v-37edc87c="">
                                    <p data-v-37edc87c="">Bind account</p>
                                    <img data-v-37edc87c="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEkAAABJCAYAAABxcwvcAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHOSURBVHgB7dzBTcNAEEbhCcmdlEAppgLoAHzIHSpAVAD3SEnogA5wKdABNJAwFhyClOz+Rg6zDu+TLJCyB3haG6NxYgYAAAD80sgKMp/Pq8lkcuHfTtfr9ZsfzWw2ayxYEZGWy+XUvzz4cb3j5Uc/7uu6frcgJ1aGO9sdqHVjXwHDhO+k71PsRVh67rupsQDhO2k8Hl8q6zabjbTuEEo43abKotFodGpBSrkmFY1IAiIJiCQgkoBIAiIJiCQgkoBIAiIJiCQgkoBIAiIJiCQgkoBIgk6DgO25mPWn8uNMWPfqR2M96TLXkyJl5mJDl53rqadbai42dNm5XnYndZiLDd3euV52J6lzsaFLzfWU063Pi3SxUnM9JVLYgwp/yXfSx77XspG88LP9A6nfMxvp+2J27KFWqYcx1FuA2rfjkx2nxo/b1IJOd9x+U1m1fwV6fnihsoA77vYa1J5iyuM84c8nLRaLlf+wV8LS9pSoLQD/4AqIJCCSgEgCIgmIJCCSgEgCIgmIJCCSgEgCIgmIJCCSgEgCIgmIJCghkjTXS83FDi08kjrXi5z/hUcS53qrqDcpt0q5JqXmeo1l5mKHVtQnTGzP9brMxQAA+OET+NV7zhOBykUAAAAASUVORK5CYII=" alt="">
                                </div>
                            </a>
                            <a href="/signin">
                                <div data-v-37edc87c="">
                                    <p data-v-37edc87c="">Sign-In</p>
                                    <img data-v-37edc87c="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEkAAABJCAYAAABxcwvcAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHOSURBVHgB7dzBTcNAEEbhCcmdlEAppgLoAHzIHSpAVAD3SEnogA5wKdABNJAwFhyClOz+Rg6zDu+TLJCyB3haG6NxYgYAAAD80sgKMp/Pq8lkcuHfTtfr9ZsfzWw2ayxYEZGWy+XUvzz4cb3j5Uc/7uu6frcgJ1aGO9sdqHVjXwHDhO+k71PsRVh67rupsQDhO2k8Hl8q6zabjbTuEEo43abKotFodGpBSrkmFY1IAiIJiCQgkoBIAiIJiCQgkoBIAiIJiCQgkoBIAiIJiCQgkoBIgk6DgO25mPWn8uNMWPfqR2M96TLXkyJl5mJDl53rqadbai42dNm5XnYndZiLDd3euV52J6lzsaFLzfWU063Pi3SxUnM9JVLYgwp/yXfSx77XspG88LP9A6nfMxvp+2J27KFWqYcx1FuA2rfjkx2nxo/b1IJOd9x+U1m1fwV6fnihsoA77vYa1J5iyuM84c8nLRaLlf+wV8LS9pSoLQD/4AqIJCCSgEgCIgmIJCCSgEgCIgmIJCCSgEgCIgmIJCCSgEgCIgmIJCghkjTXS83FDi08kjrXi5z/hUcS53qrqDcpt0q5JqXmeo1l5mKHVtQnTGzP9brMxQAA+OET+NV7zhOBykUAAAAASUVORK5CYII=" alt="">
                                </div>
                            </a>
                            <a href="/change-password">
                                <div data-v-37edc87c="">
                                    <p data-v-37edc87c="">Change Login Password</p>
                                    <img data-v-37edc87c="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEkAAABJCAYAAABxcwvcAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHOSURBVHgB7dzBTcNAEEbhCcmdlEAppgLoAHzIHSpAVAD3SEnogA5wKdABNJAwFhyClOz+Rg6zDu+TLJCyB3haG6NxYgYAAAD80sgKMp/Pq8lkcuHfTtfr9ZsfzWw2ayxYEZGWy+XUvzz4cb3j5Uc/7uu6frcgJ1aGO9sdqHVjXwHDhO+k71PsRVh67rupsQDhO2k8Hl8q6zabjbTuEEo43abKotFodGpBSrkmFY1IAiIJiCQgkoBIAiIJiCQgkoBIAiIJiCQgkoBIAiIJiCQgkoBIgk6DgO25mPWn8uNMWPfqR2M96TLXkyJl5mJDl53rqadbai42dNm5XnYndZiLDd3euV52J6lzsaFLzfWU063Pi3SxUnM9JVLYgwp/yXfSx77XspG88LP9A6nfMxvp+2J27KFWqYcx1FuA2rfjkx2nxo/b1IJOd9x+U1m1fwV6fnihsoA77vYa1J5iyuM84c8nLRaLlf+wV8LS9pSoLQD/4AqIJCCSgEgCIgmIJCCSgEgCIgmIJCCSgEgCIgmIJCCSgEgCIgmIJCghkjTXS83FDi08kjrXi5z/hUcS53qrqDcpt0q5JqXmeo1l5mKHVtQnTGzP9brMxQAA+OET+NV7zhOBykUAAAAASUVORK5CYII=" alt="">
                                </div>
                            </a>
                            <a href="/help-manual">
                                <div data-v-37edc87c="">
                                    <p data-v-37edc87c="">Help</p>
                                    <img data-v-37edc87c="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEkAAABJCAYAAABxcwvcAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHOSURBVHgB7dzBTcNAEEbhCcmdlEAppgLoAHzIHSpAVAD3SEnogA5wKdABNJAwFhyClOz+Rg6zDu+TLJCyB3haG6NxYgYAAAD80sgKMp/Pq8lkcuHfTtfr9ZsfzWw2ayxYEZGWy+XUvzz4cb3j5Uc/7uu6frcgJ1aGO9sdqHVjXwHDhO+k71PsRVh67rupsQDhO2k8Hl8q6zabjbTuEEo43abKotFodGpBSrkmFY1IAiIJiCQgkoBIAiIJiCQgkoBIAiIJiCQgkoBIAiIJiCQgkoBIgk6DgO25mPWn8uNMWPfqR2M96TLXkyJl5mJDl53rqadbai42dNm5XnYndZiLDd3euV52J6lzsaFLzfWU063Pi3SxUnM9JVLYgwp/yXfSx77XspG88LP9A6nfMxvp+2J27KFWqYcx1FuA2rfjkx2nxo/b1IJOd9x+U1m1fwV6fnihsoA77vYa1J5iyuM84c8nLRaLlf+wV8LS9pSoLQD/4AqIJCCSgEgCIgmIJCCSgEgCIgmIJCCSgEgCIgmIJCCSgEgCIgmIJCghkjTXS83FDi08kjrXi5z/hUcS53qrqDcpt0q5JqXmeo1l5mKHVtQnTGzP9brMxQAA+OET+NV7zhOBykUAAAAASUVORK5CYII=" alt="">
                                </div>
                            </a>
                            <a href="/about-us">
                                <div data-v-37edc87c="">
                                    <p data-v-37edc87c="">About Us</p>
                                    <img data-v-37edc87c="" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEkAAABJCAYAAABxcwvcAAAACXBIWXMAACE4AAAhOAFFljFgAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHOSURBVHgB7dzBTcNAEEbhCcmdlEAppgLoAHzIHSpAVAD3SEnogA5wKdABNJAwFhyClOz+Rg6zDu+TLJCyB3haG6NxYgYAAAD80sgKMp/Pq8lkcuHfTtfr9ZsfzWw2ayxYEZGWy+XUvzz4cb3j5Uc/7uu6frcgJ1aGO9sdqHVjXwHDhO+k71PsRVh67rupsQDhO2k8Hl8q6zabjbTuEEo43abKotFodGpBSrkmFY1IAiIJiCQgkoBIAiIJiCQgkoBIAiIJiCQgkoBIAiIJiCQgkoBIgk6DgO25mPWn8uNMWPfqR2M96TLXkyJl5mJDl53rqadbai42dNm5XnYndZiLDd3euV52J6lzsaFLzfWU063Pi3SxUnM9JVLYgwp/yXfSx77XspG88LP9A6nfMxvp+2J27KFWqYcx1FuA2rfjkx2nxo/b1IJOd9x+U1m1fwV6fnihsoA77vYa1J5iyuM84c8nLRaLlf+wV8LS9pSoLQD/4AqIJCCSgEgCIgmIJCCSgEgCIgmIJCCSgEgCIgmIJCCSgEgCIgmIJCghkjTXS83FDi08kjrXi5z/hUcS53qrqDcpt0q5JqXmeo1l5mKHVtQnTGzP9brMxQAA+OET+NV7zhOBykUAAAAASUVORK5CYII=" alt="">
                                </div>
                            </a>
                        </div>
                    
                        <button data-v-37edc87c="" id="btnSignout" class="van-button van-button--default van-button--normal" style="width: 100%; border-radius: 5px; border-color: red; color: red; margin-top: 25px; font-size: 16px;">
                            <div data-v-37edc87c="" class="van-button__content">
                                <span data-v-37edc87c="" class="van-button__text"> Sign Out </span>
                            </div>
                        </button>
                    </div>
                    <div data-v-37edc87c=""></div>
                </div>
            </div>
        </div>


        <div id="orderPopup"></div>
        <div id="giftPopup"></div>
        <div id="orderCompleteMessage"></div>
        <div id="showGrab"></div>
        <div id="shortBalanceError"></div>

        <div class="app" id="goldapp">
            @yield('content')
        </div>

        <div style="display:none" id="logoutPopup">
            <div class="van-overlay" style="z-index: 2011;"></div>
            <div role="dialog" tabindex="0" class="van-dialog" aria-labelledby="Are you sure want to log out?" style="z-index: 9999;">
                <div class="van-dialog__content van-dialog__content--isolated">
                    <div class="van-dialog__message">Are you sure want to log out?</div>
                </div>

                <form id="logoutForm" action="{{ route('user.member-logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>
    
                <div class="van-hairline--top van-dialog__footer">
                    <button type="button" id="btnCancelLogout" class="van-button van-button--default van-button--large van-dialog__cancel">
                        <div class="van-button__content">
                            <span class="van-button__text">Cancel</span>
                        </div>
                    </button>
                    <button type="button" id="btnConfirm" class="van-button van-button--default van-button--large van-dialog__confirm van-hairline--left" style="color: rgb(255, 255, 255);">
                        <div class="van-button__content">
                            <span class="van-button__text">Confirm</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
   

        <script src="js/app.120bef6d.js" type="text/javascript"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            
            @yield('script')
        
        <script>

           $(document).ready(function() {

                $('#popupOpenIcon,#popupOpenBackIcon').on('click', function() {
                    $('#popupSidebar').addClass('active');  
                    $('#popOverlay').fadeIn(200);          
                });

                $('#popupCloseIcon, #popOverlay').on('click', function() {
                    $('#popupSidebar').removeClass('active');
                    $('#popOverlay').fadeOut(200);        
                });

                $('#btnSignout').on('click', function() {
                    $('#logoutPopup').fadeIn(200);
                });

                $('#btnCancelLogout').on('click', function() {
                    $('#logoutPopup').fadeOut(200);
                });
                
                $(document).on('click', '.van-overlay', function() {
                    $('#logoutPopup').fadeOut(200);
                });

                $('#btnConfirm').on('click', function(e) {
                    e.preventDefault();
                    $('#logoutForm').submit();
                });
                
                
                let lastBalance = null;
                let lastInsufficientBalance = null;
                let lastPendingBalance = null;
                let lastTodayComission = null;
                
                function updateUserStats() {
                    
                    $.ajax({
                        url: '/stats',
                        method: 'GET',
                        success: function(response) {
                            if (lastBalance !== response.balance) {
                                $('#userBalance').text(response.balance);
                                lastBalance = response.balance;
                            }
                            
                            if (lastInsufficientBalance !== response.insufficientBalance) {
                                $('#insufficientBalance').text(response.insufficientBalance);
                                 lastInsufficientBalance = response.insufficientBalance;
                            }
                            
                            if (lastPendingBalance !== response.pendingBalance) {
                                $('#pendingBalance').text(response.pendingBalance);
                                lastPendingBalance = response.pendingBalance;
                            }
                            
                            if (lastTodayComission !== response.todayComission) {
                                $('#todayComission').text(response.todayComission);
                                 lastTodayComission = response.todayComission;
                            }
                            
                            $('#trailBalance').text(response.trailBalance);
                            $('#ordersReceived').text(response.ordersReceived);
                            $('#creditScore').text(response.creditScore);
                            
                        },
                        error: function() {
                            console.log('Failed to fetch user stats.');
                        }
                    });
                }
                setInterval(updateUserStats, 5000);
                updateUserStats();
            });


        </script>
    </body>
</html>
@extends('layouts.frontend-app')
@section('content')
<style>
    .balancebox[data-v-5193d1b3]{overflow-y:scroll;background:#fff;padding:1.33333rem 0 1.86667rem 0;height:100vh}.balancebox .mainDiv[data-v-5193d1b3]{height:100%;position:relative;overflow-y:auto;overflow-x:hidden}.balancebox .mainDiv .text[data-v-5193d1b3]{line-height:1.3;resize:none;border-width:0;font-size:.4rem;padding:.26667rem .53333rem;word-wrap:break-word}[data-v-5193d1b3] .capBox{height:auto;background:#fff;color:#000}
</style>
<div data-v-5193d1b3="" class="balancebox">
    <div data-v-ab94d572="" data-v-5193d1b3="" style="position: fixed; z-index: 5; top: 0px; width: 100%; max-width: 450px;">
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

    <a href="/help-manual" data-v-35482f40="" class="title_text">
        Home
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
        </svg>
        Help 
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" role="img" aria-label="Chevron right">
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
        </svg>

        @if($name == 'with-detail')
            Withdrawal details
        @elseif($name =='hold-pending')
            On Hold & Pending
        @elseif($name =='about-order')
            About Order
        @elseif($name =='rule-condition')
            Rules and Condition
        @endif
    </a>

    <div data-v-5193d1b3="" class="mainDiv">
        <p data-v-5193d1b3="" class="text">

        @if($name == 'with-detail')
     
            After completed every set of Order, you may submit withdraw once only. Please bind your bank information on the platform before you submit for withdraw.
            <br><br>
            Click the "Withdrawal" button after entering the amount you want to withdraw and enter your withdrawal password to withdraw. The specific arrival time is subject to the bank's arrival time.
            <br><br>
            Account are not allowed to keep remaining balance more than 100,000 taka after apply for Withdrawal.
            <br><br>
            Note: Withdraw time 10:00 till 22:00<br><br>

            Maximum withdrawal amount is 10,000,000 taka. If the first withdrawal exceeds 500,000 taka, a 50% security deposit is required to verify safety, and the withdrawal can be made after 1 hour.
            <br><br>
            ●The 50% deposit only needs to be paid once, and the next time the withdrawal exceeds 500,000 taka (No need to deposit security deposit again)
            <br><br>
        @elseif($name =='hold-pending')
            Orders that have not been submitted after receiving the order will be in the "Processing" status. You can complete the unfinished order by simply clicking the "Record" button.
            <br><br>
            Since the system has assigned you an advanced order, the order will be temporarily on hold. After completing the advanced order, the order will be released.
            <br><br>
            Note:<br><br>
            If you fail to complete the advanced order within 72 hours and do not contact customer service during the working hours of the pending fixed-point bar, your account will be frozen and you will need to deposit an additional amount equivalent to 50% of the negative amount to unfreeze the status.
                    
        @elseif($name =='about-order')

            ● Golden Surge Order<br>
            Merchants want to increase the exposure of their product, and also want to attract more members to help promote the popularity of their products. This can help them increase sales and satisfaction. Therefore, they created a matching scheme for Golden Surge Order.
            <br><br>
            ● Golden Surge Order are a benefit for all those who earn more profit. Suppliers and merchants are designed so that members and mentor can get X8 profit. For members and mentor, only 1 (normal) and 2 (maximum) Golden Surge Order can be matched in a single round.
            <br><br>
            ● Golden Momentum Purchase <br>
            Gold Momentum Purchase is a high commission provided by the merchant company to members and mentor. The chance of getting this order is very low. This order is only available to VIP4 level senior members, when matching Golden Momentum Purchase , member and mentor will receive X20 - X100 profit.
            <br><br>
            ● Golden Moment Bonus <br>
            Each account can get up to 1-2 Golden Moment Bonus per round. The bonus is divided into cash in bonus and commission multiple bonus. Each round can get up to 2 Golden Moment Bonus.
            <br><br>
            Note:<br>
            When encounter Golden Advanced Order , all members need to complete all Golden Advanced Order and the On Hold amount will reflect back to the balance. The amount shows in the Advanced Review will be the amount need to be deposit.

        @elseif($name =='rule-condition')
            Rules Description:<br><br>

            ● One mobile phone number can only be registered for one account.In review to prevent malicious use or a series of illegal acts, and entrust the platform to set the corresponding progress rules. The system will automatically match orders for the agent members when they In doing Order. After completing the Order every day, the amount can be withdrawn to the pre-set or bind bank account. The platform credit only allows owner of the account to transfer money, other people or anonymous 's transfer will affect the security of the account.
            <br><br>
            ● Each account needs to complete all the Order daily.<br><br>

            ● All Order are randomly distributed by the system, so it is impossible to change, cancel or skip after receiving the task<br><br>

            ● Each Review offered by different merchants, so the profit is naturally different. So, every time you need to get the bank account from customer service before you make the credit. You need to reconfirm the bank account with the customer service.
            <br><br>
            ● If you do not make the credit after 10 minutes , you will need to reconfirmed the account with customer service. In order to prevent unnecessary troubles for on going transaction.
            <br><br>
            ● The platform will not taking the responsible if you make the transfer to the wrong or expired time validation bank account
            <br><br>
            ● Minimum withdrawal amount is ৳500.00<br><br>

            Note: Please do not use the a similar bank card information to register this platform account repeatedly to avoid data errors.<br>
            Once the bank card has been bound at a single account and it can't be changed anymore, unless the bank account has occurrence any technical; error that result showing can't receive withdrawal.
        @endif
        </p>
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
<div id="bankAccount">
    <div class="personaldatamsg">
        <p class="bLabel">Account Holder Name</p>
        <div class="flex aic touxiangbox van-hairline--bottom">
            <div class="van-cell van-cell--borderless van-field">
                <div class="van-cell__value van-cell__value--alone van-field__value">
                    <div class="van-field__body">
                        <input type="text" placeholder="Please Enter Your Name" id="accHolderName" value="{{$bindacc->accHolderName??''}}" {{ isset($bindacc->accHolderName) ? 'disabled' : '' }}  name="accHolderName" class="van-field__control">
                    </div>
                 
                </div>
            </div>
        </div>
        <div class="error-message" style="color:red;" id="error-accHolderName"></div>
    </div>

    <!-- Account Number -->
    <div class="personaldatamsg">
        <p class="bLabel">Account Number</p>
        <div class="flex aic touxiangbox van-hairline--bottom">
            <div class="van-cell van-cell--borderless van-field">
                <div class="van-cell__value van-cell__value--alone van-field__value">
                    <div class="van-field__body">
                        <input type="text" placeholder="Bank Card Number Cannot Be Empty" id="accNumber" value="{{$bindacc->accNumber??''}}" {{ isset($bindacc->accNumber) ? 'disabled' : '' }}  name="accNumber" class="van-field__control">
                    </div>
                   
                </div>
            </div>
        </div>
        <div class="error-message" style="color:red;" id="error-accNumber"></div>
    </div>

    <!-- Bank Name -->
    <div class="personaldatamsg">
        <p class="bLabel">Bank Name</p>
        <div class="flex aic touxiangbox van-hairline--bottom">
            <div class="van-cell van-cell--borderless van-field">
                <div class="van-cell__value van-cell__value--alone van-field__value">
                    <div class="van-field__body">
                        <input type="text" placeholder="Please Enter Your Bank" id="bankName" value="{{$bindacc->bankName??''}}" {{ isset($bindacc->bankName) ? 'disabled' : '' }}  name="bankName" class="van-field__control">
                    </div>
    
                </div>
            </div>
        </div>
    </div>

    <!-- Branch -->
    <div class="personaldatamsg">
        <p class="bLabel">Branch</p>
        <div class="flex aic touxiangbox van-hairline--bottom">
            <div class="van-cell van-cell--borderless van-field">
                <div class="van-cell__value van-cell__value--alone van-field__value">
                    <div class="van-field__body">
                        <input type="text" placeholder="Branch cannot be empty" id="branceName" name="branceName" value="{{$bindacc->branceName??''}}" {{ isset($bindacc->branceName) ? 'disabled' : '' }}  class="van-field__control">
                    </div>
        
                </div>
            </div>
        </div>
    </div>

    <!-- Routing Number -->
    <div class="personaldatamsg">
        <p class="bLabel">Routing Number</p>
        <div class="flex aic touxiangbox van-hairline--bottom">
            <div class="van-cell van-cell--borderless van-field">
                <div class="van-cell__value van-cell__value--alone van-field__value">
                    <div class="van-field__body">
                        <input type="text" placeholder="Routing number cannot be empty" id="routingNumber" name="routingNumber"  value="{{$bindacc->routingNumber??''}}" {{ isset($bindacc->routingNumber) ? 'disabled' : '' }}  class="van-field__control">
                    </div>
            
                </div>
            </div>
        </div>
    </div>
</div>
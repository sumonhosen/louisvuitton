<style>
    .modal-title{
        font-weight:500 !important;
    }
</style>



<!-- Order Reset Modal -->
<div class="modal fade" id="memberFozUnfrozenModal" tabindex="-1" aria-labelledby="memberFozUnfrozenModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header d-block text-center">
                <h5 class="modal-title w-100 text-center fw-bold fs-15" id="memberFozUnfrozenModal">
                    Are you sure <span id="frozeUnforzenShow"></span>?
                </h5>
                <button type="button" class="btn-close position-absolute top-0 end-0 mt-3 me-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="memberFozUnfrozenForm">
                    @csrf
                    <input type="hidden" name="memberId" id="memberId">
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn bg-light p-2 px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-2 px-4 fs-14 rounded-0" id="btnFrozeUnFrozen">OK</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




<!-- Order Reset Modal -->
<div class="modal fade" id="updatePassModal" tabindex="-1" aria-labelledby="updatePassModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fs-15 fw-bold" id="updatePassModalLabel">Member Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="updatePassForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="memberId" id="memberId">
                    <div class="row">
            
                        <div class="input-box mb-4">
                            <label for="active level" class="form-label fs-12 mb-0 ">Password</label>
                            <input class="form-control" type="text" name="password" id="password">
                        </div> 
                      
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-light p-1 text-dark px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-1 px-4 fs-14 rounded-0" id="btnUpdatePass">OK</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>





<!-- Order Reset Modal -->
<div class="modal fade" id="creditScoreModal" tabindex="-1" aria-labelledby="creditScoreModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fs-15 fw-bold" id="creditScoreModalLabel">Credit Score</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="creditScoreForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="memberId" id="memberId">
                    <div class="row">
            
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="active level" class="form-label col-3 fs-12 mb-0 ">Score</label>
                            <input class="form-control" type="number" name="score" id="score" min="0" pattern="^-?(0(\.\d+)?|1(\.0*)?)$" >
                        </div> 
                      
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-light p-1 text-dark px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-1 px-4 fs-14 rounded-0" id="btnCreditScore">OK</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<!-- Order Reset Modal -->
<div class="modal fade" id="resetOrderModal" tabindex="-1" aria-labelledby="addAmountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fs-15 fw-bold" id="addAmountModalLabel">Member order reset</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="resetOrderForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="memberId" id="memberId">
                    <div class="row">
            
            
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="active level" class="form-label col-3 fs-12 mb-0 ">Order Grab Steps</label>
                            <select class="form-control" id="orderGrab" name="orderGrab">
                                <option value=0>First Step</option>
                                <option value=1>Second Step</option>
                                <option value=2>Third Step</option>
                                <option value=3>Four Step</option>
                            </select>

                        </div> 
            
            
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="active level" class="form-label col-3 fs-12 mb-0 ">No of Orders</label>
                            <input class="form-control" type="number" name="noOfOrder" id="noOfOrder" min="0" pattern="^-?(0(\.\d+)?|1(\.0*)?)$">
                        </div> 
                      
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-light p-1 text-dark px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-1 px-4 fs-14 rounded-0" id="btnResetOrder">OK</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<!-- Order Reset Modal -->
<div class="modal fade" id="bonusModal" tabindex="-1" aria-labelledby="addAmountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fs-15 fw-bold" id="bonusModalLabel">Bonus Amount for orders </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="bonusForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="memberId" id="memberId">
                    <div class="row">
                        <!--<div class="input-box mb-4  d-flex align-items-center">-->
                        <!--    <label for="active level" class="form-label col-3 fs-12 mb-0 ">Recharge Channel</label>-->
                        <!--    <p>Test Chanel</p>-->
                        <!--</div> -->
                        <!--<div class="input-box mb-4  d-flex align-items-center">-->
                        <!--    <label for="active level" class="form-label col-3 fs-12 mb-0 ">Upload a screenshort of the recharge</label>-->
                        <!--    <input type="file" name="rechargeScreenshort" id="rechargeScreenshort">-->
                        <!--</div> -->
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="active level" class="form-label col-3 fs-12 mb-0 ">Bonus Amount</label>
                            <input class="form-control" type="number" name="amount" id="amount" min="0" pattern="^-?(0(\.\d+)?|1(\.0*)?)$">
                        </div> 
                       <div class="input-box mb-4  d-flex align-items-center">
                            <label for="active level" class="form-label col-3 fs-12 mb-0 ">No of Bonus Order</label>
                            <input class="form-control" type="number" name="bonusOrderNo" id="bonusOrderNo" min="0" pattern="^-?(0(\.\d+)?|1(\.0*)?)$">
                        </div>  
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-light p-1 text-dark px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-1 px-4 fs-14 rounded-0" id="btnAddBonus">OK</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Order Reset Modal -->
<div class="modal fade" id="addAmountModal" tabindex="-1" aria-labelledby="addAmountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fs-15 fw-bold" id="addAmountModalLabel">Recharge Amount</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="addAmountForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="memberId" id="memberId">
                    <input type="hidden" name="amountType" id="amountType" value="recharge">
                    <div class="row">
                        <!--<div class="input-box mb-4  d-flex align-items-center">-->
                        <!--    <label for="active level" class="form-label col-3 fs-12 mb-0 ">Recharge Channel</label>-->
                        <!--    <p>Test Chanel</p>-->
                        <!--</div> -->
                        <!--<div class="input-box mb-4  d-flex align-items-center">-->
                        <!--    <label for="active level" class="form-label col-3 fs-12 mb-0 ">Upload a screenshort of the recharge</label>-->
                        <!--    <input type="file" name="rechargeScreenshort" id="rechargeScreenshort">-->
                        <!--</div> -->
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="active level" class="form-label col-3 fs-12 mb-0 ">Negative Balance</label>
                            <input class="form-control" type="number" name="amount" id="amount" readonly>
                        </div> 
                       <div class="input-box mb-4 d-flex align-items-center">
                            <label for="rechargeAmount" class="form-label col-3 fs-12 mb-0">Recharge Amount</label>
                            <input 
                                class="form-control" 
                                type="number" 
                                name="rechargeAmount" 
                                id="rechargeAmount" 
                                min="0" 
                                step="any"
                            >
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-light p-1 text-dark px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-1 px-4 fs-14 rounded-0" id="btnAddAmount">OK</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




<!-- Order Reset Modal -->
<div class="modal fade" id="addAmountBonusModal" tabindex="-1" aria-labelledby="addAmountBonusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fs-15 fw-bold" id="addAmountModalLabel">Bonus Amount</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="addAmountBonusForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="memberId" id="memberId">
                    <input type="hidden" name="amountType" id="amountType" value="bonus">
                    
                    <div class="row">
            
        
                        <div class="input-box mb-4">
                            <label for="bonusAmount" class="form-label col-3 fs-12 mb-0">Amount</label>
                            <input 
                                class="form-control" 
                                type="number" 
                                name="rechargeAmount" 
                                id="rechargeAmount" 
                                min="0" 
                                step="any"
                            > 
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-light p-1 text-dark px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-1 px-4 fs-14 rounded-0" id="btnAddAmountBonus">OK</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<!-- Order Reset Modal -->
<div class="modal fade" id="modifySingularModal" tabindex="-1" aria-labelledby="modifySingularModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fs-15 fw-bold" id="modifySingularModalLabel">Modify Membership level</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="modifySingularForm">
                    <input type="hidden" name="memberId" id="memberId">
                    <div class="row">
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="active level" class="form-label col-2 fs-12 mb-0 ">do singular</label>
                            <input class="form-control" type="text" name="isSingular" id="isSingular">
                        </div> 
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-light p-1 text-dark px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-1 px-4 fs-14 rounded-0" id="btnSingular">OK</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




<!-- Order Reset Modal -->
<div class="modal fade" id="memberLevelModal" tabindex="-1" aria-labelledby="allowTakeOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fs-15 fw-bold" id="allowTakeOrderModalLabel">Modify Membership level</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="memberLevelForm">
                    <input type="hidden" name="memberId" id="memberId">
                    <div class="row">
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="active level" class="form-label col-2 fs-12 mb-0 ">Member Level</label>
                            <select class="form-control" name="level" id="level">
                                <option value="">Select level</option>
                                <option value="VIP 1">VIP 1</option>
                                <option value="VIP 2">VIP 2</option>
                                <option value="VIP 3">VIP 3</option>
                                <option value="VIP 4">VIP 4</option>
                                <option value="VIP 5">VIP 5</option>
                                <option value="VIP 6">VIP 6</option>
                            </select>
                        </div> 
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-light p-1 text-dark px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-1 px-4 fs-14 rounded-0" id="btnMemberLevel">OK</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Order Reset Modal -->
<div class="modal fade" id="allowTakeOrderModal" tabindex="-1" aria-labelledby="allowTakeOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-15 fw-bold" id="allowTakeOrderModalLabel">Allow Orders</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="allowTakeOrderForm">
                    <input type="hidden" name="memberId" id="memberId">
                    <div class="row">
                        <div class="input-box mb-4 align-items-center">
                            <label for="allowOrderNo" class="form-label fs-12 fw-bold mb-0">Mobile area code</label>
                            <input type="number" name="allowOrderNo" id="allowOrderNo" class="form-control" placeholder="Enter order no.">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-light p-2 px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-2 px-4 fs-14 rounded-0" id="btnAllowOrder">OK</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Modal -->
<div class="modal fade" id="memberModal" tabindex="-1" aria-labelledby="memberModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-18" id="memberModalLabel">Create Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="memberForm">
                    <input type="hidden" name="memberId" id="memberId">
                    <div class="row">
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="mobileCode" class="form-label fs-12 fw-bold mb-0 col-2">Mobile area code</label>
                            <input type="text" name="mobileCode" id="mobileCode" class="form-control" placeholder="Enter mobile code..">
                        </div>
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="mobileNumber" class="form-label fs-12 fw-bold mb-0 col-2">Mobile number</label>
                            <input type="text" name="mobileNumber" id="mobileNumber" class="form-control" placeholder="Enter mobile..">
                        </div>
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="name" class="form-label fs-12 fw-bold mb-0 col-2">Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter name">
                        </div>
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="email" class="form-label fs-12 fw-bold mb-0 me-2 col-2">Email</label>
                            <input type="email" name="email" id="email" class="form-control flex-grow-1" placeholder="Enter email">
                        </div>

                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="password" class="form-label fs-12 fw-bold mb-0 col-2">Password</label>
                            <input type="text" name="password" id="password" class="form-control" placeholder="Enter password">
                        </div>
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="Transaction Password" class="form-label fs-12 fw-bold mb-0 col-2">Transaction Password</label>
                            <input type="text" name="transactionPassword" id="transactionPassword" class="form-control" placeholder="Enter password">
                        </div>
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="parentId" class="form-label fs-12 fw-bold mb-0 col-2">Parent ID</label>
                            <input type="text" name="parentId" id="parentId" class="form-control" placeholder="Enter parent Id">
                        </div>
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="memberNote" class="form-label fs-12 fw-bold mb-0 col-2">Member Notes</label>
                            <input type="text" name="memberNote" id="memberNote" class="form-control" placeholder="Enter notes">
                        </div>
                    
                        <div class="input-box mb-4  d-flex align-items-center">
                            <label for="reputationPoint" class="form-label fw-bold col-2 fs-12 mb-0 ">Reputation Points</label>
                            <input type="text" name="reputationPoint" id="reputationPoint" class="form-control" placeholder="Enter reputation point">
                        </div>
                        
                        {{-- <div class="input-box mb-4  d-flex align-items-center">
                            <label for="active status" class="form-label col-2 fs-12 mb-0 ">Active Status</label>
                            <select class="form-control" name="status" id="status">
                                <option value="1">Active</option>
                                <option value="0">Deactive</option>
                            </select>
                        </div> --}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn  bg-light p-2 px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-2 px-4 fs-14 rounded-0" id="btnAddMember">OK</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



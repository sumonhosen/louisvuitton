@extends('layouts.admin')

@section('css')
	<!-- Telephone Input CSS -->
	<link href="{{URL::asset('assets/admin/plugins/telephoneinput/telephoneinput.css')}}" rel="stylesheet" >
@endsection

@section('page-header')
	<!-- EDIT PAGE HEADER -->
	<div class="page-header mt-5-7 justify-content-center">
		<div class="page-leftheader text-center">
			<h4 class="page-title mb-0">{{ __('Dashboard') }}</h4>
		</div>
	</div>
	<!-- END PAGE HEADER -->
@endsection

@section('content')
<div class="row" >

	<div class="col-md-4">
        <div class="card border-0 p-2 shadow-sm">
            <div class="card-header">
                <button class="btn btn-primary rounded-0">Today</button>
            </div>
            
            <div class="card-body p-2">
                <div class="row" style="height: 100%">
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> Today Success Member Orders
                            </span>
                            <span class="fw-bold fs-12 text-dark">
                                ৳{{$orderLists->where('status',1)->where('created_at', '>=', \Carbon\Carbon::today())->count()}}
                            </span>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> Today Processing Member Orders
                            </span>
                            <span class="fw-bold fs-12 text-dark">
                                ৳{{$orderLists->where('status',0)->where('created_at', '>=', \Carbon\Carbon::today())->count()}}
                            </span>
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> Today Approved Withdrawal Amount
                            </span>
                            <span class="fw-bold fs-12 text-dark">
                                ৳{{$withdrawas->where('status',1)->where('created_at', '>=', \Carbon\Carbon::today())->count()}}
                            </span>
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> Today Processing Withdrawal Amount
                            </span>
                            <span class="fw-bold fs-12 text-dark">
                                ৳{{$withdrawas->where('status',0)->where('created_at', '>=', \Carbon\Carbon::today())->count()}}
                            </span>
                        </div>
                    </div>
                    
                    
                     
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> Today Success Recharges
                            </span>
                            <span class="fw-bold fs-12 text-dark">
                                ৳{{$recharges->where('status',1)->where('created_at', '>=', \Carbon\Carbon::today())->count()}}
                            </span>
                        </div>
                    </div>
                    
                    
                     
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> Today Pending Recharges
                            </span>
                            <span class="fw-bold fs-12 text-dark">
                                ৳{{$recharges->where('status',0)->where('created_at', '>=', \Carbon\Carbon::today())->count()}}
                            </span>
                        </div>
                    </div>
          
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> Today's Profit Loss
                            </span>
                            <span class="fw-bold text-dark fs-12">
                                ৳000
                            </span>
                        </div>
                    </div>
           
                </div>
            </div>
            
        </div>
    </div>

	<div class="col-md-4" >
		<div class="card border-0">
		    <div class="card-header"><button class="btn btn-danger p-2 fs-13">This Month</button></div>
		    
		  
           <div class="card-body p-2">
                <div class="row" style="height: 100%">
                    
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> This Month Success Member Orders
                            </span>
                            <span class="fw-bold fs-12 text-dark">
                                ৳{{ $orderLists->where('status', 1)->where('created_at', '>=', \Carbon\Carbon::now()->startOfMonth())->count() }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> This Month Processing Member Orders
                            </span>
                            <span class="fw-bold fs-12 text-dark">
                                ৳{{ $orderLists->where('status', 0)->where('created_at', '>=', \Carbon\Carbon::now()->startOfMonth())->count() }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> This Month Approved Withdrawal Amount
                            </span>
                            <span class="fw-bold fs-12 text-dark">
                                ৳{{ $withdrawas->where('status', 1)->where('created_at', '>=', \Carbon\Carbon::now()->startOfMonth())->count() }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> This Month Processing Withdrawal Amount
                            </span>
                            <span class="fw-bold fs-12 text-dark">
                                ৳{{ $withdrawas->where('status', 0)->where('created_at', '>=', \Carbon\Carbon::now()->startOfMonth())->count() }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> This Month Success Recharges
                            </span>
                            <span class="fw-bold fs-12 text-dark">
                                ৳{{ $recharges->where('status', 1)->where('created_at', '>=', \Carbon\Carbon::now()->startOfMonth())->count() }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> This Month Pending Recharges
                            </span>
                            <span class="fw-bold fs-12 text-dark">
                                ৳{{ $recharges->where('status', 0)->where('created_at', '>=', \Carbon\Carbon::now()->startOfMonth())->count() }}
                                
                            </span>
                        </div>
                    </div>
                    
                    

                    <div class="col-12 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-12">
                                <i class="fa-solid fa-clock mr-2"></i> Profit Loss This month
                            </span>
                            <span class="fw-bold text-dark fs-12">
                                ৳500000
                            </span>
                        </div>
                    </div>
          
                </div>
            </div>
			
		</div>
	</div>
	
	<!--<div class="col-md-4" >-->
	<!--	<div class="card border-0">-->
	<!--	    <div class="card-header"><button class="btn btn-success">Annual</button></div>-->
		  
 <!--              <div class="card-body p-2">-->
 <!--               <div class="row" style="height: 100%">-->
 <!--                   <div class="col-12 mb-3">-->
 <!--                       <div class="d-flex justify-content-between align-items-center">-->
 <!--                           <span class="text-muted fs-12">-->
 <!--                               <i class="fa-solid fa-clock mr-2"></i> Total Withdrawal for the year-->
 <!--                           </span>-->
 <!--                           <span class="fw-bold fs-12 text-dark">-->
 <!--                               ৳500000-->
 <!--                           </span>-->
 <!--                       </div>-->
 <!--                   </div>-->

 <!--                   <div class="col-12 mb-3">-->
 <!--                       <div class="d-flex justify-content-between align-items-center">-->
 <!--                           <span class="text-muted fs-12">-->
 <!--                               <i class="fa-solid fa-clock mr-2"></i> Total Deposit Income for the year-->
 <!--                           </span>-->
 <!--                           <span class="fw-bold  fs-12 text-dark">-->
 <!--                               ৳500000-->
 <!--                           </span>-->
 <!--                        </div>-->
 <!--                   </div>-->
 <!--                   <div class="col-12 mb-3">-->
 <!--                       <div class="d-flex justify-content-between align-items-center">-->
 <!--                           <span class="text-muted fs-12">-->
 <!--                               <i class="fa-solid fa-clock mr-2"></i> Profit Loss for the year-->
 <!--                           </span>-->
 <!--                           <span class="fw-bold text-dark fs-12">-->
 <!--                               ৳500000-->
 <!--                           </span>-->
 <!--                       </div>-->
 <!--                   </div>-->
 <!--                   <div class="col-12 mb-3">-->
 <!--                       <div class="d-flex justify-content-between align-items-center">-->
 <!--                           <span class="text-muted fs-12">-->
 <!--                               <i class="fa-solid fa-clock mr-2"></i> Withdrawal Amount Progress-->
 <!--                           </span>-->
 <!--                           <span class="fw-bold text-dark  fs-12">-->
 <!--                               ৳500000-->
 <!--                           </span>-->
 <!--                       </div>-->
 <!--                   </div>-->
 <!--               </div>-->
 <!--           </div>-->
	<!--	</div>-->
	<!--</div>-->
	
	<div class="col-md-4" >
		<div class="card border-0">
		    <div class="card-header"><button class="btn btn-primary rounded-0">Platform Balance/Money</button></div>
		    <div class="col-12 mb-3 card-body">
                <div class=" justify-content-between align-items-center text-center">
                    <span class="text-muted fs-14  fw-bold">
                        <i class="fa fa users mr-2"></i> Total Members
                    </span><br>
                    <span class="fw-bold  fs-12 text-dark">
                        {{$totalMembers}}
                    </span>
                </div>
                
                <div class="col-12  card-body">
                    <div class=" justify-content-between align-items-center text-center">
                        <span class="text-muted fs-14  fw-bold">
                            <i class="fa fa users mr-2"></i> Total Products
                        </span><br>
                        <span class="fw-bold  fs-12 text-dark">
                            {{$proudcts->count()}}
                        </span>
                     </div>
                </div>
                <div class="col-12 mb-3 card-body">
                    <div class="d-flex justify-content-between align-items-center text-center flex-column">
                        <span class="text-muted fs-14 fw-bold">
                            Total Commissions
                        </span>
                        <span class="fw-bold fs-12 text-dark">
                            ৳{{ $orderLists->where('created_at', '>=', \Carbon\Carbon::today())->sum('comission') }}
                        </span>
                    </div>
                </div>

                 <div class="col-12 mb-3 card-body">
                    <div class=" justify-content-between align-items-center text-center">
                        <span class="text-muted fs-14  fw-bold">
                            <i class="fa fa users mr-2"></i> Total Orders
                        </span><br>
                        <span class="fw-bold  fs-12 text-dark">
                            ৳{{$orderLists->where('created_at', '>=', \Carbon\Carbon::today())->count()}}
                            
                                
                        </span>
                     </div>
                </div>
            </div>
		</div>
	</div>
</div>
@endsection
@extends('layouts.admin')

@section('css')
	<!-- Data Table CSS -->
	<link href="{{URL::asset('assets/admin/plugins/datatable/datatables.min.css')}}" rel="stylesheet" />
	<!-- Sweet Alert CSS -->
	<link href="{{URL::asset('assets/admin/plugins/sweetalert/sweetalert2.min.css')}}" rel="stylesheet" />
	<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
	<style>
		.dropdown-menu{
			font-size:0.7375rem !important;
		}
	</style>
@endsection

@section('page-header')
	<!-- PAGE HEADER -->
	<div class="page-header mt-5-7 justify-content-center" bis_skin_checked="1">
		<div class="page-leftheader text-center" bis_skin_checked="1">
			<h4 class="page-title mb-0"></h4>
		</div>
	</div>
	<!-- END PAGE HEADER -->
@endsection

@section('content')
	<!-- USERS LIST DATA TABEL -->
	<div class="row">
        <div class="col-lg-12 col-md-12 col-xm-12">
            <div class="d-flex mt-4">
                <h3 class="fs-15 fw-bold">Withdrawal Success : <span class="text-success fw-bold">{{$withdraws->where('status',1)->sum('amount')}}</span></h3> &nbsp;&nbsp;&nbsp;
                <h3 class="fs-15 fw-bold">Withdrawal Processing : <span class="text-danger fw-bold">{{$withdraws->where('status',0)->sum('amount')}}</span></h3>
            </div>
            <div class="card border-0 mt-4">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Withdraw Management') }}</h3>
                </div>
                 <div class="card-body p-6">
                    <form id="withdrawSearchForm" method="post" action="javascript:void(0)">
                        @csrf
                        <div class="row">
                            <div class="input-box mb-4 col-4 d-flex align-items-center">
                                <label for="user_id" class="form-label fs-12  mb-0 me-2 mb-0">Member ID</label>
                                <input type="text" class="form-control" id="memberId" name="memberId"  placeholder="Enter User ID">
                            </div>
                            <div class="input-box mb-4 col-4 d-flex align-items-center">
                                <label for="mobile_number" class="form-label fs-12  mb-0 me-2 mb-0">Phone</label>
                                <input type="text" class="form-control"  name="phone" id="phone" placeholder="Enter Mobile Number">
                            </div>
                            <div class="input-box mb-4 col-4 d-flex align-items-center">
                                <label for="mobile_number" class="form-label fs-12  mb-0 me-2 mb-0">Payment method</label>
                                <select class="form-control" id="paymentMethod" name="paymentMethod">
                                    <option value="">Select Payment</option>
                                    <option value="bank">Bank</option>
                                     <option value="bkash">bkash</option>
                                     <option value="nagad">Nagad</option>
                                </select>
                            </div>
                            <div class="input-box mb-4 col-4 d-flex align-items-center">
                                <label for="mobile_number" class="form-label fs-12  mb-0 me-2 mb-0">Transection Status</label>
                                <select class="form-control" name="transectionStatus" id="transectionStatus">
                                    <option value="">Select Status</option>
                                    <option value="1">Paid</option>
                                    <option value="0">Processing</option>
             
                                </select>
                            </div>
                            <div class="input-box mb-4 col-3 d-flex align-items-center">
                                <button type="submit" class="btn btn-primary rounded-0 ms-auto mx-1" id="btnwitdrawSearch">Query</button>
               
                                <button type="button" class="btn btn-light rounded-0 ms-auto mx-1" onclick="window.location.reload();">
                                     Reset
                                </button>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

		<div class="col-lg-12 col-md-12 col-xm-12">
			<div class="card border-0">
				<div class="card-body pt-2">
					<!-- BOX CONTENT -->
					<div class="table-responsive">
                        <table id="listUsersTable" class="table table-bordered dataTable w-100">
								<thead>
									<tr>	
										<th width="10%">{{ __('Serial No.') }}</th> 
										<th width="10%">{{ __('Member ID') }}</th> 
										<th width="10%">{{ __('Amount') }}</th> 		
										<th width="10%">{{ __('Method Type') }}</th> 		
				 
										<th width="10%">{{ __('Member Phone') }}</th> 
										<th width="10%">{{ __('Member') }}</th>								    						           						
										<th width="10%">{{ __('Transection Status') }}</th>
												    						           	
										<th width="12%" colspan="2">{{ __('Operations') }}</th>        	      	
									</tr>
								</thead>
								<tbody id="withdrawTable">
							    
							    @foreach($withdraws as $key=> $withdraw)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $withdraw->member->uaccid ?? '' }}</td>
                                        <td>{{ $withdraw->amount ?? '' }}</td>
                                        <td>{{ $withdraw->type ?? '' }}</td>
                                        <td>{{ $withdraw->member->mobileNumber ?? '' }}</td>
                                        <td>{{ $withdraw->member->name ?? '' }}</td>
                                        <td>
                                            @if($withdraw->status == 1)
                                                <img src="{{asset('img/success.png')}}">
                                            @elseif($withdraw->status == 2)
                                                <img src="{{asset('img/rejected.png')}}">
                                            @else
                                                <img src="{{asset('img/processing.png')}}">
                                            @endif
                                        </td>
                                        @php
                                            $time = $withdraw->created_at->format('Y-m-d H:i:s');
                                        @endphp
                                        
                                        <td class="text-center">
                                            <div class="d-flex flex-column align-items-center gap-2">
                                        
                                                @if (!$withdraw->remark)
                                                    <a href="javascript:void(0)"
                                                       onclick='withdrawReview(@json($withdraw), @json($withdraw->member), @json($withdraw->account), @json($time))'
                                                       class="badge bg-primary p-4">
                                                        Withdrawal Review
                                                    </a>
           
                                                    @if(in_array($withdraw->status, [0]))
                                                        <a href="javascript:void(0)"
                                                           onclick="cancelWithdrawAmount({{ $withdraw->id }}, {{ $withdraw->amount }})"
                                                           class="btn bg-warning btn-sm p-2 text-white fs-10">
                                                            Reject Amount
                                                        </a>
                                                    @endif
                                                @else
                                                    <span>{{ $withdraw->remark }}</span>
                                                @endif
                                                
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach 
							</tbody>
						</table>
						{{ $withdraws->links() }}
                    </div>						
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Reset Modal -->
<div class="modal fade" id="withdrawalModal" tabindex="-1" aria-labelledby="withdrawalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fs-18" id="withdrawalLabel">Withdrawal Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="withdrawalForm" method="post" action="javascript:void(0)">
                    @csrf
                    <input type="hidden" name="withdraw_id" id="withdraw_id">
                    <div class="row">
     
                        
                        <div class="input-box mb-4 align-items-center">
                            <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0">Amount</label>
                           <p class="text-success fw-bold" id="withAmount"></p>
                        </div>
                        
                        <div class="input-box mb-4 align-items-center">
                            <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0" >Payment Type</label>
                            <input type="text" name="type" id="type" class="form-control" readonly>
                        </div>
              
                        <div id="bankAccount" style="display:name">
                            <div class="input-box mb-4 align-items-center">
                                <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0" >Account Number</label>
                                <input type="text" name="accNumber" id="accNumber" class="form-control" readonly>
                            </div>
                            <div class="input-box mb-4 align-items-center">
                                <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0" >Bank Name</label>
                                <input type="text" name="bankName" id="bankName" class="form-control" readonly>
                            </div>
                           <div class="input-box mb-4 align-items-center">
                                <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0" >Account Holder Name</label>
                                <input type="text" name="accHolderName" id="accHolderName" class="form-control" readonly>
                            </div>
                            <div class="input-box mb-4 align-items-center">
                                <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0" >Brance Name</label>
                                <input type="text" name="branceName" id="branceName" class="form-control" readonly>
                            </div>
                            
                            <div class="input-box mb-4 align-items-center">
                                <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0" >Routing Number</label>
                                <input type="text" name="routingNumber" id="routingNumber" class="form-control" readonly>
                            </div>
                   
                        </div>
                        
                        <div id="mobileAccount" style="display:name">
                            <div class="input-box mb-4 align-items-center">
                                <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0" >Wallet Account Name</label>
                                <input type="text" name="mobileAccName" id="mobileAccName" class="form-control" readonly>
                            </div>
                            <div class="input-box mb-4 align-items-center">
                                <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0" >Wallet Account Number</label>
                                <input type="text" name="mobileAccNumber" id="mobileAccNumber" class="form-control" readonly>
                            </div>
                        </div>
                      
                       
              
                        <div class="input-box mb-4 align-items-center">
                            <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0">Application Time</label>
                            <input type="text" name="appTime" id="appTime" class="form-control" readonly>
                        </div>
                        <div class="input-box mb-4 align-items-center">
                            <label for="mobile_number" class="form-label fs-12 fw-bold mb-0 me-2 mb-0">Transection Status</label>
                            <select class="form-control" name="transectionStatus" id="transectionStatus">
                                <option value="1">Paid</option>
                                <option value="0">Processing</option>
         
                            </select>
                        </div>
                        <div class="input-box mb-4 align-items-center">
                            <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0">Review Remark</label>
                           <textarea  type="text" name="reviewRemark" id="reviewRemark" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary p-2 px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-2 px-4 fs-14 rounded-0" id="btnRemarkReview">Remark Review</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
	<!-- Data Tables JS -->
	<script src="{{URL::asset('assets/admin/plugins/datatable/datatables.min.js')}}"></script>
	<script src="{{URL::asset('assets/admin/plugins/sweetalert/sweetalert2.all.min.js')}}"></script>
	<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js" type="text/javascript"></script>
	<script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js" type="text/javascript"></script>
	<script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js" type="text/javascript"></script>
	<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js" type="text/javascript"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js" type="text/javascript"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js" type="text/javascript"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js" type="text/javascript"></script>
	<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js" type="text/javascript"></script>
	<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js" type="text/javascript"></script>

	<script type="text/javascript">
        let loading = `<span class="loading">
            <span style="background-color: #fff;"></span>
            <span style="background-color: #fff;"></span>
            <span style="background-color: #fff;"></span>
        </span>`;
        $(document).ready(function () {
			@if(session()->has('success'))
				toastr.options = {
					"closeButton": true,
					"progressBar": true,
					"timeOut": "5000",
				};
				toastr.success("{{ session('success') }}");
			@endif
        });

		$(function () {
			"use strict";
			$(document).ready(function() {
				var table = $('#listProductsTable').DataTable({
					"lengthMenu": [[25, 50, 100, -1], [25, 50, 100, "All"]],
					responsive: true,
					processing: false,
					serverSide: false
				});
    		});
        });

        function withdrawReview(withdraw, member, account, time) {
            
   
            member = member ?? {}; // fallback to empty object
        
            console.log(member);
        
            // Reset form
            $('#withdrawalForm')[0].reset();
        
            // Set withdrawal details
            $('#withdrawalForm #withdraw_id').val(withdraw.id ?? '');
            $('#withdrawalForm #withAmount').text(withdraw.amount ?? '');
            $('#withdrawalForm #transectionStatus').val(withdraw.status ?? '');
        
            // Set member details
  
        
            // Handle account type: bank or mobile
            if (withdraw.type === 'bank') {
                $('#mobileAccount').hide();
                $('#bankAccount').show();
        
                $('#withdrawalForm #accHolderName').val(account.accHolderName ?? '');
                $('#withdrawalForm #accNumber').val(account.accNumber ?? '');
                $('#withdrawalForm #bankName').val(account.bankName ?? '');
                $('#withdrawalForm #branceName').val(account.branceName ?? '');
                $('#withdrawalForm #routingNumber').val(account.routingNumber ?? '');
            } else {
                $('#mobileAccount').show();
                $('#bankAccount').hide();
                $('#withdrawalForm #mobileAccName').val(account.mobileAccName ?? '');
                $('#withdrawalForm #mobileAccNumber').val(account.mobileAccNumber ?? '');
            }
        
            // Common values
            $('#withdrawalForm #type').val(withdraw.type ?? '');
            $('#withdrawalForm #member').val(member.name ?? '');
            $('#withdrawalForm #appTime').val(time ?? '');
        
            // Show the modal
            $('#withdrawalModal').modal('show');
        }

             
        $(document).ready(function () {
            $('#withdrawalForm').on('submit', function (e) {
                e.preventDefault();
                let $submitBtn = $('#btnRemarkReview');
                $submitBtn.prop('disabled', true);
                $submitBtn.html(loading);

                let formData = new FormData(this);
                $.ajax({
                    url: "{{ route('admin.remark-review') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                  
                        $submitBtn.html('Remark Review');
                        toastr.success(response.message);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    },
                    error: function (xhr) {
                        $submitBtn.prop('disabled', false);
                        $submitBtn.html('Remark Review');
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            let errorMessage = Object.values(errors)
                                .map((error) => error.join(', '))
                                .join('\n');
                            toastr.error(errorMessage || "An error occurred. Please try again.");
                        } else {
                            toastr.error("An error occurred. Please try again.");
                        }
                    }
                });
            });
        });
        
        $(document).ready(function () {
            $('#withdrawSearchForm').on('submit', function (e) {
                e.preventDefault();
                let $submitBtn = $('#btnwitdrawSearch');
                $submitBtn.prop('disabled', true);
                $submitBtn.html(loading); 
        
                let formData = new FormData(this);
                $.ajax({
                    url: "{{ route('admin.withdraw-search') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        $submitBtn.prop('disabled', false);
                        $submitBtn.html('Query');
        
                        toastr.success(response.message);
        
                        if (response.status == 'success') {
                            let rows = '';
    
                            $('#withdrawTable').html(response.html);
                        } else {
                            $('#withdrawTable').html(`<tr><td colspan="8">Data not found</td></tr>`);
                        }
                    },
                    error: function (xhr) {
                        $submitBtn.prop('disabled', false);
                        $submitBtn.html('Query');
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            let errorMessage = Object.values(errors)
                                .map((error) => error.join(', '))
                                .join('\n');
                            toastr.error(errorMessage || "An error occurred. Please try again.");
                        } else {
                            toastr.error("An error occurred. Please try again.");
                        }
                    }
                });
            });
        });

        function cancelWithdrawAmount(withdrawId, amount) {
            
            Swal.fire({
                title: 'Are you sure?',
                html: `You are about to cancel a withdrawal of <span style="color: red;font-weight:bold;">$${amount}</span>. This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, cancel it!',
                cancelButtonText: 'No, keep it',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.withdraw-cancel") }}', 
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id: withdrawId
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire('Cancelled!', response.message, 'success').then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Failed!', response.message || 'Unable to cancel.', 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'An error occurred while canceling the withdrawal.', 'error');
                        }
                    });
                }
            });
        }
    </script>

	
	
@endsection 
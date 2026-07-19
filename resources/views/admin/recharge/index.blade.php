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
                <h3 class="fs-15 fw-bold">Recharge Success : <span class="text-success fw-bold">{{$recharges->where('status',1)->sum('amount')}}</span></h3> &nbsp;&nbsp;&nbsp;
                <h3 class="fs-15 fw-bold">Recharge Processing : <span class="text-danger fw-bold">{{$recharges->where('status',0)->sum('amount')}}</span></h3>
            </div>
            <div class="card border-0 mt-4">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Rcharge Management') }}</h3>
                </div>
                 <div class="card-body p-6">
                    <form id="rechargeSearchForm" method="post" action="javascript:void(0)">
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
                                <label for="mobile_number" class="form-label fs-12  mb-0 me-2 mb-0">Payment type</label>
                                <select class="form-control" id="paymentMethod" name="paymentMethod">
                                    <option value="">Select type</option>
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
                                <button type="submit" class="btn btn-primary rounded-0 ms-auto mx-1" id="btnRechargeSearch">Query</button>
               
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
										<th width="10%">{{ __('Member Phone') }}</th> 
										<th width="10%">{{ __('Member') }}</th>		
										<th width="10%">{{ __('Amount') }}</th> 		
										<th width="10%">{{ __('Payment method') }}</th> 		
										<th width="10%">{{ __('Transection Status') }}</th>
										<th width="7%" colspan="2">{{ __('Operations') }}</th>        	      	
									</tr>
								</thead>
								<tbody id="rechargeTable">
							    @foreach($recharges as $key=> $recharge)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $recharge->member->uaccid ?? '' }}</td>
                                        <td>{{ $recharge->member->mobileNumber ?? '' }}</td>
                                        <td>{{ $recharge->member->name ?? '' }}</td>
                                        <td>{{ $recharge->amount ?? '' }}</td>
                                        <td>{{ $recharge->type ?? '' }}</td>
                                        
                                        
                                        <td>
                                      
                                                <span class="badge bg-primary p-2">Paid</span>
                                        
                                        </td>
                                        @php
                                            $time = $recharge->created_at->format('Y-m-d H:i:s');
                                        @endphp
                                        <td>
                                            @if(!$recharge->remark)
                                            <a href="javascript:void(0)" onclick='rechargeReview(@json($recharge), @json($time))' class="badge bg-primary p-4">Recharge Review</a>
                                            @else
                                                {{$recharge->remark}}
                                            @endif
                                        </td>
                                        
                                    </tr>
                                @endforeach 
							</tbody>
						</table>
						{{ $recharges->links() }}

                    </div>						
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Reset Modal -->
<div class="modal fade" id="rechargeModal" tabindex="-1" aria-labelledby="rechargealLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fs-18" id="rechargealLabel">Recharge Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="rechargeForm" method="post" action="javascript:void(0)">
                    @csrf
                    <input type="hidden" name="recharge_id" id="recharge_id">
                    <div class="row">
                         <div class="input-box mb-4 align-items-center">
                            <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0">Amount</label>
                           <p class="text-success fw-bold" id="withAmount"></p>
                        </div>
                        <div class="input-box mb-4 align-items-center">
                            <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0">Name</label>
                            <input type="text" name="name" id="name" class="form-control" readonly>
                        </div>
                        <div class="input-box mb-4 align-items-center">
                            <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0">Phone Number</label>
                            <input type="number" name="phone" id="phone" class="form-control" readonly>
                        </div>
                  
                        <div class="input-box mb-4 align-items-center">
                            <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0" >Bank Name</label>
                            <input type="text" name="type" id="type" class="form-control" readonly>
                        </div>
                        <div class="input-box mb-4 align-items-center">
                            <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0">Member</label>
                            <input type="text" name="member" id="member" class="form-control" readonly>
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

        function rechargeReview(recharge,time){
            $('#rechargeForm')[0].reset();
            $('#rechargeForm #recharge_id').val(recharge.id);
            $('#rechargeForm #withAmount').text(recharge.amount);
            $('#rechargeForm #transectionStatus').val(recharge.status);
      
            $('#rechargeForm #name').val(recharge.member.name);
            $('#rechargeForm #phone').val(recharge.member.mobileNumber);
           
            $('#rechargeForm #type').val(recharge.type);
            $('#rechargeForm #member').val(recharge.member.name);
            console.log(recharge.created_at);
            $('#rechargeForm #appTime').val(time);
            $('#rechargeModal').modal('show');
        }
             
        $(document).ready(function () {
            $('#rechargeForm').on('submit', function (e) {
                e.preventDefault();
                let $submitBtn = $('#btnRemarkReview');
                $submitBtn.prop('disabled', true);
                $submitBtn.html(loading);

                let formData = new FormData(this);
                $.ajax({
                    url: "{{ route('admin.remark-rechargereview') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        $submitBtn.prop('disabled', false);
                        $submitBtn.html('Remark Review');
                        toastr.success(response.message);
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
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
            $('#rechargeSearchForm').on('submit', function (e) {
                e.preventDefault();
                let $submitBtn = $('#btnRechargeSearch');
                $submitBtn.prop('disabled', true);
                $submitBtn.html(loading); 
        
                let formData = new FormData(this);
                $.ajax({
                    url: "{{ route('admin.recharge-search') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        $submitBtn.prop('disabled', false);
                        $submitBtn.html('Remark Review');
        
                        toastr.success(response.message);
        
                        if (response.status == 'success') {
                            let rows = '';
    
                            response.data.forEach((recharge, index) => {
                                console.log(recharge);
                                rows += `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>${recharge.member?.uaccid ?? ''}</td>
                                        <td>${recharge.amount ?? ''}</td>
                                        <td>${recharge.type ?? ''}</td>
                                        <td>${recharge.member?.mobileNumber ?? ''}</td>
                                        <td>${recharge.member?.name ?? ''}</td>
                                       
                                        <td>
                                            ${recharge.status == 1 
                                                ? '<span class="badge bg-primary p-2">Paid</span>' 
                                                : '<span class="badge bg-danger p-2">Processing</span>'
                                            }
                                        </td>
                                        <td>
                                            ${!recharge.remark 
                                                ? `<a href="javascript:void(0)" onclick='rechargeReview(${JSON.stringify(recharge)}, "${recharge.created_at}")' class="badge bg-primary p-4">rechargeal Review</a>` 
                                                : recharge.remark
                                            }
                                        </td>
                                    </tr>`;
                            });
                     
                            $('#rechargeTable').html(rows);
                        } else {
                            $('#rechargeTable').html(`<tr><td colspan="8">Data not found</td></tr>`);
                        }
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

	</script>
@endsection 
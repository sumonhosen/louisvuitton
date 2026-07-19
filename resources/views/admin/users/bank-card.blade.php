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
            <div class="card border-0 mt-4">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Bank Card Management') }}</h3>
                </div>
                 <div class="card-body p-6">
                    <form id="bankcardSearchForm" method="post" action="javascript:void(0)">
                        @csrf
                        <div class="row">
                            <div class="input-box mb-4 col-4 d-flex align-items-center">
                                <label for="user_id" class="form-label fs-12  mb-0 me-2 mb-0">Member ID</label>
                                <input type="text" class="form-control" id="memberId" name="memberId"  placeholder="Enter User ID">
                            </div>
                            <div class="input-box mb-4 col-4 d-flex align-items-center">
                                <label for="mobile_number" class="form-label fs-12  mb-0 me-2 mb-0">Account Number</label>
                                <input type="text" class="form-control"  name="accountNumber" id="accountNumber" placeholder="Enter Mobile Number">
                            </div>
                      
                            <div class="input-box mb-4 col-3 d-flex align-items-center">
                                <button type="submit" class="btn btn-primary rounded-0 ms-auto mx-1" id="btnBankcardSearch">Query</button>
               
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
										<th width="10%">{{ __('Name') }}</th>
						
										<th width="10%">{{ __('Payment Method Type') }}</th> 	
										<th width="10%">{{ __('Wallet Type') }}</th> 	
										<th width="10%">{{ __('Account Name') }}</th> 	
										<th width="10%">{{ __('Account Phone Number') }}</th> 	
										<th width="10%">{{ __('Holder Name') }}</th>
										<th width="10%">{{ __('Account Number') }}</th>
										<th width="10%">{{ __('Bank Name') }}</th>
									    <th width="10%">{{ __('Branch Name') }}</th>
									    <th width="10%">{{ __('Routing Number') }}</th>
										<th width="10%">{{ __('Status') }}</th> 				    						           							    						           								    						           	
										<th width="7%" colspan="2">{{ __('Operations') }}</th>        	      	
									</tr>
								</thead>
								
								<tbody id="bankcardTable">
		
							    @foreach($bank_cards as $key=> $card)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                           
                                        <td>{{ $card->member->uaccid ?? '' }}</td>
                                        <td>{{ $card->member->name ?? '' }}</td>
                                        <td><span class="badge bg-primary p-2"> {{ $card->type ?? '' }}</span></td>
                                        <td><span class="text-danger p-2"> {{ $card->walletType ?? '' }}</span></td>
                                        <td>{{ $card->mobileAccName ?? '' }}</td>
                                        <td>{{ $card->mobileAccNumber ?? '' }}</td>
                                        <td>{{ $card->accHolderName ?? '' }}</td>
                                        <td>{{ $card->accNumber ?? '' }}</td>
                                         <td>{{ $card->bankName ?? '' }}</td>
                                         <td>{{ $card->branceName ?? '' }}</td>
                                         <td>{{ $card->routingNumber ?? '' }}</td>
                                        
                                        <td>
                                        
                                                <span class="badge bg-primary p-2">Approved</span>
                                        
                                        </td>
                                        <td>
                                           <a href="javascript:void(0)" onclick="bankCard({{$card}})" class="btn btn-primary fs-12 p-2" style="border-radius:50%; min-width:20px;">
                                                <i class="fa fa-pencil fs-12"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach  
							</tbody>
						</table>
                    </div>						
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Reset Modal -->
<div class="modal fade" id="bankcardModal" tabindex="-1" aria-labelledby="bankcardModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="fs-15 " id="bankcardModalLabel">Bank Card Update</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="bankcardForm">
                    <input type="hidden" name="bankId" id="bankId">
                    <div class="row">
                        <div class="input-box mb-4 align-items-center">
                            <label for="mobile_number" class="form-label fs-12 fw-bold mb-0 me-2 mb-0">Bank Type</label>

                             <select id="type" name="type" required class="form-control">
                                 <option value="wallet">Wallet</option>
                                 <option value="bank">Bank</option>
                             </select>
                        </div>
                        <div id="mobileAccount" style="display:none;">
                            <div class="input-box mb-4 align-items-center">
                                <label for="mobileAccName" class="form-label fs-12 fw-bold mb-0">Mobile Account Name</label>
                                <input type="text" name="mobileAccName" id="mobileAccName" class="form-control">
                            </div>
                            <div class="input-box mb-4 align-items-center">
                                <label for="mobileAccNumber" class="form-label fs-12 fw-bold mb-0">Mobile Account Number</label>
                                <input type="text" name="mobileAccNumber" id="mobileAccNumber" class="form-control">
                            </div>
                            <div class="input-box mb-4 align-items-center">
                                <label for="walletType" class="form-label fs-12 fw-bold mb-0">Wallet Type</label>
                                <input type="text" name="walletType" id="walletType"  class="form-control">
                            </div>
                        </div>
                        <div id="bankAccount" style="display:none;">
                            <div class="input-box mb-4 align-items-center">
                                <label for="accHolderName" class="form-label fs-12 fw-bold mb-0">Account Holder Name</label>
                                <input type="text" name="accHolderName" id="accHolderName" class="form-control">
                            </div>
                            <div class="input-box mb-4 align-items-center">
                                <label for="accNumber" class="form-label fs-12 fw-bold mb-0">Account Number</label>
                                <input type="text" name="accNumber" id="accNumber" class="form-control">
                            </div>
                            <div class="input-box mb-4 align-items-center">
                                <label for="bankName" class="form-label fs-12 fw-bold mb-0">Bank Name</label>
                                <input type="text" name="bankName" id="bankName" class="form-control">
                            </div>
                            <div class="input-box mb-4 align-items-center">
                                <label for="branceName" class="form-label fs-12 fw-bold mb-0">Branch</label>
                                <input type="text" name="branceName" id="branceName" class="form-control">
                            </div>
                            
                            <div class="input-box mb-4 align-items-center">
                                <label for="routingNumber" class="form-label fs-12 fw-bold mb-0">Routing Number</label>
                                <input type="text" name="routingNumber" id="routingNumber" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary p-2 px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-2 px-4 fs-14 rounded-0" id="btnBankcard">Update</button>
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
        
        let loading = `<span class="loading">
            <span style="background-color: #fff;"></span>
            <span style="background-color: #fff;"></span>
            <span style="background-color: #fff;"></span>
        </span>`;

        $('#type').on('change', function () {
            if ($(this).val() === 'bank') {
                $('#mobileAccount').hide();
                $('#bankAccount').show();
            } else {
                $('#mobileAccount').show();
                $('#bankAccount').hide();
            }
        });

 
        function bankCard(bank){
            
            $('#bankcardForm')[0].reset();
            $('#bankcardModal #bankId').val(bank.id);
            
            console.log(bank);
            
            if(bank.type=='bank'){
                $('#mobileAccount').hide();
                $('#bankAccount').show();
            }else{
                $('#mobileAccount').show();
                $('#bankAccount').hide();
                $('#bankcardForm #mobileAccName').val(bank.mobileAccName);
                $('#bankcardForm #walletType').val(bank.walletType);
                $('#bankcardForm #mobileAccNumber').val(bank.mobileAccNumber);
            }
            
            $("#bankcardForm #type").val(bank.type).change();
            $('#bankcardForm #accHolderName').val(bank.accHolderName);
            $('#bankcardForm #accNumber').val(bank.accNumber);
            $('#bankcardForm #bankName').val(bank.bankName);
            $('#bankcardForm #branceName').val(bank.branceName);
            $('#bankcardForm #routingNumber').val(bank.routingNumber);
            
            $('#bankcardModal').modal('show');
        }
        
        $(document).ready(function () {
            $('#bankcardForm').on('submit', function (e) {
                e.preventDefault();
                let $submitBtn = $('#btnBankcard');
                $submitBtn.prop('disabled', true);
                $submitBtn.html(loading);

                let formData = new FormData(this);
                $.ajax({
                    url: "{{ route('admin.bankcard-update') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        // $submitBtn.prop('disabled', false);
                        $submitBtn.html('Update');
                        toastr.success(response.message);
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    },
                    error: function (xhr) {
                        $submitBtn.prop('disabled', false);
                        $submitBtn.html('Update');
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
        
        

          $(document).on('submit', '#bankcardSearchForm', function (e) {
                e.preventDefault();

                let $form = $(this);
                let $submitBtn = $('#btnBankcardSearch');
                $submitBtn.prop('disabled', true).html(loading);

                let formData = new FormData(this);

                $.ajax({
                    url: "{{route('admin.bankcard-search')}}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) { 
                        
                    $submitBtn.prop('disabled', false).html('Query');
                
                    if(response.status === 'success'){
                        let bankcard = response.data;
                        let key = 1;
                
                        $('#bankcardTable').html(`
                            <tr>
                                <td>${key}</td>
                                <td>${bankcard.member?.uaccid || ''}</td>
                                <td>${bankcard.member?.name || ''}</td>
                                <td><span class="badge bg-primary p-2">${bankcard.type || ''}</span></td>
                                <td>${bankcard.mobileAccName || ''}</td>
                                <td>${bankcard.mobileAccNumber || ''}</td>
                                <td>${bankcard.accHolderName || ''}</td>
                                <td>${bankcard.accNumber || ''}</td>
                                <td>${bankcard.bankName || ''}</td>
                                <td>${bankcard.branceName || ''}</td>
                                <td>${bankcard.routingNumber || ''}</td>
                                <td><span class="badge bg-primary p-2">Approved</span></td>
                                <td>
                                    <a href="javascript:void(0)" onclick='bankCard(${JSON.stringify(bankcard)})' class="btn btn-primary fs-12 p-2" style="border-radius:50%; min-width:20px;">
                                        <i class="fa fa-pencil fs-12"></i>
                                    </a>
                                </td>
                            </tr>
                        `);
                    } else {
                        $('#bankcardTable').html(`<tr><td colspan="13" class="text-center">No data found</td></tr>`);
                    }
                }
            });
        });
	</script>
@endsection 
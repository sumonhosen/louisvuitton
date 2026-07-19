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
        .custom-dropdown-width {
            min-width: 200px; /* Adjust as needed */
            width: max-content;
        }

	</style>
@endsection

@section('page-header')
	<!-- PAGE HEADER -->
	<div class="page-header mt-5-7 justify-content-center">
		<div class="page-leftheader text-center">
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
                    <h3 class="card-title">{{ __('Member Management') }}</h3>
                </div>
                <div class="card-body p-6">
                    <form id="memberSearchForm" method="post" action="javascript:void(0)">
                        @csrf
                        <div class="row">
                            <div class="input-box mb-4 col-3 d-flex align-items-center">
                                <label for="user_id" class="form-label fs-12  mb-0 me-2 mb-0">User ID</label>
                                <input type="text" class="form-control" id="memberId" name="memberId"  placeholder="Enter User ID">
                            </div>
                            <div class="input-box mb-4 col-3 d-flex align-items-center">
                                <label for="mobile_number" class="form-label fs-12  mb-0 me-2 mb-0">Mobile Number</label>
                                <input type="text" class="form-control"  name="mobile" id="mobile" placeholder="Enter Mobile Number">
                            </div>
                            <div class="input-box mb-4 col-3 d-flex align-items-center">
                                <label for="name" class="form-label fs-12 mb-0 me-2 mb-0">Name</label>
                                <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name">
                            </div>
                            <div class="input-box mb-4 col-3 d-flex align-items-center">
                                <button type="submit" class="btn btn-primary rounded-0 ms-auto mx-1" id="btnMemberSearch">Query</button>
                                <button type="button" class="btn btn-light rounded-0 ms-auto  mx-1" data-bs-toggle="modal" data-bs-target="#memberModal">
                                    Add
                                </button>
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
					<div class="box-content">
						<!-- DATATABLE -->
						<div class="table-responsive">
                            <table id="listUsersTable" class="table table-bordered dataTable w-100">
								<thead>
									<tr>	
										<th width="5%">{{ __('SL No.') }}</th> 		
										<th width="8%">{{ __('user ID') }}</th> 		
										<th width="8%">{{ __('Mobile code area') }}</th> 		
										<th width="8%">{{ __('Mobile No.') }}</th> 
                                        <th width="5%">{{ __('Name') }}</th> 			
                                        <th width="8%">{{ __('Invitation Code') }}</th> 
                                        <th width="8%">{{ __('Refer By') }}</th>
                                        <th width="8%">{{ __('Credit Score') }}</th>
                                        <th width="8%">{{ __('User Level') }}</th>			
                                        <th width="8%" colspan="3">{{ __('Withdraw Setting') }}</th>			
										<th width="5%">{{ __('Transesction Password') }}</th> 		
										<th width="3%">{{ __('Parent ID') }}</th>	
										<th width="5%">{{ __('Withdrawal Password') }}</th>
								        <th width="5%" colspan="3">{{ __('Member Password') }}</th>
								        
										<th width="2%">{{ __('Total member recharge') }}</th>
                                        <th width="2%">{{ __('Total member withdraws') }}</th>								          	
																	          	
										<th width="3%">{{ __('Member Orders') }}</th>	
										<th width="3%">{{ __('Comission') }}</th>
									    <th width="3%">{{ __('Withdraw') }}</th>
									    <th width="3%">{{ __('Bonus Amount For Orders') }}</th>
									    <th width="3%">{{ __('Total Order') }}</th>
										<th width="3%">{{ __('Amount') }}</th>
										<th width="3%">{{ __('Hold Amount') }}</th>
										
										<th width="3%">{{ __('Bonus') }}</th>
										
				
										<th width="30%" colspan="4" class="text-center">{{ __('Operations') }}</th> 
										<th width="3%" colspan="3">{{ __('IP Info') }}</th>
									</tr>
								</thead>
								<tbody id="memeberTable">
    								    
    							    @foreach($members as $key=>$member)
                                        <tr>
                                            <td>{{ $key+1 }}</td>
                                            <td>{{ $member->uaccid }}</td>
                                            <td>{{ $member->mobileCode ?? '' }}</td>
                                            <td>{{ $member->mobileNumber ?? '' }}</td>
                                            <td>{{ $member->name ?? '' }}</td>
                                            <td>{{ $member->invitationCode ?? '' }}</td>
                                            <td>{{ $member->referBy ?? '' }}</td>
                                            <td>
                                                {{ $member->creditScore ?? '' }}<br>
                                                <a href="javascript:void(0)" 
                                                    onclick="creditScore({{ $member->id }}, '{{ $member->creditScore }}')" 
                                                    class="btn btn-primary fs-12 rounded-0" 
                                                    style="border-radius:50%; min-width:20px;">Score</a>
                                            </td>
                          
                                            <td>
                                                <a href="javascript:void(0)" 
                                                onclick="memberLevel({{ $member->id }}, '{{ $member->memberLevel }}')" 
                                                class="btn btn-danger fs-12" 
                                                style="border-radius:50%; min-width:20px;">
                                                    <i class="fa fa-eraser"></i>
                                                </a>
                                            
                                            </td>
                                            {{--<td>{{ $member->isSingular }}</td>
                                            <td> 
                                                <a href="javascript:void(0)" class="btn btn-primary btn-lg p-1 rounded-0" onclick="modifySingular({{ $member->id }}, '{{ $member->isSingular }}')"  style="min-width:23px;">Modify</a>
                                            </td> --}}
                                            
                                           <td>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input px-5 py-3 withdraw-switch" 
                                                        type="checkbox"  id="withdrawSwitch{{$member->id ?? 1}}" 
                                                        {{ ($member->isWithdraw)?'checked':''}} data-id="{{$member->id ?? ''}}" >
                                                
                                                </div>
                                            </td>
    
                                            
                                            <td>{{ $member->transactionPassword }}</td>
                                 
                                            <td>{{ $member->parentId }}</td>
                                            <td>{{ $member->parentId }}</td>    
                                         
                                            <td>{{ $member->reputationPoint }}</td>
                                            <td>{{ $member->withdrawPassword }}</td>
                                            <td>
                                                <a href="javascript:void(0)" 
                                                   onclick="updatePass('{{ $member->id }}')" 
                                                   class="btn btn-sm btn-primary">
                                                   Change Password
                                                </a>
                                            </td>
                                      
                                            <td></td>
                                            <td></td>
                                            
                                            <td></td>
                                            <td></td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center align-items-center gap-2">
                                                    <span class="text-danger fw-bold newOrder" data-id="{{ $member->id }}">{{ $member->noOfOrder }}</span>
                                                    <a href="javascript:void(0)" onclick="resetOrder({{ $member->id }})"
                                                       class="btn btn-primary rounded-0 d-flex align-items-center justify-content-center p-1"
                                                       style="min-width: 25px; height: 25px;">
                                                        <i class="fa fa-eraser fs-14"></i>
                                                    </a>
                                                </div>
                                            </td>
                                            <td>{{ $member->comission }}</td>
                                            <td>{{ $member->total_withdraw }}</td>
                                   
                           
                                            <td>
                                               <div class="d-flex align-items-center gap-2">
                                                    <span class="fw-bold newBonus" data-id="{{ $member->id }}">{{ $member->bonusBalance }}</span>
                                                    <a href="javascript:void(0)" style="min-width:72px;"
                                                       onclick="bonusAmount({{ $member->id }})"
                                                       class="btn btn-primary btn-sm px-2 py-1 rounded-0">
                                                       Add
                                                    </a>
                                                </div>
                                            </td>
                                            <td>{{ $member->total_order }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="fw-bold rechargeBalance" data-id="{{ $member->id }}">{{ $member->balance }}</span>
                                                    <a href="javascript:void(0)" style="min-width:72px;"
                                                       onclick="addAmount({{ $member->id }})"
                                                       class="btn btn-primary btn-sm px-2 py-1 rounded-0">
                                                       Recharge
                                                    </a>
                                                </div>
                                            </td>
                                            <td>{{ $member->pendingBalance}}</td>
                                            
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    
                                                    <a href="javascript:void(0)" style="min-width:72px;"
                                                       onclick="addAmountBonus({{ $member->id }})"
                                                       class="btn btn-primary btn-sm px-2 py-1 rounded-0">
                                                       Bonus
                                                    </a>
                                                </div>
                                            </td>
    
    
                                            <td>
                                                <a href="javascript:void(0)"
                                                   onclick="editMember(
                                                       '{{ $member->id }}',
                                                       '{{ addslashes($member->mobileCode) }}',
                                                       '{{ addslashes($member->mobileNumber) }}',
                                                       '{{ addslashes($member->name) }}',
                                                       '{{ addslashes($member->email) }}',
                                                       '{{ addslashes($member->rawPassword) }}',
                                                       '{{ addslashes($member->transactionPassword) }}',
                                                       '{{ addslashes($member->memberNote) }}',
                                                       '{{ $member->parentId }}',
                                                       '{{ $member->reputationPoint }}'
                                                   )"
                                                   class="btn btn-primary fs-12 p-2"
                                                   style="border-radius:50%; min-width:20px;">
                                                    <i class="fa fa-pencil fs-12"></i>
                                                </a>
                                            </td>
    
                                            
                                            <td>
                                                <a href="{{ route('admin.uninon-setting',$member->id)}}" style="min-width:120px;" class="btn btn-primary btn-lg p-1 m-1 w-40 rounded-0">Union List Setting</a>      
                                            </td>
                                            <td> <span class="fw-bold frozenUnfrozen {{ $member->status == 0 ? 'text-danger' : 'text-success' }}" data-id="{{ $member->id }}">{{ ($member->status==0) ? 'Frozen':'Unfrozen' }}</span></td>
                                            <td>
                                                <div class="dropdown">
                                                    <a href="javascript:void(0)"
                                                    class="btn btn-light rounded-0 ms-auto mx-1 fs-15 dropdown-toggle"
                                                    id="dropdownMenuButton"
                                                    data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                        More
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end custom-dropdown-width" style="min-width: 220px !important;padding:2.2rem 9px !important;" aria-labelledby="dropdownMenuButton">
                                                        <li>
                                                            <a class="dropdown-item fs-16 py-3 px-3" href="javascript:void(0)" onclick="fozUnfrozenMember({{$member->id}})">
                                                                 <span class="frozenUnfrozenText {{ ($member->status==0) ? 'text-success' :'text-danger' }} " data-id="{{ $member->id }}">{{ ($member->status==0) ? 'Unfrozen' :'Frozen' }}</span>  Member
                                                            </a>
                                                        </li>   
                                                        <li>
                                                            <a class="dropdown-item fs-16 py-3 px-3" href="{{route('admin.user-delete',$member->id)}}" onclick="return confirm('Are you delete this member')">
                                                                Delete Member
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                            @php
                                                $ip_record = null;
                                                $countryName = '';
                                                $cityName = '';
                                                $ip = $member->ip_addr;
                                            
                                                if (!empty($ip)) {
                                                    try {
                                                        $ip_record = $ip_reader->city($ip);
                                                        $countryName = $ip_record->country->name ?? '';
                                                        $cityName = $ip_record->city->name ?? '';
                                                    } catch (\Exception $e) {
                                                        $countryName = 'Unknown';
                                                        $cityName = 'Unknown';
                                                    }
                                                }
                                            @endphp
                                            
                                            <td>{{ $ip ?? 'N/A' }}</td>
                                            <td>{{ $countryName }}</td>
                                            <td>{{ $cityName }}</td>
                                        </tr>
                                    @endforeach 
    							</tbody>
    						</table>
    						{{ $members->links() }}
    
                        <div>
                    </div> <!-- END BOX CONTENT -->
                </div>
            </div>
        </div>
    </div>

@include('admin.users.user-modal')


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

		$(function () {

			"use strict";
			
			$(document).ready(function() {
				var table = $('#listUsersTable').DataTable({
					"lengthMenu": [[25, 50, 100, -1], [25, 50, 100, "All"]],
					responsive: true,
					processing: false,
					serverSide: false
				});
    		});
		});
	</script>

    <script>

        let loading = `<span class="loading">
                <span style="background-color: #fff;"></span>
                <span style="background-color: #fff;"></span>
                <span style="background-color: #fff;"></span>
            </span>`;

            // Delete function
        function deleteManager(id) {
            if (confirm('Are you sure you want to delete?')) {
                $.ajax({
                    url: "https://twblbd.org/admin/manager/delete/:id".replace(':id', id),
                    type: "POST",
                    data: {_token: "VPFsJzcVXfkv2EVcCKbZ8GH7BZYBbYMNuoqgBTQq"},
                    success: function (response) {
                        toastr.success(response.message || "Deleted successfully!");
                        location.reload();
                    },
                    error: function () {
                        toastr.error("An error occurred. Please try again.");
                    }
                });
            }
        }
        
        function allowTakeOrder(id,allowOrderNo){
            $('#allowTakeOrderForm')[0].reset();
            $('#allowTakeOrderModal #memberId').val(id);
            $('#allowTakeOrderModal #allowOrderNo').val(allowOrderNo);
            $('#allowTakeOrderModal').modal('show');
        }

        
        let resetMemberId = null;

        function resetOrder(memberId) {
            
            $('#resetOrderForm')[0].reset();
            $('#resetOrderModal #memberId').val(memberId);

            $('#resetOrderModal').modal('show');
            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }, // Laravel CSRF token
                url: "{{ route('admin.show-rechargeAmount') }}",
                method: "POST",
                data: { member_id: memberId },
                success: function(response) {
                    let stepValue = response.data.is_trail;  
                    $('#resetOrderModal #orderGrab').val(stepValue).change();
                    $('#resetOrderModal #noOfOrder').val(response.data.noOfOrder);
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                }
            });
        }

        
        function fozUnfrozenMember(member_id) {
            $('#memberFozUnfrozenModal').modal('show');
            $('#memberFozUnfrozenForm')[0].reset();
            $('#memberFozUnfrozenForm #memberId').val(member_id);
        
            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }, // Laravel CSRF token
                url: "{{ route('admin.show-rechargeAmount') }}",
                method: "POST",
                data: { member_id: member_id },
                success: function(response) {
                    if(response.data.status==0){
                        frozeUnfroze = 'Unfrozen';
                    }else{
                        frozeUnfroze = 'Frozen'
                    }
                    $('#memberFozUnfrozenModal #frozeUnforzenShow').text(frozeUnfroze);
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                }
            });
        }
        
        
        function creditScore(member_id, score) {
            $('#creditScoreForm')[0].reset();
            $('#creditScoreModal #memberId').val(member_id);
            $('#creditScoreModal #score').val(score); // this sets the correct option
            $('#creditScoreModal').modal('show');
        }
        
        function memberLevel(member_id, level) {
            $('#memberLevelForm')[0].reset();
            $('#memberLevelModal #memberId').val(member_id);
            $('#memberLevelModal').modal('show');
               $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "{{ route('admin.show-rechargeAmount') }}",
                method: "POST",
                data: { member_id: member_id },
                success: function(response) {
                    $('#memberLevelModal #level').val(response.data.memberLevel); 
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                }
            });
        }
        function modifySingular(member_id, level) {
            $('#modifySingularForm')[0].reset();
            $('#modifySingularModal #memberId').val(member_id);
            $('#modifySingularModal #isSingular').val(level); // this sets the correct option
            $('#modifySingularModal').modal('show');
        }
        
        
        function bonusAmount(member_id) {
            $('#bonusModal').modal('show');
            $('#bonusForm')[0].reset();
            $('#bonusForm #memberId').val(member_id);
            
             $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }, // Laravel CSRF token
                url: "{{ route('admin.show-rechargeAmount') }}",
                method: "POST",
                data: { member_id: member_id },
                success: function(response) {
                    $('#bonusForm #amount').val(response.data.bonusBalance); 
                    $('#bonusForm #bonusOrderNo').val(response.data.bonusOrderNo); 
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                }
            });
        }
        

        function addAmount(member_id) {
            // Reset the form
            $('#addAmountModal').modal('show');
            $('#addAmountForm')[0].reset();
            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }, // Laravel CSRF token
                url: "{{ route('admin.show-rechargeAmount') }}",
                method: "POST",
                data: { member_id: member_id },
                success: function(response) {
                    $('#addAmountModal #amount').val(response.data.balance);
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                }
            });
            $('#addAmountModal #memberId').val(member_id);
        }
        
        
        
        function addAmountBonus(member_id) {
            // Reset the form
            $('#addAmountBonusModal').modal('show');
            $('#addAmountBonusForm')[0].reset();
            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }, // Laravel CSRF token
                url: "{{ route('admin.show-rechargeAmount') }}",
                method: "POST",
                data: { member_id: member_id },
                success: function(response) {
                    $('#addAmountBonusModal #amount').val(response.data.balance);
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                }
            });
            $('#addAmountBonusModal #memberId').val(member_id);
        }
        
        
        

        $(document).ready(function () {
            
            handleAjaxFormSubmit(
                '#creditScoreForm',
                '#btnCreditScore',
                "{{ route('admin.credit-score') }}",
                '#creditScoreModal',
                3000
            );
            
            handleAjaxFormSubmit(
                '#addAmountBonusForm',
                '#btnAddAmountBonus',
                "{{ route('admin.amount-add') }}",
                '#addAmountBonusModal',
                3000
            );
            
            handleAjaxFormSubmit(
                '#resetOrderForm',
                '#btnResetOrder',
                "{{ route('admin.order-reset') }}",
                '#resetOrderModal',
                3000
            );
            
            handleAjaxFormSubmit(
                '#updatePassForm',
                '#btnUpdatePass',
                "{{ route('admin.user-passchange') }}",
                '#updatePassModal',
                3000
            );
            
            handleAjaxFormSubmit(
                '#memberForm',
                '#btnAddMember',
                "{{ route('admin.user-store') }}",
                '#memberModal',
                3000
            );
            
            

            handleAjaxFormSubmit(
                '#memberFozUnfrozenForm',
                '#btnFrozeUnFrozen',
                 "{{ route('admin.froze-unfrozen') }}",
                '#memberFozUnfrozenModal',
            );

            handleAjaxFormSubmit(
                '#allowTakeOrderForm',
                '#btnAllowOrder',
                "{{ route('admin.take-order') }}"
            );

            handleAjaxFormSubmit(
                '#addAmountForm',
                '#btnAddAmount',
                "{{ route('admin.amount-add') }}",
                '#addAmountModal'
            );
            handleAjaxFormSubmit(
                '#bonusForm',
                '#btnAddBonus',
                "{{ route('admin.bonus-add') }}",
                '#bonusModal'
            );
            handleAjaxFormSubmit(
                '#modifySingularForm',
                '#btnSingular',
                "{{ route('admin.modifysingular-add') }}"
            );

            handleAjaxFormSubmit(
                '#memberLevelForm',
                '#btnMemberLevel',
                "{{ route('admin.memberlevel-add') }}"
            );
 
    

        });



        $(document).on('submit', '#memberSearchForm', function (e) {
            e.preventDefault();

            let $form = $(this);
            let $submitBtn = $(btnMemberSearch);
            $submitBtn.prop('disabled', true).html(loading);

            let formData = new FormData(this);

            $.ajax({
                url: "{{route('admin.member-search')}}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) { 
                    
                    $submitBtn.prop('disabled', false).html('Query');
                    
                    if(response.status=='success'){
                        let member = response.data;
                        $('#memeberTable').html(response.html);
                    }else{
                          $('#memeberTable').html(`
                            <tr>
                                <td colspan="24" class="text-center text-danger">Member is not found</td>
                            </tr>`);
                    }
                    toastr.success(response.message);
                },
                error: function (xhr) {
                    $submitBtn.prop('disabled', false).html('Query');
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

        function handleAjaxFormSubmit(formSelector, submitBtnSelector, url, modalSelector = null, reloadDelay = 2000) {
            $(document).on('submit', formSelector, function (e) {
                e.preventDefault();
        
                let $form = $(this);
                let $submitBtn = $form.find(submitBtnSelector); 
                let loadingText = '<i class="fa fa-spinner fa-spin"></i> Saving...'; 
                $submitBtn.prop('disabled', true).html(loadingText);
                
                let memberId = $(formSelector).find('#memberId').val();
                let formData = new FormData(this);
                formData.append('_token', $('meta[name="csrf-token"]').attr('content')); 
        
                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    contentType: false, 
                    processData: false,
                    success: function (response) {
                        toastr.success(response.message);
                        
                        if (submitBtnSelector === '#btnFrozeUnFrozen' && memberId && response.frozeUnfroze !== undefined) {
                            $('.frozenUnfrozen[data-id="' + memberId + '"]').text(response.frozeUnfroze);
                            let frozeunforzeMessage = (response.status == 0) ? 'Unfrozen' : 'Frozen';
                            console.log(frozeunforzeMessage);
                            $('.frozenUnfrozenText[data-id="' + memberId + '"]').text(frozeunforzeMessage);
                        }

                        
                        if (formSelector === '#addAmountForm' && memberId && response.new_balance !== undefined) {
                            let formattedBalance = parseFloat(response.new_balance).toFixed(2).replace(/^0+/, '');
                            $('.rechargeBalance[data-id="' + memberId + '"]').text(formattedBalance);
                        }
                        
                        if (formSelector === '#addAmountBonusForm' && memberId && response.new_balance !== undefined) {
                            let formattedBalance = parseFloat(response.new_balance).toFixed(2).replace(/^0+/, '');
                            $('.rechargeBalance[data-id="' + memberId + '"]').text(formattedBalance);
                        }
         
                        if (formSelector === '#resetOrderForm' && memberId && response.new_order !== undefined) {
                            $('.newOrder[data-id="' + memberId + '"]').text(response.new_order);
                        }
                        
                        if (formSelector === '#bonusForm' && memberId && response.new_bonus !== undefined) {
                            $('.newBonus[data-id="' + memberId + '"]').text(response.new_bonus);
                        }
                        
                        setTimeout(function () {
                            $submitBtn.prop('disabled', false).html('Save');
                            $(modalSelector).modal('hide');
                        }, reloadDelay);
                    },
                    error: function (xhr) {
                        $submitBtn.prop('disabled', false).html('Save');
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
        }
        // rechargeScreenshort
        // btnAddAmount
            
        $('#memberModal').on('hidden.bs.modal', function () {
            $('#memberForm #memberId').val(''); 
            $('#memberForm #mobileCode').val(''); 
            $('#memberForm #mobileNumber').val(''); 
            $('#memberForm #name').val(''); 
            $('#memberForm #email').val(''); 
            $('#memberForm #password').val(''); 
            $('#memberForm #transactionPassword').val(''); 
            $('#memberForm #memberNote').val(''); 
            $('#memberForm #reputationPoint').val('');
            $('#memberForm #parentId').val(''); 
            $('#submitbyModalLabel').text('Create Member');
        });
        
        
        function updatePass(memberId) {
            
            $('#updatePassForm')[0].reset();
            $('#updatePassModal #memberId').val(memberId);

            $('#updatePassModal').modal('show');
            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }, // Laravel CSRF token
                url: "{{ route('admin.show-rechargeAmount') }}",
                method: "POST",
                data: { member_id: memberId },
                success: function(response) {
                    $('#updatePassModal #password').val(response.data.rawPassword);
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                }
            });
        }

        function editMember(id, mobileCode, mobileNumber,
                    name, email, rawPassword, transactionPassword,
                    memberNote, parentId, reputationPoint) {
            $('#memberForm #memberId').val(id != null ? id : ''); 
            $('#memberForm #mobileCode').val(mobileCode != null ? mobileCode : ''); 
            $('#memberForm #mobileNumber').val(mobileNumber != null ? mobileNumber : ''); 
            $('#memberForm #name').val(name != null ? name : ''); 
            $('#memberForm #email').val(email != null ? email : ''); 
            $('#memberForm #password').val(rawPassword != null ? rawPassword : ''); 
            $('#memberForm #transactionPassword').val(transactionPassword != null ? transactionPassword : ''); 
            $('#memberForm #memberNote').val(memberNote != null ? memberNote : ''); 
            $('#memberForm #parentId').val(parentId != null ? parentId : ''); 
            $('#memberForm #reputationPoint').val(reputationPoint != null ? reputationPoint : ''); 
        
            $('#memberModalLabel').text('Edit Member'); 
            $('#memberModal').modal('show');
        }
        

        $(document).on('change', '.withdraw-switch', function () {
            let status = $(this).is(':checked') ? 1 : 0;
            let userId = $(this).data('id');
            
            $.ajax({
                url: "{{ route('admin.withdraw-update') }}",
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    user_id: userId,
                    status: status
                },
                success: function (response) {
                    toastr.success(response.message);
                },
                error: function (xhr) {
                    alert('Something went wrong!');
                    console.error(xhr.responseText);
                }
            });
        });


    </script>
@endsection 
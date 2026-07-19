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
                    <h3 class="card-title">{{ __('Users Management') }}</h3>
                </div>
                <div class="card-body p-6">
                    <form id="userSearchForm" method="post" action="javascript:void(0)">
                        @csrf
                        <div class="row">
                            <div class="input-box mb-4 col-3 d-flex align-items-center">
                                <label for="name" class="form-label fs-12 mb-0 me-2 mb-0">Name</label>
                                <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name">
                            </div>
                            <div class="input-box mb-4 col-3 d-flex align-items-center">
                                <label for="name" class="form-label fs-12 mb-0 me-2 mb-0">Email</label>
                                <input type="email" class="form-control" name="email" id="email" placeholder="Enter Name">
                            </div>
                            <div class="input-box mb-4 col-3 d-flex align-items-center">
                                <button type="submit" class="btn btn-primary rounded-0 ms-auto mx-1" id="btnUserSearch">
                                    <span class="btn-text">Query</span>
                                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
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
            <div class="card border-0 mt-4">
                <div class="card-body p-0">
                   <!-- Card Header -->
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="fs-15 mb-0">{{ __('Users Management') }}</h4>
                        <a href="javascript:void(0);" 
                           class="btn btn-primary btn-sm rounded-0 mx-1" 
                           data-bs-toggle="modal" 
                           data-bs-target="#memberModal">
                            Create
                        </a>
                    </div>
                    
                    <!-- Modal -->
                    <div class="modal fade" id="memberModal" tabindex="-1" aria-labelledby="memberModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                              
                              <!-- Modal Header -->
                                <div class="modal-header">
                                    <h5 class="fw-bold fs-17" id="memberModalLabel">Create User</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                    
                                  <!-- Modal Body -->
                                <div class="modal-body">
                                    <form id="createUserForm" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="name" class="form-label">User Name</label>
                                            <input type="text" name="name" id="name" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">User Email</label>
                                            <input type="email" name="email" id="email" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="mobileNo" class="form-label">Password</label>
                                            <input type="password" name="password" id="password" class="form-control" required>
                                        </div>
                                        <!-- More form fields if needed -->
                                        <button type="submit" class="btn btn-success">Save</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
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
										<th width="5%">{{ __('Name') }}</th> 	
                                        <th width="5%">{{ __('Email') }}</th> 	
										<th width="8%">{{ __('Raw Password.') }}</th> 
                                 
										<th width="30%" colspan="4" class="text-center">{{ __('Operations') }}</th> 							    						           								    						           	   	
									</tr>
								</thead>
								<tbody id="usersTable">
							        @foreach($users as $key=>$user)
                                        <tr>
                                            <td>{{ $key+1 }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email ?? '' }}</td>
                                            <td>{{ $user->rawPassword ?? '' }}</td>
                                            <td class="text-center">
                                                <button 
                                                    class="btn btn-primary btn-sm edit-user-btn" 
                                                    data-id="{{ $user->id }}" 
                                                    data-name="{{ $user->name }}" 
                                                    data-email="{{ $user->email }}" 
                                                    data-password="{{ $user->rawPassword }}"
                                                >Edit</button>
                                            </td>
                                        </tr>
                                    @endforeach 
    							</tbody>
    						</table>
						    {{-- $members->links() --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editUserForm">
                @csrf
                <input type="hidden" name="id" id="user_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" id="user_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" id="user_email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="text" name="password" id="user_password" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update User</button>
                    </div>
                </div>
            </form>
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

        let loading = `<span class="loading">
                <span style="background-color: #fff;"></span>
                <span style="background-color: #fff;"></span>
                <span style="background-color: #fff;"></span>
            </span>`;

        $("#createUserForm").on('submit', function(e){
            e.preventDefault();
        
            let form = $(this);
            let formData = form.serialize();
            let submitBtn = form.find("button[type='submit']");
            let originalBtnText = submitBtn.html();
        
            // show loading & disable button
            submitBtn.html(loading).prop("disabled", true);
        
            $.ajax({
                url: "{{ route('admin.userstore') }}",
                method: 'post',
                data: formData,
                success: function(response) {
                    if(response.status === 'success'){
                        toastr.success(response.message); 
                        if(response.html){
                            $("#usersTable").html(response.html); 
                        }
                        form[0].reset();
                        $('#memberModal').modal('hide'); 
                    }
                },
                error: function(xhr) {
                    if(xhr.status === 422){ 
                        // Laravel validation errors
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value){
                            toastr.error(value[0]); 
                        });
                    } else {
                        toastr.error("Something went wrong!");
                    }
                },
                complete: function(){
                    // reset button back
                    submitBtn.html(originalBtnText).prop("disabled", false);
                }
            });
        });
        
        $(document).ready(function () {
            $("#userSearchForm").on("submit", function (e) {
                e.preventDefault();
                
                let $btn = $("#btnUserSearch");
                let $spinner = $btn.find(".spinner-border");
                let $btnText = $btn.find(".btn-text");

                $btn.prop("disabled", true);
                $spinner.removeClass("d-none");
                $btnText.text("Searching...");
        
                $.ajax({
                    url: "{{ route('admin.user-search') }}", // Laravel route
                    method: "POST",
                    data: $(this).serialize(),
                    success: function (response) {
                        $("#usersTable").html(response.html);
                    },
                    error: function (xhr) {
                        alert("Something went wrong!");
                    },
                    complete: function () {
                        $btn.prop("disabled", false);
                        $spinner.addClass("d-none");
                        $btnText.text("Query");
                    }
                });
            });
        });
        
        
        $(document).on('click', '.edit-user-btn', function() {
            let id = $(this).data('id');
            let name = $(this).data('name');
            let email = $(this).data('email');
            let password = $(this).data('password');
    
            $('#user_id').val(id);
            $('#user_name').val(name);
            $('#user_email').val(email);
            $('#user_password').val(password);
    
            let editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
            editModal.show();
        });
        
        $('#editUserForm').submit(function(e) {
            e.preventDefault();
            let formData = $(this).serialize();
    
            $.ajax({
                url: "{{ route('admin.user-update') }}", 
                type: "POST",
                data: formData,
                success: function(response) {
                    if(response.status === 'success'){
                        console.log(response.data);
                        toastr.success(response.message); 
                        $("#usersTable").html(response.html);
                        let modalEl = document.getElementById('editUserModal');
                        let editModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        editModal.hide();
                    }
                },
                error: function(xhr) {
                    alert('Something went wrong!');
                }
            });
        });


    </script>
@endsection 
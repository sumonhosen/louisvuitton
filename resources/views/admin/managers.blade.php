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
	<!-- USERS LIST DATA TABEL -->
	<div class="row">
		<div class="col-lg-12 col-md-12 col-xm-12">
			<div class="card border-0">
                <div class="card-header d-flex">
                    <h3 class="card-title">{{ __('Managers') }}</h3>
                    <a href="#managerModal" class="btn btn-primary mt-1 ms-auto" data-bs-toggle="modal">Create</a>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="managerModal" tabindex="-1" aria-labelledby="managerModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <!-- Modal Header -->
                            <div class="modal-header">
                                <h5 class="modal-title" id="managerModalLabel">Create Manager</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <!-- Modal Body -->
                            <div class="modal-body">
                                <form id="add-manager-form">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" name="username" id="username" class="form-control" placeholder="Enter username">
                                    </div>
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Phone</label>
                                        <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter phone number">
                                    </div>
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="text" name="password" id="password" class="form-control" placeholder="Enter password">
                                    </div>
                                  
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary rounded-0">Save</button>
                                    </div>
                                </form>
                            </div>
                            <!-- Modal Footer -->    
                        </div>
                    </div>
                </div>
				
				<div class="card-body pt-2">
					<div class="box-content">
						<!-- Total Count of Managers -->
                        <p class="text-danger">Total Managers: {{ $managers->total() }}</p>
                        <table id="listUsersTable" class="table listUsersTable" width="100%">
                            <thead>
                                <tr>    
                                    <th width="5%">{{ __('#') }}</th>  
                                    <th width="10%">{{ __('Username') }}</th>         
                                    <th width="5%">{{ __('Phone') }}</th>                                  
                                    <th width="5%">{{ __('Raw Password') }}</th>                                  
                                    <th width="5%">{{ __('Status') }}</th>                                         
                                    <th width="5%">{{ __('Created On') }}</th>                                     
                                    <th width="7%">{{ __('Actions') }}</th>           
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($managers as $index => $manager)
                                    <tr>
                                        <td>{{ $managers->firstItem() + $index }}</td> 
                                        <td>{{ $manager->username ?? '' }}</td>
                                        <td>{{ $manager->phone ?? '' }}</td>
                                        <td>{{ $manager->raw_password }}</td>
                                        <td>
                                            @if($manager->status == 1)
                                                <a href="#" class="badge badge-primary">Success</a>
                                            @else
                                                <a href="#" class="badge badge-secondary">Inactive</a>
                                            @endif
                                        </td>
                                        <td>{{ date_format($manager->created_at, 'd/m/Y') }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn badge badge-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Actions
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {!! $managers->links() !!}
                        </div>
					</div> 
				</div>
			</div>
		</div>
	</div>
	<!-- END USERS LIST DATA TABEL -->
@endsection

@section('js')
    <script>

        $(document).ready(function () {
            $('#add-manager-form').on('submit', function (e) {
                e.preventDefault();
                let formData = new FormData();
                formData.append('_token', $('input[name="_token"]').val());
                formData.append('username', $('#username').val());
                formData.append('phone', $('#phone').val());
                formData.append('password', $('#password').val());

                $.ajax({
                    url: "{{ route('admin.add-manager') }}",
                    type: "POST",
                    data: formData,
                    contentType: false, 
                    processData: false, 
                    success: function (response) {
                        toastr.success(response.message || "Manager added successfully!");
                        $('#add-manager-form')[0].reset();
                        $('#managerModal').modal('hide');
                        location.reload();
                    },
                    error: function (xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            let errorMessage = Object.values(errors)
                                .map((error) => error.join(', '))
                                .join('\n');
                            toastr.error(errorMessage || "An error occurred. Please try again.");
                        } else {
                    
                            toastr.error("An error occurred. Please try again.");
                        }
                    },
                });
            });
        });
    </script>
@endsection 
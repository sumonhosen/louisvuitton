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
                    <h3 class="card-title">{{ __('Memeber Orders') }}</h3>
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
										<th width="10%">{{ __('Order ID') }}</th> 		
										<th width="10%">{{ __('Order') }}</th> 		
										
										<th width="10%">{{ __('Memeber') }}</th> 	
										<th width="10%">{{ __('Amount') }}</th> 
										<th width="10%">{{ __('Status') }}</th> 				    						           							    						           								    						           	
										<th width="7%" colspan="2">{{ __('Operations') }}</th>        	      	
									</tr>
								</thead>
								<tbody>
						
					
                                    @foreach($orders as $key=>$order)
    			
                                        <tr>
                                            <td>{{ $key+1 }}</td>
                               
                                            <td>{{ $order->order_id ?? '' }}</td>
                                            <td>{{ $order->product->name ?? '' }}</td>
                                            <td>{{ $order->member->name ?? '' }}</td>
                                            <td>{{ $order->product->price ?? '' }}</td>
                                            <td>
                                                @if($order->status == 1)
                                                    <span class="badge bg-primary p-2">Approved</span>
                                                @else
                                                    <span class="badge bg-danger p-2">Pending</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <a href="javascript:void(0)"
                                                    class="btn btn-light rounded-0 ms-auto mx-1 fs-15 dropdown-toggle"
                                                    id="dropdownMenuButton"
                                                    data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                        More
                                                    </a>
                                                  
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach 
    							</tbody>
    						</table>
    						{{ $orders->links() }}
                        </div>						
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Order Reset Modal -->
<div class="modal fade" id="addComissionModal" tabindex="-1" aria-labelledby="addComissionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title fs-18" id="addComissionModalLabel">Edit Comission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body m-4">
                <form id="addComissionForm">
                    <input type="hidden" name="productId" id="productId">
                    <div class="row">
                        <div class="input-box mb-4 align-items-center">
                            <label for="comissionAmount" class="form-label fs-12 fw-bold mb-0">Comisson</label>
                            <input type="number" name="comissionAmount" id="comissionAmount" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary p-2 px-4 fs-14 rounded-0 btn-lg" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-lg btn-block p-2 px-4 fs-14 rounded-0" id="btnAddComission">Save</button>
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

        function addComission(id,comisson){
            $('#addComissionForm')[0].reset();
            $('#addComissionModal #productId').val(id);
            $('#addComissionModal #comissionAmount').val(comisson);
            $('#addComissionModal').modal('show');
        }
        $(document).ready(function () {
            $('#addComissionForm').on('submit', function (e) {
                e.preventDefault();
                let $submitBtn = $('#btnAddComission');
                $submitBtn.prop('disabled', true);
                $submitBtn.html(loading);

                let formData = new FormData(this);
                $.ajax({
                    url: "{{ route('admin.product.comission-add') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        $submitBtn.prop('disabled', false);
                        $submitBtn.html('Save');
                        toastr.success(response.message);
                        setTimeout(function() {
                            location.reload();
                        }, 2500);
                    },
                    error: function (xhr) {
                        $submitBtn.prop('disabled', false);
                        $submitBtn.html('Save');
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
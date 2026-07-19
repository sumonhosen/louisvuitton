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
                    <h3 class="card-title">{{ __('Products') }}</h3>
                </div>
                <div class="card-body p-6">
                    <form id="searchProductForm" method="post" action="javascript:void(0)">
                        @csrf
                        <div class="row">
                            <div class="input-box mb-4 col-3 d-flex align-items-center">
                                <label for="product_id" class="form-label fs-12 mb-0 me-2 mb-0">Product ID</label>
                                <input type="text" class="form-control" name="product_id" id="product_id" placeholder="Enter Product ID">
                            </div>
       
                            <div class="input-box mb-4 col-3 d-flex align-items-center">
                                <label for="name" class="form-label fs-12 mb-0 me-2 mb-0">Product title</label>
                                <input type="text" class="form-control" id="title" name="title" placeholder="Enter Name">
                            </div>

                            <div class="input-box mb-4 col-3 d-flex align-items-center">
                                <button type="submit" class="btn btn-primary rounded-0 ms-auto mx-1" id="btnSearchProduct">Query</button>
                                <a href="{{ route('admin.product-create')}}" class="btn btn-light rounded-0 ms-auto  mx-1">
                                    Add
                                </a>
                                <button type="button" onclick="window.location.reload();" class="btn btn-light rounded-0 ms-auto  mx-1">Reset</button>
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
										<th width="10%">{{ __('Product ID') }}</th> 		
										<th width="10%">{{ __('Product Name') }}</th> 		
										<th width="10%">{{ __('Price') }}</th> 		
									
										<th width="10%">{{ __('Image.') }}</th> 
										<th width="10%">{{ __('Description.') }}</th> 
										<th width="7%" colspan="2">{{ __('Operations') }}</th>        	      	
									</tr>
								</thead>
								<tbody id="productTable">
							    @foreach($products as $key=>$product)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $product->product_id ?? '' }}</td>
                                        <td>{{ $product->name ?? '' }}</td>
                                        <td>{{ $product->price ?? '' }}</td>
                 
                                        <td><img src="{{ asset($product->image) }}" width="100%" width="100%"></td>
                                        <td>{{ $product->description ?? '' }}</td>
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
                                                        <a class="dropdown-item fs-16 py-3 px-3  p-3 fs-15" href="{{route('admin.product-edit',$product->id)}}">
                                                            Edit Product
                                                        </a>
                                                    </li>  
                                                    <li>
                                                        <a class="dropdown-item fs-16 py-3 px-3" href="{{route('admin.product-delete',$product->id)}}" onclick="return confirm('Are you delete this product')">
                                                            <i class="fa fa-trash badge bg-danger p-4">Delete Product</i></a>
                                                        </a>
                                                    </li>  
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
							</tbody>
						</table>
						{{ $products->links() }}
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

        let loading = `<span class="loading">
                <span style="background-color: #fff;"></span>
                <span style="background-color: #fff;"></span>
                <span style="background-color: #fff;"></span>
            </span>`;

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
        
                
        $(document).ready(function () {
            $('#searchProductForm').on('submit', function (e) {
                e.preventDefault();
                let $submitBtn = $('#btnSearchProduct');
                $submitBtn.prop('disabled', true).html(loading);
        
                let formData = new FormData(this);
        
                $.ajax({
                    url: "{{ route('admin.product.search') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        $submitBtn.prop('disabled', false).html('Query');
        
                        if (response.status === 'error') {
                            toastr.error(response.message || 'Product not found.');
                             $('#productTable').html(`<tr>
                                <td colspan="10">${response.message}</td>
                                </tr>`);
                            return;
                        }
        
                        toastr.success(response.message || 'Product found successfully.');
        
                        // Assuming #productTable is a <tbody>
                        $('#productTable').html(`
                            <tr>
                                <td>1</td>
                                <td>${response.data.product_id ?? ''}</td>
                                <td>${response.data.name ?? ''}</td>
                                <td>${response.data.price ?? ''}</td>
                                <td>${response.data.comission ?? ''}</td>
                                <td>${response.data.departure ?? ''}</td>
                                <td>${response.data.arrival ?? ''}</td>
                                <td>${response.data.noPerson ?? ''}</td>
                                <td>${response.data.category ?? ''}</td>
                                
                                <td><img src="${response.image_url ?? ''}" width="100%" /></td>
                                
                                <td>
                                    <div class="dropdown">
                                        <a href="javascript:void(0)" class="btn btn-light rounded-0 ms-auto mx-1 fs-15 dropdown-toggle" data-bs-toggle="dropdown">
                                            More
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end" style="min-width: 220px !important; padding: 2.2rem 9px !important;">
                                            <li>
                                                <a class="dropdown-item fs-16 py-3 px-3" href="/admin/product/edit/${response.data.id}">
                                                    Edit Product
                                                </a>
                                            </li>  
                                       
                                            <li>
                                                <a class="dropdown-item fs-16 py-3 px-3" href="/admin/product/delete/${response.data.id}" onclick="return confirm('Are you delete this product')">
                                                    <i class="fa fa-trash badge bg-danger p-4">Delete Product</i></a>
                                                </a>
                                            </li>  
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        `);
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
        });

	</script>
@endsection 
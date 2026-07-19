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
                    <h3 class="card-title">{{ __('Order Union Setting') }}</h3>
                </div>
                
                <h5 class="fw-bold fs-18 text-green ml-3" id="shortNegativeModalLabel">
                    Member Main Balance : {{$member->balance}}
                </h5>
                <div class="card-body p-6">
                    <form action="javascript:void(0)" id="searchProductForm" method="post">
                        @csrf
                        <div class="row">
                            <input type="hidden" value="{{$member_id}}" name="memberId" id="memberId">
                            {{-- <div class="input-box mb-4 col-5 d-flex align-items-center">
                                <label for="name" class="form-label fs-12 mb-0 me-2 mb-0 fw-bold">Order Type</label>
                                <select class="form-control" id="orderType" name="orderType">
                                    <option value="General Order">General Order</option>
                                    <option value="Special Order">Special Order</option>
                                </select>
                            </div> --}}
                            
                            <div class="input-box mb-4 col-8 d-flex">
                                <label for="name" class="form-label fs-12 mb-0 me-2 mt-3 col-3 fw-bold">Product Price Range</label>
                                <input type="number" class="form-control" id="minPrice" name="minPrice" placeholder="enter price"> <span class="mt-3 fw-bold">-</span>
                                 <input type="number" class="form-control" id="maxPrice" name="maxPrice" placeholder="enter  price">
                            </div>
                            <div class="input-box mb-4 col-4 d-flex align-items-center">
                                <button type="submit" class="btn btn-primary rounded-0 ms-auto mx-1" id="btnSearchProduct">Search for products</button>
                       
                                
                                <button type="button" class="btn btn-primary rounded-0 ms-auto  mx-1" data-bs-toggle="modal" data-bs-target="#shortNegativeModal">
                                    Negative Short
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card" id="allProductsTable" style="display:none;">
                    <div class="card-body">
                        <div>
                            <form id="productPriceForm" method="POST" action="javascript:void(0)">
                                <input type="hidden" value="{{$member_id}}" name="member_id">
                                <table class="table table-bordered dataTable w-100 mt-3">
            						<thead>
            							<tr>	
            							    <th width="10%"></th> 
            								<th width="10%">{{ __('Serial No.') }}</th> 		
            								<th width="10%">{{ __('Product Name') }}</th> 		
            								<th width="10%">{{ __('Product Main Price') }}</th> 
            								<th width="10%">{{ __('Add New Price') }}</th> 
            							</tr>
            						</thead>
            						<tbody id="productPriceTable">
            						</tbody>
                                </table>
                                
                                <div class="input-box mb-4 col-8">
                                    <label for="name" class="form-label fs-12 mb-0 me-2 mb-0 fw-bold">Select Gift</label>
                                    <select class="form-control" id="giftType" name="giftType">
                                        <option value="7xProfit">8x Profit</option>
                                        <option value="4DxMystryGift">4X/Mystry Gift</option>
                                    </select>
                                </div>
                                <div class="input-box mb-4 col-8">
                                    <label for="name" class="form-label fs-12 mb-0 me-2 mb-0 fw-bold">No. Of target Order</label>
                                    <input type="text" class="form-control" id="noOfTargetOrder" name="noOfTargetOrder" placeholder="No. Of Order">
                                </div>
                                <button type="submit" value="Add" id="btnProductPrice" class="btn btn-primary">Add</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
          

		<div class="col-lg-12 col-md-12 col-xm-12">
			<div class="card border-0">
			    <div class="card-header"><h3>List of Union List numbers</h3></div>
    				<div class="card-body pt-2">
    					<!-- BOX CONTENT -->
    					<div class="table-responsive">
                            <table id="listUsersTable" class="table table-bordered dataTable w-100">
    							<thead>
        							<tr>	
        			
        								<th width="10%">{{ __('Serial No.') }}</th> 	
        								<th width="10%">{{ __('Member ID') }}</th> 
        								<th width="10%">{{ __('Member Name') }}</th> 
        								<th width="10%">{{ __('Member Phone') }}</th>
        								<th width="10%">{{ __('Product ID') }}</th> 
        								<th width="10%">{{ __('Product Name') }}</th> 	
        								<th width="10%">{{ __('Product Price') }}</th> 	
        								<th width="10%">{{ __('Gift Type') }}</th> 
        								<th width="10%">{{ __('Target Order') }}</th> 
        							</tr>
        						</thead>
								<tbody>
								    
							    @foreach($productPrices as $key=>$price)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                          
                                        <td>{{ $price->member->uaccid ?? '' }}</td>
                                        <td>{{ $price->member->name ?? '' }}</td>
                                        <td>{{ $price->member->mobileNumber ?? '' }}</td>
                                        <td>{{ $price->product->product_id ?? '' }}</td>
                                        <td>{{ $price->product->name ?? '' }}</td>
                                        <td>{{ $price->product->price ?? '' }}</td>
                                        <td>
                                            {{ $price->giftType === '4DxMystryGift' ? '40x Mystry Gift' : '8x Profit'}}
                                        </td>

                                        <td>{{ $price->noOfTargetOrder ?? '' }}</td>
                                        <td><a href="{{ route('admin.uninon-delete',$price->id)}}" onclick="return confirm('Are you delete this member')" class="bade bg-danger p-3 text-white">Delete</a></td>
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



            $(document).ready(function () {

                $('#searchProductForm').on('submit', function (e) {
                    e.preventDefault();
                    let $submitBtn = $('#btnSearchProduct');
                    $submitBtn.prop('disabled', true);
                    $submitBtn.html(loading);

                    let formData = new FormData(this);
                    $.ajax({
                        url: "{{route('admin.product.price-search')}}",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        
                        success: function (response) {
                            $submitBtn.prop('disabled', false);
                            $submitBtn.html('Search for products');
                            toastr.success('Searching price range products...');
                             console.log(response);
                            if (response.status == 'success') {
                               
                                $('#allProductsTable').show();
                        
                                let rows = '';
                                response.data.forEach(function(product, key) {
                                
                                    rows += `
                                        <tr>
                                            <td><b><input type="radio" name="product_id" required value="${product.id}">&nbsp;&nbsp;&nbsp;${product.product_id}</b></td>
                                            <td>${key + 1}</td>
                                            <td>${product.name}</td>
                                            <td>${product.price}</td>
                      
                                        </tr>`;
                                });
                        
                                $('#productPriceTable').html(rows);
                        
                            } else {
                                $('#productPriceTable').html(`
                                    <tr>
                                        <td colspan="5">${response.message}</td>
                                    </tr>`);
                            }
                        },

                        error: function (xhr) {
                            $submitBtn.prop('disabled', false);
                            $submitBtn.html('Search for products');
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


                // $('#orderComissionForm').on('submit', function (e) {
                //     e.preventDefault();
                //     let $submitBtn = $('#btnOrderComission');
                //     $submitBtn.prop('disabled', true);
                //     $submitBtn.html(loading);

                //     let formData = new FormData(this);
                //     $.ajax({
                //         url: "{{route('admin.product.price-search')}}",
                //         type: "POST",
                //         data: formData,
                //         contentType: false,
                //         processData: false,
                //         success: function (response) {
                //             $submitBtn.prop('disabled', false);
                //             $submitBtn.html('Save');
                //             toastr.success(response.message);
                //             setTimeout(function() {
                //                 location.reload();
                //             }, 2500);
                //         },
                //         error: function (xhr) {
                //             $submitBtn.prop('disabled', false);
                //             $submitBtn.html('Save');
                //             if (xhr.responseJSON && xhr.responseJSON.errors) {
                //                 let errors = xhr.responseJSON.errors;
                //                 let errorMessage = Object.values(errors)
                //                     .map((error) => error.join(', '))
                //                     .join('\n');
                //                 toastr.error(errorMessage || "An error occurred. Please try again.");
                //             } else {
                //                 toastr.error("An error occurred. Please try again.");
                //             }
                //         }
                //     });
                // });


    
    
                $('#productPriceForm').on('submit', function (e) {
                    e.preventDefault();
                    let $submitBtn = $('#btnProductPrice');
                    $submitBtn.prop('disabled', true);
                    $submitBtn.html(loading);
                    
                    
                    let formData = new FormData(this);
                    $.ajax({
                        url: "{{route('admin.productPrice-add')}}",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            $submitBtn.prop('disabled', false);
                            $submitBtn.html('Add');
                            toastr.success(response.message);
                         
                            setTimeout(function() {
                                location.reload();
                            }, 500);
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
        

                // $('#shortNegativeForm').on('submit', function (e) {
                //     e.preventDefault();
                //     let $submitBtn = $('#btnShortNegative');
                //     $submitBtn.prop('disabled', true);
                //     $submitBtn.html(loading);
                    
                    
                //     let formData = new FormData(this);
                //     $.ajax({
                //         url: "{{route('admin.short-negative')}}",
                //         type: "POST",
                //         data: formData,
                //         contentType: false,
                //         processData: false,
                //         success: function (response) {
                //             $submitBtn.prop('disabled', false);
                //             $submitBtn.html('Save');
                //             toastr.success(response.message);
                //             $('#negativeShort').append(`<tr>
                //                     <td><span class="badge badge-info bg-info">${response.data.giftType}</span></td>
                //                     <td>${response.order_name}</td>
                //                     <td>${response.data.orderAmountRange}</td>
                //                     <td>${response.data.noOfTargetOrder}</td>
                //                     <td>${response.data.negativeBonusBalance}</td>
                //                     <td>${response.data.orderOfAmount}</td>
                 
                //                 </tr>`);
                //             setTimeout(function() {
                //               // location.reload();
                //             }, 2500);
                //         },
                //         error: function (xhr) {
                //             $submitBtn.prop('disabled', false);
                //             $submitBtn.html('Save');
                //             if (xhr.responseJSON && xhr.responseJSON.errors) {
                //                 let errors = xhr.responseJSON.errors;
                //                 let errorMessage = Object.values(errors)
                //                     .map((error) => error.join(', '))
                //                     .join('\n');
                //                 toastr.error(errorMessage || "An error occurred. Please try again.");
                //             } else {
                //                 toastr.error("An error occurred. Please try again.");
                //             }
                //         }
                //     });
                // });
            });

            // $('#orderId').select2({
            //     templateResult: function (data) {
            //         if (!data.id) return data.text;
            //         const price = $(data.element).data('price');
            //         const $result = $(`<span>${data.text.split('=>')[0]} <span style="color:green;">=> Price ${price}</span></span>`);
            //         return $result;
            //     }
            // });


	</script>
@endsection 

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
	<div class="page-header mt-5-7 justify-content-center" >
		<div class="page-leftheader text-center" >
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
                    <h3 class="card-title">{{ __('Product Edit') }}</h3>
                </div>
                <div class="card-body p-6">
                    <form id="productForm" action="{{ route('admin.product-update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="input-box mb-4 col-6">
                                <label for="title" class="form-label fs-13 fw-bold mb-0">Title</label>
                                <input type="text" name="title" id="title" class="form-control" value="{{ $product->name }}">
                            </div>
    
                            <div class="input-box mb-4 col-6">
                                <label for="price" class="form-label fs-13 fw-bold mb-0">Price</label>
                                <input type="number" name="price" id="price" class="form-control" value="{{ $product->price }}">
                            </div>
    
                            <div class="input-box mb-4 col-6">
                                <label for="current_image" class="form-label fs-13 fw-bold mb-0">Current Product Image</label><br>
                                <img src="{{ asset($product->image) }}" width="120px" height="120px"><br>
                            </div>
    
                            <div class="input-box mb-4 col-6">
                                <label for="image" class="form-label fs-13 fw-bold mb-0">Select New Product Image</label><br>
                                <input type="file" name="image" class="form-control" id="image" accept="image/*">
                            </div>
    
                            <div class="input-box mb-4 col-12">
                                <label for="description" class="form-label fs-13 fw-bold mb-0">Description</label>
                                <textarea class="form-control" cols="2" rows="6" name="description" id="description">{{ $product->description }}</textarea>
                            </div>
    
                            <div class="input-box mb-4 col-12">
                                <button type="submit" class="btn btn-primary rounded-0">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
@endsection

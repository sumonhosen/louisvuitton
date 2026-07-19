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
                    <h3 class="card-title">{{ __('Product Create') }}</h3>
                </div>
                <div class="card-body p-6">
                    <form id="productForm" action="{{route('admin.product-add')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="input-box mb-4  col-6 d-none">
                                <label for="category" class="form-label fs-13 fw-bold mb-0">Product Category</label>
                                <select name="category" id="category" class="form-control">
                                    <option value="Economy class ticket">Economy class ticket</option>
                                </select>
                            </div>
                            <div class="input-box mb-4  col-6">
                                <label for="Title" class="form-label fs-13 fw-bold mb-0">Title</label>
                                <input type="text" name="title" id="title" class="form-control" value="{{old('')}}" placeholder="Product name..">
                                <span class="text-danger">
                                    @error('title')
                                        {{ $message }}
                                    @enderror
                                </span>

                            </div>
                            <div class="input-box mb-4  col-6">
                                <label for="Price" class="form-label fs-13 fw-bold mb-0">Price</label>
                                <input type="number" name="price" id="price" class="form-control" value="{{old('price')}}" placeholder="Product Price..">
                                <span class="text-danger">
                                    @error('price')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            <div class="input-box mb-4  col-6">
                                <label for="Offer" class="form-label fs-13 fw-bold mb-0">Offer(%)_</label>
                                <input type="number" name="comission" id="comission" class="form-control" value="{{old('comission')}}" placeholder="Enter offer ..">
                            </div>
                            <div class="d-none input-box mb-4  col-6">
                                <label for="Departure" class="form-label fs-13 fw-bold mb-0">Departure</label>
                                <input type="text" name="departure" id="departure" class="form-control" value="{{old('departure')}}" placeholder="Enter departure ..">
                            </div>
                            <div class="d-none input-box mb-4  col-6">
                                <label for="Arrival" class="form-label fs-13 fw-bold mb-0">Arrival</label>
                                <input type="text" name="arrival" id="arrival" class="form-control" value="{{old('arrival')}}" placeholder="Enter arrival ..">
                            </div>
                            <div class="input-box mb-4 col-6 d-none">
                                <label for="comission" class="form-label fs-13 fw-bold mb-0">No. OF Person</label>
                                <input type="number" name="noPerson" id="noPerson" value="{{old('noPerson')}}"  class="form-control" placeholder="Enter person no. ..">
                                <span class="text-danger">
                                    @error('noPerson')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            
                            <div class="input-box mb-4  col-6">
                                <label for="username" class="form-label fs-13 fw-bold mb-0">Image</label>
                                <input type="file" name="image" class="form-control" id="image" accept="image/*">
                                <span class="text-danger">
                                    @error('image')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            
                            <div class="input-box mb-4 col-12 ">
                                <label for="comission" class="form-label fs-13 fw-bold mb-0">Description</label>
                                <textarea class="form-control" cols="2" rows="8" name="description" id="description"></textarea>
                            </div>
                            
                            
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary rounded-0">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

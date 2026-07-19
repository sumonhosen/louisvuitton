@extends('layouts.admin-app')

@section('css')
	<!-- Telephone Input CSS -->
	<link href="{{URL::asset('assets/admin/plugins/telephoneinput/telephoneinput.css')}}" rel="stylesheet" >
@endsection

@section('page-header')
	<!-- EDIT PAGE HEADER -->
	<div class="page-header mt-5-7 justify-content-center">
		<div class="page-leftheader text-center">
			<h4 class="page-title mb-0">{{ __('Common Problem') }}</h4>
			
		</div>
	</div>
	<!-- END PAGE HEADER -->
@endsection

@section('content')
	<!-- EDIT USER PROFILE PAGE -->
	<div class="row justify-content-center">
		<div class="col-xl-9 col-lg-9 col-sm-12">
			<div class="card border-0">
				<div class="card-header">
					<h3 class="card-title">{{ __('Common Problem') }}</h3>
				</div>
				<div class="card-body pb-0">
					<form method="POST" action="{{ route('admin.common_problem.update',)}}" enctype="multipart/form-data">
						@csrf
                        <input type="hidden" id="problem_id" value="{{$common_problem->id??''}}">
						<div class="row">
							<div class="col-sm-12 col-md-12">
								<div class="input-box">
									<div class="form-group">
										<label class="form-label fs-12">{{ __('Problem Title') }}</label>
										<input type="text" class="form-control @error('title') is-danger @enderror" name="title" value="{{ $common_problem->title??'' }}" required>
																		
									</div>
								</div>
							</div>
                            <div class="col-sm-12 col-md-12">
								<div class="input-box">
									<div class="form-group">
										<label class="form-label fs-12">{{ __('Problem Content') }}</label>
										<textarea type="text" rows="5" cols="6" class="form-control @error('content') is-danger @enderror" name="content" required> {{ $common_problem->content??'' }} </textarea>
																	
									</div>
								</div>
							</div>
						</div>

					
						<div class="card-footer border-0 text-center mb-2 pr-0">
							<a href="{{ route('admin.common-problem') }}" class="btn btn-cancel mr-2 pl-7 pr-7">{{ __('Back') }}</a>
							<button type="submit" class="btn btn-primary pl-7 pr-7">{{ __('Update') }}</button>							
						</div>
					</form>
				</div>				
			</div>
		</div>
	</div>
	<!-- EDIT USER PROFILE PAGE -->
@endsection

@section('js')
	<!-- Telephone Input JS -->
	<script src="{{URL::asset('assets/admin/plugins/telephoneinput/telephoneinput.js')}}"></script>
	<script>
		$(function() {
			"use strict";
			
			$("#phone-number").intlTelInput();
		});
	</script>
@endsection
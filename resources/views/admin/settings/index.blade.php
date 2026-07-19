@extends('layouts.admin')

@section('page-header')
	<!-- PAGE HEADER -->
	<div class="page-header mt-5-7 justify-content-center">
		<div class="page-leftheader text-center">
		
			<ol class="breadcrumb mb-2">
				<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fa fa-sliders mr-2 fs-12"></i>{{ __('Admin') }}</a></li>
				<li class="breadcrumb-item" aria-current="page"><a href="{{url('#')}}"> {{ __('General Settings') }}</a></li>
				<li class="breadcrumb-item active" aria-current="page"><a href="{{url('#')}}"> {{ __('Global Settings') }}</a></li>
			</ol>
		</div>
	</div>
	<!-- END PAGE HEADER -->
@endsection
@section('content')					
	<div class="row justify-content-center">
		<div class="col-lg-8 col-md-12 col-xm-12">
			<div class="card overflow-hidden border-0">
				<div class="card-header">
					<h3 class="card-title">{{ __('General Settings') }}</h3>
				</div>
				<div class="card-body">
							
					<form action="{{ route('admin.setting.store') }}" method="POST" enctype="multipart/form-data">
						@csrf
                        <input type="hidden" name="user_id" value="{{ $user->id??'' }}">
						<div class="card border-0 special-shadow mb-2">							
							<div class="card-body">

								<div class="row">
								    
									<div class="col-lg-12 col-md-12 col-sm-12">									
										<div class="input-box">								
											<h6>{{ __('Name') }}</h6>
											<div class="form-group">							    
												<input type="name" class="form-control" value="{{$user->name}}" name="name" autocomplete="off">
												@error('name')
													<p class="text-danger">{{ $errors->first('name') }}</p>
												@enderror
											</div> 
										</div> 
									</div>
									
									
									<div class="col-md-12">									
										<div class="input-box">								
											<h6>{{ __('Email') }}</h6>
											<div class="form-group">							    
												<input type="email" class="form-control"  name="email" value="{{$user->email??''}}" placeholder="Enter email." autocomplete="off">
												@error('email')
													<p class="text-danger">{{ $errors->first('email') }}</p>
												@enderror
											</div> 
										</div> 
									</div>	
									
										
									<div class="col-sm-12">									
										<div class="input-box">								
											<h6>{{ __('Phone') }}</h6>
											<div class="form-group">							    
												<input type="phone" class="form-control @error('mobileNumber') is-danger @enderror"  name="mobileNumber" value="{{$user->mobileNumber??''}}" autocomplete="off">
												@error('mobileNumber')
													<p class="text-danger">{{ $errors->first('mobileNumber') }}</p>
												@enderror
											</div> 
										</div> 
									</div>	
											
											
									<div class="col-sm-12">									
										<div class="input-box">								
											<h6>{{ __('Password') }}</h6>
											<div class="form-group">							    
												<input type="password" class="form-control @error('password') is-danger @enderror"  name="password" value="" autocomplete="off">
												@error('password')
													<p class="text-danger">{{ $errors->first('password') }}</p>
												@enderror
											</div> 
										</div> 
									</div>	
								
								</div>
							</div>
						</div>

						<!-- SAVE CHANGES ACTION BUTTON -->
						<div class="border-0 text-center mb-2 mt-1">
							<a href="{{ route('admin.dashboard') }}" class="btn btn-cancel mr-2 pl-7 pr-7">{{ __('Cancel') }}</a>
							<button type="submit" class="btn btn-primary pl-7 pr-7">{{ __('Save') }}</button>							
						</div>				

					</form>
					
				</div>
			</div>
		</div>
	</div>
@endsection
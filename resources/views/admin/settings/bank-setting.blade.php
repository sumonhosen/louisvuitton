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
							
					<form action="{{ route('admin.bank-settings.store') }}" method="POST" enctype="multipart/form-data">
						@csrf
                        <input type="hidden" name="user_id" value="{{ $setting->id??'' }}">
						<div class="card border-0 special-shadow mb-2">							
							<div class="card-body">

								<div class="row">
								    
										
									<div class="col-sm-12">									
										<div class="input-box">								
											<h6>{{ __('Bkash') }}</h6>
											<div class="form-group">							    
												<input type="text" class="form-control @error('bkash') is-danger @enderror"  name="bkash" value="{{$setting->bkash??''}}" autocomplete="off">
												@error('bkash')
													<p class="text-danger">{{ $errors->first('bkash') }}</p>
												@enderror
											</div> 
										</div> 
									</div>	
					
					
					
										
									<div class="col-sm-12">									
										<div class="input-box">								
											<h6>{{ __('Nagad') }}</h6>
											<div class="form-group">							    
												<input type="text" class="form-control @error('nagad') is-danger @enderror"  name="nagad" value="{{$setting->nagad??''}}" autocomplete="off">
												@error('nagad')
													<p class="text-danger">{{ $errors->first('nagad') }}</p>
												@enderror
											</div> 
										</div> 
									</div>	
					
					
										
									<div class="col-sm-12">									
										<div class="input-box">								
											<h6>{{ __('Bank') }}</h6>
											<div class="form-group">							    
												<input type="text" class="form-control @error('bank') is-danger @enderror"  name="bank" value="{{$setting->bank??''}}" autocomplete="off">
												@error('bank')
													<p class="text-danger">{{ $errors->first('bank') }}</p>
												@enderror
											</div> 
										</div> 
									</div>	
					
					
										
									<div class="col-sm-12">									
										<div class="input-box">								
											<h6>{{ __('Telegram') }}</h6>
											<div class="form-group">							    
												<input type="phone" class="form-control @error('telegram') is-danger @enderror"  name="telegram" value="{{$setting->telegram??''}}" autocomplete="off">
												@error('telegram')
													<p class="text-danger">{{ $errors->first('telegram') }}</p>
												@enderror
											</div> 
										</div> 
									</div>	
									
									
									<div class="col-sm-12">									
										<div class="input-box">								
											<h6>{{ __("What's App") }}</h6>
											<div class="form-group">							    
												<input type="phone" class="form-control @error('whatsapp') is-danger @enderror"  name="whatsapp" value="{{$setting->whatsapp??''}}" autocomplete="off">
												@error('whatsapp')
													<p class="text-danger">{{ $errors->first('whatsapp') }}</p>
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
@extends('layouts.admin')

@section('css')
	<!-- Telephone Input CSS -->
	<link href="{{URL::asset('assets/admin/plugins/telephoneinput/telephoneinput.css')}}" rel="stylesheet" >
@endsection

@section('page-header')
	<!-- EDIT PAGE HEADER -->
	<div class="page-header mb-0 justify-content-center">
		<div class="page-leftheader text-center">
			<h4 class="page-title mb-0">{{ __('Dashboard') }}</h4>
		</div>
	</div>
	<!-- END PAGE HEADER -->
@endsection

@section('content')
   
@section('content')
	<!-- EDIT USER PROFILE PAGE -->
	<div class="row justify-content-center">
		<div class="col-xl-10 col-lg-10 col-sm-12">
			<div class="card border-0">
				<div class="card-header">
					<h5 class="card-title">{{ __('Custom Message') }}</h5>
				</div>
				<div class="card-body pb-0">
                    <form id="addLoanMessageForm" method="POST" action="{{ route('admin.add-loan-message') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- Savings Fee -->
                            <div class="col-sm-12 col-md-12">
                                <div class="input-box">
                                    <div class="form-group">
                                        <label class="form-label fs-12">{{ __('Savings Fee') }}</label>
                                        <textarea class="form-control @error('savings') is-danger @enderror" rows="5" name="savings" placeholder="Enter savings message.." required>{{ $message->savings ?? '' }}</textarea>
                                        @error('savings')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Bank Fee -->
                            <div class="col-sm-12 col-md-12">
                                <div class="input-box">
                                    <div class="form-group">
                                        <label class="form-label fs-12">{{ __('Bank Fee') }}</label>
                                        <textarea class="form-control @error('bank_fee') is-danger @enderror" rows="5" name="bank_fee" placeholder="Enter Bank Fee.." required>{{ $message->bank_fee ?? '' }}</textarea>
                                        @error('bank_fee')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Installment -->
                            <div class="col-sm-12 col-md-12">
                                <div class="input-box">
                                    <div class="form-group">
                                        <label class="form-label fs-12">{{ __('Installment') }}</label>
                                        <textarea class="form-control @error('installment') is-danger @enderror" rows="5" name="installment" placeholder="Enter Installment.." required>{{ $message->installment ?? '' }}</textarea>
                                        @error('installment')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Govt. Fee -->
                            <div class="col-sm-12 col-md-12">
                                <div class="input-box">
                                    <div class="form-group">
                                        <label class="form-label fs-12">{{ __('Govt. Fee') }}</label>
                                        <textarea class="form-control @error('govt_fee') is-danger @enderror" rows="5" name="govt_fee" placeholder="Enter Govt. Fee.." required>{{ $message->govt_fee ?? '' }}</textarea>
                                        @error('govt_fee')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Cancellation Fee -->
                            <div class="col-sm-12 col-md-12">
                                <div class="input-box">
                                    <div class="form-group">
                                        <label class="form-label fs-12">{{ __('Cancellation Fee') }}</label>
                                        <textarea class="form-control @error('cancellation') is-danger @enderror" rows="5" name="cancellation" placeholder="Enter Cancellation details.." required>{{ $message->cancellation ?? '' }}</textarea>
                                        @error('cancellation')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer border-0 text-center mb-2 pr-0">
                            <a href="{{ route('admin.managers') }}" class="btn btn-cancel mr-2 pl-7 pr-7">{{ __('Back') }}</a>
                            <button type="submit" class="btn btn-primary pl-7 pr-7">{{ __('Add') }}</button>
                        </div>
                    </form>


				</div>				
			</div>
		</div>
	</div>
@endsection

@section('js')
<script>
    $(document).ready(function () {
        $('#addLoanMessageForm').on('submit', function (e) {
            e.preventDefault(); 

            let formData = new FormData(this); 

            $.ajax({
                url: $(this).attr('action'), 
                type: 'POST', 
                data: formData, 
                contentType: false, 
                processData: false, 
                success: function (response) {
                    toastr.success(response.message || 'Message saved successfully!');
                    $('#addLoanMessageForm')[0].reset();
                },
                error: function (xhr) {
                    // On error, display the errors in a toast
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessage = Object.values(errors).map(e => e.join(', ')).join('\n');
                        toastr.error(errorMessage || 'An error occurred.');
                    } else {
                        toastr.error('An error occurred.');
                    }
                }
            });
        });
    });
</script>
@endsection

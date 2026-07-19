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
                    <h3 class="card-title">{{ __('Loan amount') }}</h3>
                    <a href="#loanAmountModal" class="btn btn-primary mt-1 ms-auto" data-bs-toggle="modal">Create</a>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="loanAmountModal" tabindex="-1" aria-labelledby="loanAmountModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <!-- Modal Header -->
                            <div class="modal-header">
                                <h5 class="modal-title" id="loanAmountModalLabel">Create Loan Amount</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <!-- Modal Body -->
                            <div class="modal-body">
                                <form id="addLoanAmountForm" method="post">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Amount</label>
                                        <!-- ৳৫০,০০০

                                        ৳৪,২৬৬ / ১২ মাস

                                        ৳১,০০,০০০

                                        ৳৮,৫৩৩ / ১২ মাস

                                        ৳১,৫০,০০০

                                        ৳১২,৮০০ / ১২ মাস

                                        ৳২,০০,০০০

                                        ৳১৭,০৬৬ / ১২ মাস

                                        ৳৩,০০,০০০

                                        ৳২৫,৬০০ / ১২ মাস

                                        ৳৪,০০,০০০

                                        ৳৩৪,১৩৩ / ১২ মাস

                                        ৳৫,০০,০০০

                                        ৳৪২,৬৬৬ / ১২ মাস

                                        ৳৬,০০,০০০

                                        ৳৫১,২০০ / ১২ মাস

                                        ৳৭,০০,০০০

                                        ৳৫৯,৭৩৩ / ১২ মাস

                                        ৳৮,০০,০০০

                                        ৳৬৮,২৬৬ / ১২ মাস

                                        ৳৯,০০,০০০

                                        ৳৭৬,৮০০ / ১২ মাস

                                        ৳১০,০০,০০০

                                        ৳৮৫,৩৩৩ / ১২ মাস

                                        ৳১১,০০,০০০

                                        ৳৯৩,৮৬৬ / ১২ মাস

                                        ৳১২,০০,০০০

                                        ৳১,০২,৪০০ / ১২ মাস

                                        ৳১৩,০০,০০০

                                        ৳১,১০,৯৩৩ / ১২ মাস

                                        ৳১৪,০০,০০০

                                        ৳১,১৯,৪৬৬ / ১২ মাস

                                        ৳১৫,০০,০০০

                                        ৳১,২৮,০০০ / ১২ মাস

                                        ৳১৬,০০,০০০

                                        ৳১,৩৬,৫৩৩ / ১২ মাস

                                        ৳১৭,০০,০০০

                                        ৳১,৪৫,০৬৬ / ১২ মাস

                                        ৳১৮,০০,০০০

                                        ৳১,৫৩,৬০০ / ১২ মাস

                                        ৳১৯,০০,০০০

                                        ৳১,৬২,১৩৩ / ১২ মাস

                                        ৳২০,০০,০০০

                                        ৳১,৭০,৬৬৬ / ১২ মাস -->
                                        <input type="number" name="amount" id="amount" class="form-control" placeholder="Enter amount">
                                    </div>
                                    <div class="mb-3">
                                        <label for="installment" class="form-label">Installment</label>
                                        <select class="form-control" id="installment" name="installment" required>
                                            <option value="">Select installment</option>
                                            <option value="১২">১২ মাস</option>
                                            <option value="২৪">২৪ মাস</option>
                                            <option value="৩৬">৩৬ মাস</option>
                                            <option value="৪৮">৪৮ মাস</option>
                                            <option value="৬০">৬০ মাস</option>
                                        </select>
                                  
                                    </div>
                                    <div class="mb-3">
                                        <label for="interest" class="form-label">Interest</label>
                                        <input type="number" name="interest" id="interest" class="form-control" placeholder="Enter interest">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary rounded-0">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

				
				<div class="card-body pt-2">
					<!-- BOX CONTENT -->
					<div class="box-content">
						<!-- DATATABLE -->   
						<table id='listUsersTable' class='table listUsersTable' width='100%'>
                            <thead>
                                <tr>	
                                    <th width="5%">{{ __('#') }}</th>  
                                    <th width="10%">{{ __('Amount') }}</th> 		
                                    <th width="5%">{{ __('Installment') }}</th>								          	
                                    <th width="5%">{{ __('Interest') }}</th>								          	
                                    <th width="5%">{{ __('Status') }}</th> 							    						           								    						           	
                                    <th width="5%">{{ __('Created On') }}</th> 							    						           								    						           	
                                    <th width="7%">{{ __('Actions') }}</th>        	      	
                                </tr>
                            </thead>
                            <tbody>
                            <p class="text-danger">Total Loans: {{ $loan_amounts->total() }}</p>
                            
                            @foreach($loan_amounts as $index =>$lamount)
                                <tr>
                                    <td>{{ $loan_amounts->firstItem() + $index }}</td> 
                                    <td>৳{{ $lamount->amount ?? 0 }}</td>
                                    <td>{{ $lamount->installment ?? 0 }} মাস</td>
                                    <td>৳{{ $lamount->interest }}</td>
                                    <td>
                                        @if($lamount->status == 1)
                                            <a href="#" class="badge badge-primary">Success</a>
                                        @else
                                            <a href="#" class="badge badge-primary">Success</a>
                                        @endif
                                    </td>
                                    <td>{{date_format($lamount->created_at, 'd/m/Y')}}</td>
                                    
                                    <td>
                                        --
                                    </td>
                                </tr>
                            @endforeach 
							</tbody>
						</table>
						<!-- END DATATABLE -->
						 <div class="d-flex justify-content-center">
                            {!! $loan_amounts->links() !!}
                        </div>
					</div> <!-- END BOX CONTENT -->
				</div>
			</div>
		</div>
	</div>
	<!-- END USERS LIST DATA TABEL -->
@endsection

@section('js')
    <script>
        $(document).ready(function () {
            $('#addLoanAmountForm').on('submit', function (e) {
                e.preventDefault();
                let formData = new FormData();
                formData.append('_token', $('input[name="_token"]').val());
                formData.append('amount', $('#amount').val());
                formData.append('installment', $('#installment').val()); 
                formData.append('interest', $('#interest').val());

                $.ajax({
                    url: "{{ route('admin.add-loan-amount') }}",
                    type: "POST",
                    data: formData,
                    contentType: false, 
                    processData: false, 
                    success: function (response) {
                        toastr.success(response.message || "Loan Amount added successfully!");
                        $('#addLoanAmountForm')[0].reset(); 
                        $('#loanAmountModal').modal('hide');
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

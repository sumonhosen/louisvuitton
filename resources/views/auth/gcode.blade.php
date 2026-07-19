@extends('layouts.auth')

@section('content')

<style>

    .alert-login{
        top:53px !important
    }
    .alert{
        line-height:0.2 !important
    }
    .text-info{
        color:#e5337a!important
    }
    .btn-primary{
        background:#e5337a !important
    }
    #login-background .login-bg {
        background: linear-gradient(230deg, #e5337a, #000) !important;
    }
</style>
<div class="container-fluid h-100vh ">
    <div class="row login-background justify-content-center">
        <div class="col-md-6 col-sm-12" id="login-responsive"> 
            <div class="row justify-content-center">
                <div class="col-lg-7 mx-auto">
                    <div class="card-body pt-7">

                        <form method="get" action="javascript:void(0)" onsubmit="process()">
                            @csrf                                      
                      
                            <div class="input-box mb-4">                             
                             
                                <h3>Scan QR Code in Google Authenticator</h3>
                          
                                {!! QrCode::size(240)->margin(1)->generate($qrCodeUrl) !!}

                               {{-- <p>Or enter this secret manually: <b>{{ $secret }}</b></p> --}}
                          
                                <a href="{{ route('2fa.verify.show') }}"  class="btn btn-primary mt-3 py-4 px-8">
                                    I have scanned the code
                                </a>
 
                            </div>    
                        </form>
                    </div>
                </div>
            </div>               
        </div>
    </div>
</div>
@endsection

@section('js')
    <!-- Tippy css -->
    <script src="{{URL::asset('plugins/tippy/popper.min.js')}}"></script>
    <script src="{{URL::asset('plugins/tippy/tippy-bundle.umd.min.js')}}"></script>
    <script>
        tippy('[data-tippy-content]', {
                animation: 'scale-extreme',
                theme: 'material',
            });
    </script>
    @if (config('services.google.recaptcha.enable') == 'on')
        <!-- Google reCaptcha JS -->
        <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.google.recaptcha.site_key') }}"></script>
        <script>
            grecaptcha.ready(function() {
                grecaptcha.execute('{{ config('services.google.recaptcha.site_key') }}', {action: 'contact'}).then(function(token) {
                    if (token) {
                    document.getElementById('recaptcha').value = token;
                    }
                });
            });
        </script>
    @endif

    <script type="text/javascript">
        let loading = `<span class="loading">
					<span style="background-color: #fff;"></span>
					<span style="background-color: #fff;"></span>
					<span style="background-color: #fff;"></span>
					</span>`;

        function process() {
            $('#sign-in').prop('disabled', true);
            let btn = document.getElementById('sign-in');					
            btn.innerHTML = loading;  
            document.querySelector('#loader-line')?.classList?.remove('hidden'); 
            return; 
        }
    </script>
    
@endsection
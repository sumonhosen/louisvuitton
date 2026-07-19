
<!DOCTYPE html>
<html lang="en">
	<head>
		<!-- Meta data -->
		<meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="">
	    <meta name="keywords" content="">
	    <meta name="description" content="">
		
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests"> 
        <!-- Title -->
        <title>{{ config('app.name') }}</title>

		<!-- Style css -->
		<link href="{{URL::asset('assets/admin/plugins/tippy/scale-extreme.css')}}" rel="stylesheet" />
		<link href="{{URL::asset('assets/admin/plugins/tippy/material.css')}}" rel="stylesheet" />

        <!--Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/logo.png')}}">

        <!-- Animate -->
        <link href="{{URL::asset('css/animated.css')}}" rel="stylesheet" />

        <!-- Bootstrap 5 -->
        <link href="{{URL::asset('assets/admin/plugins/bootstrap-5.0.2/css/bootstrap.min.css')}}" rel="stylesheet">

        <!-- Icons -->
        <link href="{{URL::asset('css/icons.css')}}" rel="stylesheet" />
        <link href="{{ asset('icons/fontawesome/css/fontawesome.min.css')}}" rel="stylesheet" />
        <link href="{{ asset('icons/fontawesome/css/brands.min.css')}}" rel="stylesheet" />
        <link href="{{ asset('icons/fontawesome/css/regular.min.css')}}" rel="stylesheet" />
        <link href="{{ asset('icons/fontawesome/css/solid.min.css')}}" rel="stylesheet" />

        <!-- P-scrollbar -->
        <link href="{{URL::asset('assets/admin/plugins/p-scrollbar/p-scrollbar.css')}}" rel="stylesheet" />

        <!-- Simplebar -->
        <link href="{{URL::asset('assets/admin/plugins/simplebar/css/simplebar.css')}}" rel="stylesheet">

        <!-- Tippy -->
        <link href="{{URL::asset('assets/admin/plugins/tippy/scale-extreme.css')}}" rel="stylesheet" />
        <link href="{{URL::asset('assets/admin/plugins/tippy/material.css')}}" rel="stylesheet" />

        <!-- Toastr -->
        <link href="{{URL::asset('assets/admin/plugins/toastr/toastr.min.css')}}" rel="stylesheet" />

        <link href="{{URL::asset('assets/admin/plugins/awselect/awselect.min.css')}}" rel="stylesheet" />

        <!-- All Styles -->
        <link href="{{URL::asset('assets/admin/css/app.css')}}" rel="stylesheet" />

	</head>

	<body class="app sidebar-mini white-background light-theme">

        <!-- Page -->
        <div class="page">
            <div class="page-main">
                <!-- App-Content -->			
                <div class="main-content">
                    <div class="side-app">

                        @yield('content')

                    </div>                   
                </div>
            </div><!-- End Page -->
        </div>

        <!-- FOOTER -->
        <footer class="footer">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-12 col-sm-12 text-center">
                        <span class="text-muted fs-11">{{ __('Copyright') }} © {{ date("Y") }} <a href="{{ config('app.url') }}">{{ config('app.name') }}</a>. {{ __('All rights reserved') }}</span>
                    </div>
                    <div class="col-md-12 col-sm-12 text-center">
                        <span class="fs-10 font-weight-bold text-info">World Bank Development</span>
                    </div>
                </div>
            </div>
        </footer>
        <!-- END FOOTER -->
	</body>
</html>



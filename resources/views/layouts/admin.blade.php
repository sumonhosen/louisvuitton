<?php
	$themeClass = '';
	if (!empty($_COOKIE['theme'])) {
		if ($_COOKIE['theme'] == 'dark') {
			$themeClass = 'dark-theme';
		} else if ($_COOKIE['theme'] == 'light') {
			$themeClass = 'light-theme';
		}  
	} elseif (empty($_COOKIE['theme'])) {
		$themeClass = auth()->user()->theme;
		// setcookie('theme', $themeClass);
	} else {
		$themeClass = config('settings.default_theme');
		// setcookie('theme', $themeClass);
	}
?>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
		<!-- METADATA -->
		<meta charset="UTF-8">
		<meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
		<meta content="" name="description">
		<meta content="" name="author">
		<meta name="keywords" content=""/>
		
        <!-- CSRF TOKEN -->
        
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests"> 
        
      <!--Favicon -->
        <link rel="shortcut icon" type="image/png" href="{{asset('img/opengraph_v1.png')}}">
        <!-- Animate -->
        <link href="{{URL::asset('assets/admin/css/animated.css')}}" rel="stylesheet" />

        <!-- Bootstrap 5 -->
        <link href="{{URL::asset('assets/admin/plugins/bootstrap-5.0.2/css/bootstrap.min.css')}}" rel="stylesheet">

        <!-- Icons -->
        <link href="{{URL::asset('assets/admin/css/icons.css')}}" rel="stylesheet" />
        <link href="{{ asset('assets/admin/icons/fontawesome/css/fontawesome.min.css')}}" rel="stylesheet" />
        <link href="{{ asset('assets/admin/icons/fontawesome/css/brands.min.css')}}" rel="stylesheet" />
        <link href="{{ asset('assets/admin/icons/fontawesome/css/regular.min.css')}}" rel="stylesheet" />
        <link href="{{ asset('assets/admin/icons/fontawesome/css/solid.min.css')}}" rel="stylesheet" />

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

	<body class="app sidebar-mini <?php echo $themeClass; ?>">

		<div id="loader-line" class="hidden"></div>

		<!-- LOADER -->
		{{-- <div id="preloader" >
			<img src="{{URL::asset('img/svgs/preloader.gif')}}" alt="loader">           
		</div> --}}
		<!-- END LOADER -->

		<!-- PAGE -->
		<div class="page">
			<div class="page-main">

				@include('layouts.admin-nav-aside')

				<!-- APP CONTENT -->			
				<div class="app-content main-content">

					<div class="side-app">

						@include('layouts.admin-nav-top')

                        {{-- @include('layouts.flash') --}}

						@yield('page-header')

						@yield('content')						

                    </div>                   
                </div>
                <!-- END APP CONTENT -->

               <!-- FOOTER -->
                <footer class="footer">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-12 col-sm-12 text-center">
                                <span class="text-muted fs-11">{{ __('Copyright') }} © {{ date("Y") }} <a href="{{ config('app.url') }}">{{ config('app.name') }}</a>. {{ __('All rights reserved') }}</span>
                            </div>
                            <div class="col-md-12 col-sm-12 text-center">
                                <span class="fs-10 font-weight-bold text-info">{{ config('app.version') }}</span>
                            </div>
                        </div>
                    </div>
                </footer>
                <!-- END FOOTER -->
          
            </div>		
        </div><!-- END PAGE -->
        
		@include('layouts.admin-footer-backend')        

	</body>
</html>



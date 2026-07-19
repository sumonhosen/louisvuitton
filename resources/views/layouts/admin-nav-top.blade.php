<!-- TOP MENU BAR -->
<div class="app-header header">
    <div class="container-fluid"> 
    
        <div class="d-flex">
            
            <a class="header-brand" href="{{ route('admin.dashboard') }}">
                <img src="{{URL::asset('assets/img/logo.png')}}" class="header-brand-img desktop-lgo" alt="Polly logo" width="55px" height="55px">
                <img src="{{URL::asset('assets/img/logo.png')}}" class="header-brand-img mobile-logo" alt="Polly logo">
            </a>
            
            <div class="app-sidebar__toggle nav-link icon" data-toggle="sidebar">
                <a class="open-toggle menuopenclosenewicon" href="{{url('#')}}">
                    {{-- <span class="fa fa-align-left header-icon"></span> --}}
                    <svg class="MuiSvgIcon-root MuiSvgIcon-fontSizeMedium css-8abao4" focusable="false" aria-hidden="true" viewBox="0 0 24 24" data-testid="MenuIcon">
                        <path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"></path>
                    </svg>
                    <svg class="MuiSvgIcon-root MuiSvgIcon-fontSizeMedium css-8abao4 d-none" focusable="false" aria-hidden="true" viewBox="0 0 24 24" data-testid="KeyboardDoubleArrowLeftIcon">
                        <path d="M17.59 18 19 16.59 14.42 12 19 7.41 17.59 6l-6 6z"></path>
                        <path d="m11 18 1.41-1.41L7.83 12l4.58-4.59L11 6l-6 6z"></path>
                    </svg>
                    <svg class="MuiSvgIcon-root MuiSvgIcon-fontSizeMedium css-8abao4 d-none" focusable="false" aria-hidden="true" viewBox="0 0 24 24" data-testid="KeyboardDoubleArrowRightIcon">
                        <path d="M6.41 6 5 7.41 9.58 12 5 16.59 6.41 18l6-6z"></path>
                        <path d="m13 6-1.41 1.41L16.17 12l-4.58 4.59L13 18l6-6z"></path>
                    </svg>
                    <span class="MuiTouchRipple-root css-w0pj6f"></span>
                </a>
            </div>
           
             <div class="mt-2 ml-9 desktop-visibale-logo">
                <a class="" href="{{url('/')}}">
                    <img src="{{URL::asset('assets/img/logo.png')}}" class="" width="37px" height="37px" alt="Admintro logo">
                </a>
            </div>
           
            <div class="d-flex order-lg-2 ml-auto"> 
                <div class="dropdown profile-dropdown">
                    <a href="#" class="nav-link" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="float-right">
                            <img src="{{ asset('img/download.jpeg')}}" alt="img" class="avatar avatar-md">
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow animated" style="">
                        <div class="text-center pt-2">
                            <span class="text-center user fs-12 pb-0 font-weight-bold">Admin</span><br>
                            <span class="text-center fs-12 text-muted">Administrato</span>
                            <div class="dropdown-divider mt-3"></div>    
                        </div>
                        
              
                        <a class="dropdown-item d-flex" href="">
                            <span class="profile-icon fa-solid fa-id-badge"></span>
                            <span class="fs-12">Profile Settings</span>
                        </a>
                        
                        <a class="dropdown-item d-flex" href="" onclick="event.preventDefault();
                            document.getElementById('logout-form').submit();"> 
                            <span class="profile-icon fa-solid fa-right-from-bracket"></span>          
                            <div class="fs-12">Logout</div>                            
                        </a>
                        <form id="logout-form" action="{{route('admin.logout')}}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
                        </div>
            <!-- END SEARCH BAR -->
            <!-- MENU BAR -->
        
            <!-- END MENU BAR -->
        </div>
    </div>
</div>
<!-- END TOP MENU BAR -->

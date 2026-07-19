<!-- SIDE MENU BAR -->
<aside class="app-sidebar"> 
    
    <ul class="side-menu app-sidebar3">
        <li class="side-item side-item-category mt-4 mb-3">{{ __('Admin Panel') }}</li>
      
        <li class="slide">
            <a class="side-menu__item" href="{{ route('admin.dashboard') }}">
                <div class="side-menu__icon"><i class="fa-solid fa-chart-tree-map"></i></div>
                <span class="side-menu__label">{{ __('Dashboard') }}</span>
            </a>
        </li>

        <li class="slide">
            <a class="side-menu__item" data-toggle="slide" href="#">
                <div class="side-menu__icon"><i class="fa-solid fa-sack-dollar"></i></div>                  
                <span class="side-menu__label">Products</span>
                <i class="angle fa fa-angle-right"></i>
            </a>
            <ul class="slide-menu">
                <li>
                    <a href="{{ route('admin.product-show')}}" class="slide-item">
                        <div class="slide-child-icon"></div> Products list
                    </a>
                </li>
                <li>
                    <a href="{{route('admin.product-create')}}" class="slide-item">
                        <div class="slide-child-icon"></div> Add
                    </a>
                </li>
            </ul>
        </li>



        <li class="slide">
            <a class="side-menu__item" data-toggle="slide" href="#">
                <div class="side-menu__icon"><i class="fa-solid fa-sack-dollar"></i></div>                  
                <span class="side-menu__label">Financial Management</span>
                <i class="angle fa fa-angle-right"></i>
            </a>
            <ul class="slide-menu">
                <li>
                    <a href="{{ route('admin.withdraw-show') }}" class="slide-item">
                        <div class="slide-child-icon"></div> Withdraw History
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.recharge-show') }}" class="slide-item">
                        <div class="slide-child-icon"></div> Recharge Record
                    </a>
                </li>
            </ul>
        </li>


        <li class="slide">
            <a class="side-menu__item" data-toggle="slide" href="#">
                <div class="side-menu__icon"><i class="fa-solid fa-sack-dollar"></i></div>                  
                <span class="side-menu__label">Member Management</span>
                <i class="angle fa fa-angle-right"></i>
            </a>
            <ul class="slide-menu">
                <li>
                    <a href="{{ route('admin.user-show') }}" class="slide-item">
                        <div class="slide-child-icon"></div> Member List
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.bankcard-show') }}" class="slide-item">
                        <div class="slide-child-icon"></div> Bank Card
                    </a>
                </li>
            </ul>
        </li>
        <li class="slide">
            <a class="side-menu__item" href="{{ route('admin.customerorder-show') }}">
                <div class="side-menu__icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                <span class="side-menu__label">{{ __('Member Orders') }}</span>
            </a>
        </li>
        
        @if(auth()->user()->isRole === 'superadmin')
            <li class="slide">
                <a class="side-menu__item" href="{{ route('admin.users-show') }}">
                    <div class="side-menu__icon"><i class="fa-solid fa-users"></i></div>
                    <span class="side-menu__label">{{ __('Users Management') }}</span>
                </a>
            </li>
        @endif

    {{--
       <li class="slide">
            <a class="side-menu__item" href="{{ route('admin.user-show') }}">
                <div class="side-menu__icon"><i class="fa-solid fa-users"></i></div>
                <span class="side-menu__label">{{ __('Member Management') }}</span>
            </a>
        </li>
      
        <li class="slide">
            <a class="side-menu__item" href="{{ route('admin.withdraw-show') }}">
                <div class="side-menu__icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                <span class="side-menu__label">{{ __('All Withdraw') }}</span>
            </a>
        </li>
        
        <li class="slide">
            <a class="side-menu__item" href="{{ route('admin.recharge-show') }}">
                <div class="side-menu__icon"><i class="fa-solid fa-wallet"></i></div>
                <span class="side-menu__label">{{ __('All Recharge') }}</span>
            </a>
        </li> --}}

        <li class="slide">
            <a class="side-menu__item" href="{{ route('admin.setting')}}">
                <div class="side-menu__icon"><i class="fa-solid fa-cog"></i></div>
                <span class="side-menu__label">{{ __('Settings') }}</span>
            </a>
        </li>

    </ul>
</aside>
<!-- END SIDE MENU BAR -->
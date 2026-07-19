<div class="home_menu">
    <div class="bottombar">
       <a class="bottombar_icons home-icon" 
            href="{{ route('user.dashboard') }}" 
            style="color: {{ Request::routeIs('user.dashboard') ? '#fd211d' : 'inherit' }};">
                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 1024 1024" height="25" width="25" xmlns="http://www.w3.org/2000/svg">
                    <path d="M946.5 505L534.6 93.4a31.93 31.93 0 0 0-45.2 0L77.5 505c-12 12-18.8 28.3-18.8 45.3 0 35.3 28.7 64 64 64h43.4V908c0 17.7 14.3 32 32 32H448V716h112v224h265.9c17.7 0 32-14.3 32-32V614.3h43.4c17 0 33.3-6.7 45.3-18.8 24.9-25 24.9-65.5-.1-90.5z"></path>
                </svg>
                <p>হোম</p>
            </a>
            <a class="bottombar_icons card-icon" 
            href="{{ route('show-wallet') }}" 
            style="color: {{ Request::routeIs('show-wallet') ? '#fd211d' : 'inherit' }};">
                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="25" width="25" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v1H0V4zm0 3v5a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7H0zm3 2h1a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-1a1 1 0 0 1 1-1z"></path>
                </svg>
                <p>কিস্তি / কার্ড</p>
            </a>
            <a href="{{ route('customer-service') }}" 
            class="bottombar_icons help-icon" 
            style="color: {{ Request::routeIs('customer-service') ? '#fd211d' : 'inherit' }};">
                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="25" width="25" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C6.486 2 2 6.486 2 12v4.143C2 17.167 2.897 18 4 18h1a1 1 0 0 0 1-1v-5.143a1 1 0 0 0-1-1h-.908C4.648 6.987 7.978 4 12 4s7.352 2.987 7.908 6.857H19a1 1 0 0 0-1 1V18c0 1.103-.897 2-2 2h-2v-1h-4v3h6c2.206 0 4-1.794 4-4 1.103 0 2-.833 2-1.857V12c0-5.514-4.486-10-10-10z"></path>
                </svg>
                <p>সাহায্য</p>
            </a>
            <a href="{{ route('profile') }}" 
            class="bottombar_icons profile-icon" 
            style="color: {{ Request::routeIs('profile') ? '#fd211d' : 'inherit' }};">
                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="25" width="25" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"></path>
                </svg>
                <p>প্রোফাইল</p>
            </a>

    </div>
</div>
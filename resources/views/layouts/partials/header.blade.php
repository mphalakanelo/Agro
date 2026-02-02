<div class="header">
    <div class="header-left">
        <div class="menu-icon dw dw-menu"></div>

    </div>
    <div class="header-right">

        <div class="user-info-dropdown">
            <div class="dropdown">
                <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                    <span class="user-icon">
                        <img class="img-fluid" id="user-icon" style="width: 100%;height:100%" src="{{ isset(auth()->user()->profile->profile_picture) ? Storage::disk('s3')->url(auth()->user()->profile->profile_picture) : 'https://via.placeholder.com/150' }}" alt="">
                    </span>
                    <span class="user-name">{{ isset(auth()->user()->profile->firstname) ? auth()->user()->profile->firstname :  '' }} {{ isset(auth()->user()->profile->lastname) ? auth()->user()->profile->lastname : ''  }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                    <a class="dropdown-item" href="{{ route('userprofile.profile') }}"><i class="dw dw-user1"></i> Profile</a>
                    <a class="dropdown-item" href="{{ route('contactPage') }}"><i class="dw dw-help"></i> Help</a>
                    <a class="dropdown-item" href="{{ route('logout') }}"><i class="dw dw-logout"></i> Log Out</a>
                </div>
            </div>
        </div>
    </div>
</div>
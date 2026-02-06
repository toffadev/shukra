<div class="wrap">
    <div class="header-left">
        <a href="">
            <img class="" id="logo_header_mobile" alt="" src="{{asset('assets/images/logo/logo.png')}}" data-light="images/logo/logo.png" data-dark="images/logo/logo-dark.png" data-width="154px" data-height="52px" data-retina="images/logo/logo@2x.png">
        </a>
        <div class="button-show-hide">
            <i class="icon-menu-left"></i>
        </div>
        {{--@livewire('admin.search')--}}

    </div>
    <div class="header-grid">
        <div class="header-item button-dark-light">
            <i class="icon-moon"></i>
        </div>
        <div class="header-item button-zoom-maximize">
            <div class="">
                <i class="icon-maximize"></i>
            </div>
        </div>

        <div class="popup-wrap user type-header">
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="header-user wg-user">
                            <span class="image">
                                <img src="{{asset('assets/images/avatar/user-1.png')}}" alt="">
                            </span>
                            <span class="flex flex-column">
                                <span class="body-title mb-2">Administrateur</span>
                                <span class="text-tiny">Admin</span>
                            </span>
                        </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end has-content" aria-labelledby="dropdownMenuButton3" >
                    <li>
                        <a href="{{route('dashboard')}}" wire:navigate class="user-item">
                            <div class="icon">
                                <i class="icon-user"></i>
                            </div>
                            <div class="body-title-2">Account</div>
                        </a>
                    </li>
                    <li>
                        <a class="user-item" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();" href="/" target="_blank">
                            <div class="icon">
                                <i class="icon-log-out"></i>
                            </div>
                            <div class="body-title-2">Se déconnecter</div>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

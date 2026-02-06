<div class="box-logo">
    <a href="{{route('admin')}}" wire:navigate id="site-logo-inner">
        <img class="" alt="" src="{{asset('clients/assets/images/logo-shukrani.png')}}" data-light="{{asset('clients/assets/images/logo-sukrani3.png')}}" style="width: 150px; height: 60px;" data-dark="{{asset('assets/images/logo/logo-dark.png')}}" >
    </a>
    <div class="button-show-hide">
        <i class="icon-menu-left"></i>
    </div>
</div>
<div class="center">
    <div class="center-item">
        <div class="center-heading">Admin</div>
        <ul class="menu-list">
            <li class="menu-item has-children active">
                <a href="javascript:void(0);" class="menu-item-button">
                    <div class="icon"><i class="icon-grid"></i></div>
                    <div class="text">Dashboard</div>
                </a>
                <ul class="sub-menu" style="display: block;">
                    <li class="sub-menu-item">
                        <a href="{{route('admin')}}" wire:navigate class="active">
                            <div class="text">Accueil</div>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
    <div class="center-item">
        <div class="center-heading">Nos services</div>
        <ul class="menu-list">
            <li class="menu-item has-children">
                <a href="javascript:void(0);" class="menu-item-button">
                    {{--<div class="icon"><i class="icon-shopping-cart"></i></div>--}}
                    <div class="icon"><i class="icon-layers"></i></div>
                    <div class="text">Kits</div>
                </a>
                <ul class="sub-menu">
                    <li class="sub-menu-item">
                        <a href="{{route('addcategory')}}" wire:navigate class="">
                            <div class="text">Ajouter</div>
                        </a>
                    </li>
                    <li class="sub-menu-item">
                        <a href="{{route('category')}}" wire:navigate class="">
                            <div class="text">Liste</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item has-children">
                <a href="javascript:void(0);" class="menu-item-button">
                    <div class="icon"><i class="icon-layers"></i></div>
                    <div class="text">Produit de kit</div>
                </a>
                <ul class="sub-menu">
                    <li class="sub-menu-item">
                        <a href="{{route('products')}}" wire:navigate class="">
                            <div class="text">liste</div>
                        </a>
                    </li>
                    <li class="sub-menu-item">
                        <a href="{{route('addproduct')}}" wire:navigate class="">
                            <div class="text">Ajouter</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item has-children">
                <a href="javascript:void(0);" class="menu-item-button">
                    <div class="icon"><i class="icon-file-plus"></i></div>
                    <div class="text">Commandes</div>
                </a>
                <ul class="sub-menu">
                    <li class="sub-menu-item">
                        <a href="{{route('orders')}}" wire:navigate class="">
                            <div class="text"> liste</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item has-children">
                <a href="javascript:void(0);" class="menu-item-button">
                    <div class="icon"><i class="icon-file-plus"></i></div>
                    <div class="text">Transactions</div>
                </a>
                <ul class="sub-menu">
                    <li class="sub-menu-item">
                        <a href="{{route('payments')}}" wire:navigate class="">
                            <div class="text"> liste</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item has-children">
                <a href="javascript:void(0);" class="menu-item-button">
                    <div class="icon"><i class="icon-user"></i></div>
                    <div class="text">Utilisateurs</div>
                </a>
                <ul class="sub-menu">
                    <li class="sub-menu-item">
                        <a href="{{route('users')}}" wire:navigate class="">
                            <div class="text">Liste</div>
                        </a>
                    </li>
                    <li class="sub-menu-item">
                        <a href="login.html" class="">
                            <div class="text">Login</div>
                        </a>
                    </li>
                    <li class="sub-menu-item">
                        <a href="sign-up.html" class="">
                            <div class="text">Sign up</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item has-children">
                <a href="javascript:void(0);" class="menu-item-button">
                    <div class="icon"><i class="icon-user"></i></div>
                    <div class="text">Donations</div>
                </a>
                <ul class="sub-menu">
                    <li class="sub-menu-item">
                        <a href="{{route('donations')}}" wire:navigate class="">
                            <div class="text">Liste</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item has-children">
                <a href="javascript:void(0);" class="menu-item-button">
                    <div class="icon"><i class="icon-user-plus"></i></div>
                    <div class="text">Partenaires</div>
                </a>
                <ul class="sub-menu">
                    <li class="sub-menu-item">
                        <a href="{{route('partnerships')}}" wire:navigate class="">
                            <div class="text">Liste</div>
                        </a>
                    </li>
                    <li class="sub-menu-item">
                        <a href="{{route('addpartnership')}}" wire:navigate class="">
                            <div class="text">Ajouter</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item has-children">
                <a href="javascript:void(0);" class="menu-item-button">
                    <div class="icon"><i class="icon-user-plus"></i></div>
                    <div class="text">Blogs</div>
                </a>
                <ul class="sub-menu">
                    <li class="sub-menu-item">
                        <a href="{{route('blogs')}}" wire:navigate class="">
                            <div class="text">Liste</div>
                        </a>
                    </li>
                    <li class="sub-menu-item">
                        <a href="{{route('addblog')}}" wire:navigate class="">
                            <div class="text">Ajouter</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item has-children">
                <a href="javascript:void(0);" class="menu-item-button">
                    <div class="icon"><i class="icon-edit"></i></div>
                    <div class="text">Témoignages</div>
                </a>
                <ul class="sub-menu">
                    <li class="sub-menu-item">
                        <a href="{{route('testimonials')}}" wire:navigate class="">
                            <div class="text">Liste</div>
                        </a>
                    </li>
                    <li class="sub-menu-item">
                        <a href="{{route('addtestimonial')}}" wire:navigate class="">
                            <div class="text">Ajouter</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item has-children">
                <a href="javascript:void(0);" class="menu-item-button">
                    <div class="icon"><i class="icon-edit"></i></div>
                    <div class="text">Galéries</div>
                </a>
                <ul class="sub-menu">
                    <li class="sub-menu-item">
                        <a href="{{route('galleries')}}" wire:navigate class="">
                            <div class="text">Liste</div>
                        </a>
                    </li>
                    <li class="sub-menu-item">
                        <a href="{{route('addgallery')}}" wire:navigate class="">
                            <div class="text">Ajouter</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item has-children">
                <a href="javascript:void(0);" class="menu-item-button">
                    <div class="icon"><i class="icon-edit"></i></div>
                    <div class="text">Code promo</div>
                </a>
                <ul class="sub-menu">
                    <li class="sub-menu-item">
                        <a href="{{route('promotions')}}" wire:navigate class="">
                            <div class="text">Liste</div>
                        </a>
                    </li>
                    <li class="sub-menu-item">
                        <a href="{{route('addpromotion')}}" wire:navigate class="">
                            <div class="text">Ajouter</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item has-children">
                <a href="javascript:void(0);" class="menu-item-button">
                    <div class="icon"><i class="icon-edit"></i></div>
                    <div class="text">Faq</div>
                </a>
                <ul class="sub-menu">
                    <li class="sub-menu-item">
                        <a href="{{route('faqs')}}" wire:navigate class="">
                            <div class="text">Liste</div>
                        </a>
                    </li>
                    <li class="sub-menu-item">
                        <a href="{{route('addfaq')}}" wire:navigate class="">
                            <div class="text">Ajouter</div>
                        </a>
                    </li>
                </ul>
            </li>
            {{--<li class="menu-item">
                <a href="gallery.html" class="">
                    <div class="icon"><i class="icon-image"></i></div>
                    <div class="text">Gallery</div>
                </a>
            </li>--}}
        </ul>
    </div>
</div>
<div class="bot text-center">
    <div class="wrap">
        <div class="mb-20">
            <img src="images/menu-left/img-bot.png" alt="">
        </div>
        <div class="mb-20">
            <h6>Quel service encore?</h6>
        </div>
        <a href="#" class="tf-button w-full">Contact</a>
    </div>
</div>

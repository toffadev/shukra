<div>
    <!-- Header Top Start -->
    <style>
        .swal-small-popup {
            font-size: 0.875rem; /* Taille de texte plus petite */
            width: 300px; /* Taille de la boîte d'alerte */
        }
        .custom-icon {
            font-size: 20px; /* Taille de l'icône */
            color: #000000; /* Couleur de l'icône */
            transition: transform 0.3s; /* Ajout d'une animation de transition */
        }

        .custom-icon:hover {
            transform: scale(1.1); /* Effet d'agrandissement au survol */
        }

    </style>
    <div class="header-top header-top-one bg-theme-two" >
        <div class="container-fluid">
            <div class="row align-items-center justify-content-center">

                <div class="col mt-10 mb-10 d-none d-md-flex">
                    <!-- Header Top Left Start -->
                    <div class="header-top-left">
                        <p>Finançons la vie</p>
                        <p>Assistance: <a href="tel:0774520494">07 745 20 494</a></p>
                    </div><!-- Header Top Left End -->
                </div>

                <div class="col mt-10 mb-10">
                    <!-- Header Language Currency Start -->
                    <ul class="header-lan-curr">

                        <li><a href="#">Fr</a>
                            <ul>
                                <li><a href="#">En</a></li>
                            </ul>

                        </li>

                        <li><a href="#">euro</a>
                            <ul>
                                <li><a href="#">Fcfa</a></li>
                            </ul>
                        </li>

                    </ul><!-- Header Language Currency End -->
                </div>

                <div class="col mt-10 mb-10">
                    <!-- Header Shop Links Start -->
                    <div class="header-top-right">
                        @if(auth()->check())
                            <p><a href="{{ route('account') }}" wire:navigate><i class="bi bi-person-circle custom-icon"></i></a></p>
                        @else
                            <p>
                                <a href="#" wire:click.prevent="inscrire">S'inscrire</a>
                                <a href="#" wire:click.prevent="connecter">Se connecter</a>
                            </p>
                        @endif
                    </div>
                    <!-- Header Shop Links End -->
                </div>

            </div>
        </div>
    </div><!-- Header Top End -->

    <!-- Header Bottom Start -->
    <div class="header-bottom header-bottom-one header-sticky">
        <div class="container-fluid">
            <div class="row menu-center align-items-center justify-content-between">

                <div class="col mt-15 mb-15">
                    <!-- Logo Start -->
                    <div class="header-logo">
                        <a href="{{route('index')}}" wire:navigate>
                            <img src="{{asset('clients/assets/images/logo-shukrani.png')}}"  style="width: 150px; height: 50px;" alt="Jadusona">
                        </a>
                    </div><!-- Logo End -->
                </div>

                <div class="col order-2 order-lg-3">
                    <!-- Header Advance Search Start -->
                    <div class="header-shop-links">

                        {{--<div class="header-search">
                            <button class="search-toggle"><img src="{{asset('clients/assets/images/icons/search.png')}}" alt="Search Toggle"><img class="toggle-close" src="{{asset('clients/assets/images/icons/close.png')}}" alt="Search Toggle"></button>
                            <div class="header-search-wrap">
                                <form wire:submit.prevent>
                                    <input type="text" placeholder="Saisissez le nom d'une catégorie" wire:model.live="search">
                                    --}}{{--<button type="submit"><img src="{{ asset('clients/assets/images/icons/search.png') }}" alt="Search"></button>--}}{{--
                                </form>
                            </div>

                        </div>--}}

                       {{-- <div class="header-wishlist">
                            <a href="#"><img src="{{asset('clients/assets/images/icons/wishlist.png')}}" alt="Wishlist"> <span>02</span></a>
                        </div>--}}

                        <div class="header-mini-cart">
                            <a href="{{ route('cart.show') }}" wire:navigate><img src="{{asset('clients/assets/images/icons/cart.png')}}" alt="Cart">
                                <span>{{ $itemCount }}
                                    (€{{ number_format($totalAmount, 2) }})
                                     {{--@if($discountAmount > 0)
                                        <small>(Réduction appliquée)</small>
                                    @endif--}}
                                </span></a>
                        </div>

                    </div><!-- Header Advance Search End -->
                </div>

                <div class="col order-3 order-lg-2">
                    <div class="main-menu d-none d-lg-block">
                        <nav>
                            <ul>
                                <li class="{{Route::currentRouteName() == 'index' ? 'active' : ''}}"><a href="{{route('index')}}" wire:navigate>Accueil</a>
                                </li>
                                <li class="{{Route::currentRouteName() == 'shop' ? 'active' : ''}}"><a href="{{route('shop')}}" wire:navigate>Kits</a></li>
                                <li class="{{Route::currentRouteName() == 'donation.page' ? 'active' : ''}}"><a href="{{route('donation.page')}}" wire:navigate>Don </a></li>

                                <li class="{{Route::currentRouteName() == 'about' ? 'active' : ''}}"><a href="{{route('about')}}" wire:navigate>A propos</a></li>
                                <li class="{{Route::currentRouteName() == 'contact' ? 'active' : ''}}"><a href="{{route('contact')}}" wire:navigate>Contact</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div class="mobile-menu order-4 d-block d-lg-none col" wire:ignore></div>
            </div>
        </div>
    </div><!-- Header BOttom End -->

    {{--<script>
        window.addEventListener('cart-updated', event => {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: event.detail.message,
                timer: 1500,
                showConfirmButton: false
            });
        });
    </script>--}}
   {{-- <script>
        window.addEventListener('cart-updated', event => {
            Swal.fire({
                icon: 'success',
                title: 'Ajouté au panier',
                text: event.detail.message,
                position: 'top-end', // Place l'alerte dans le coin supérieur droit, proche de l'icône du panier
                toast: true, // Utilise le mode toast pour rendre l'alerte plus petite et discrète
                timer: 1500, // Durée avant disparition
                timerProgressBar: true, // Affiche une barre de progression
                showConfirmButton: false, // Désactive le bouton de confirmation
                customClass: {
                    popup: 'swal-small-popup', // Classe personnalisée pour modifier la taille
                },
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
        });
    </script>--}}
    <script>
        window.addEventListener('cart-updated', event => {
            console.log("Evenement recu :", event);
            // Récupérer le montant de réduction depuis l'événement
            let detail = Array.isArray(event.detail) ? event.detail[0] : event.detail;

            let discountAmount = detail.discountAmount || null;
            let message = detail.message || "Produit ajouté au panier avec succès!";
            Swal.fire({
                icon: 'success',
                title: 'Produit ajouté!',
                text: message,
                position: 'top-end',
                toast: true,
                timer: 1500,
                timerProgressBar: true,
                showConfirmButton: false
            });
        });
    </script>

</div>

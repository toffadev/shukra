@extends('composants.layouts.app')
@section('content')
    {{--<style>
        /* Gestion du texte pour les images sombres */
        .banner.dark-image .content h1,
        .banner.dark-image .content a {
            color: white !important; /* Utilisation de !important pour prioriser cette couleur */
        }

        /* Overlay léger si nécessaire, mais sans modifier la position */
        .banner.dark-image .content {
            background-color: rgba(0, 0, 0, 0.3); /* Overlay léger uniquement autour du texte */
            padding: 10px; /* Optionnel : Pour améliorer la lisibilité */
        }
        /* Garder le reste du style intact pour ne pas décaler le texte */
    </style>--}}
    <style>
        /* Gestion du texte pour les images sombres */
        #banner1.dark-image .content h1,
        #banner1.dark-image .content a,
        #banner2.dark-image .content h1,
        #banner2.dark-image .content a,
        #banner4.dark-image .shop-link,
        #banner3.dark-image .content h1,
        #banner3.dark-image .content h2,
        #banner3.dark-image .content a,
        #banner5.dark-image .shop-link{
            color: white !important; /* Utilisation de !important pour prioriser cette couleur */
        }

        /* Overlay léger si nécessaire, mais sans modifier la position */
        #banner1.dark-image .content,
        #banner2.dark-image .content,
        #banner4.dark-image .shop-link,
        #banner3.dark-image .content,
        #banner5.dark-image .shop-link{
            background-color: rgba(0, 0, 0, 0.3); /* Overlay léger uniquement autour du texte */
            padding: 10px; /* Optionnel : Pour améliorer la lisibilité */
        }

        .carousel-item img {
            width: 100%;
            height: 200px; /* Ajustez la hauteur selon vos besoins */
            object-fit: cover; /* Assure que l'image couvre le conteneur sans déformation */
        }

        .accordion-item {
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .accordion-button {
            background-color: #f8f9fa;
            color: #333;
            font-weight: bold;
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        .accordion-button:focus {
            box-shadow: none;
        }

        .accordion-body {
            background-color: #ffffff;
            padding: 20px;
            border-top: 1px solid #ddd;
            border-bottom-left-radius: 5px;
            border-bottom-right-radius: 5px;
        }
        .carousel-control-prev,
        .carousel-control-next {
            width: 5%;
        }
        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            width: 30px;
            height: 30px;
        }
        .testimonial-content {
            max-width: 800px;
            margin: 0 auto;
        }
        .image-wrapper {
            width: 80px;
            height: 80px;
            overflow: hidden;
        }
        .image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .testimonial-author {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
    </style>
    <!-- Hero Section Start -->
    <div class="hero-section section">
        <!-- Hero Slider Start -->
        <div class="hero-slider hero-slider-one fix">

            <!-- Hero Item Start -->
            <div class="hero-item" style="background-image: url({{asset('clients/assets/images/hero/hero-1.jpg')}})">

                <!-- Hero Content -->
                <div class="hero-content">

                    <h1>Obtenir 35% du <br>dernier kit pour bébé</h1>
                    <a href="{{route('shop')}}" wire:navigate>ACHETER</a>

                </div>

            </div><!-- Hero Item End -->

            <!-- Hero Item Start -->
            <div class="hero-item" style="background-image: url({{asset('clients/assets/images/hero/hero-2.jpg')}})">

                <!-- Hero Content -->
                <div class="hero-content">

                    <h1>Obtenir 35% du <br>dernier produit pour bébé</h1>
                    <a href="{{route('shop')}}" wire:navigate>ACHETER</a>

                </div>

            </div><!-- Hero Item End -->

        </div><!-- Hero Slider End -->

    </div><!-- Hero Section End -->

    <!-- Banner Section Start -->
    {{--<div class="banner-section section mt-40">
        <div class="container-fluid">
            <div class="row row-10 mbn-20">
                @foreach($categories->take(3) as $index => $category)
                    @php
                        // Choisir la première photo, si elle existe
                        $photo = $category->photos->first();
                    @endphp

                    @if($index === 0)
                        @php
                            // Diviser le nom en mots
                        $words = explode(' ', $category->name);
                        $totalWords = count($words);

                        // Calculer le point de séparation pour équilibrer les deux parties
                        $half = ceil($totalWords / 2); // Utiliser ceil pour arrondir vers le haut
                        $firstPart = array_slice($words, 0, $half);
                        $secondPart = array_slice($words, $half);
                        @endphp
                        <!-- Premier élément -->
                        <div class="col-lg-4 col-md-6 col-12 mb-20">
                            <div class="banner banner-1 content-left content-middle" id="banner1">
                                <a href="#" class="">
                                    <img id="myImage1" src="{{ $photo ? asset('storage/' . $photo->photo) : asset('clients/assets/images/banner/banner-1.jpg') }}" width="560" height="213" alt="Banner Image">
                                </a>
                                <div class="content">
                                    <h1>{{ implode(' ', $firstPart) }} <br>{{ implode(' ', $secondPart) }} <br>GET 30% OFF</h1>
                                    <a href="#" data-hover="ACHETER">ACHETER</a>
                                </div>
                            </div>
                        </div>

                    @elseif($index === 1)
                        <!-- Deuxième élément -->
                        <div class="col-lg-4 col-md-6 col-12 mb-20">
                            <a href="#" class="banner banner-2">
                                <img src="{{ $photo ? asset('storage/' . $photo->photo) : asset('clients/assets/images/banner/banner-2.jpg') }}" alt="Banner Image">
                                <div class="content bg-theme-one">
                                    <h1>{{$category->name}}</h1>
                                </div>
                                <span class="banner-offer">25% off</span>
                            </a>
                        </div>

                    @elseif($index === 2)
                        @php
                            // Diviser le nom en mots
                        $words = explode(' ', $category->name);
                        $totalWords = count($words);

                        // Calculer le point de séparation pour équilibrer les deux parties
                        $half = ceil($totalWords / 2); // Utiliser ceil pour arrondir vers le haut
                        $firstPart = array_slice($words, 0, $half);
                        $secondPart = array_slice($words, $half);
                        @endphp
                        <!-- Troisième élément -->
                        <div class="col-lg-4 col-md-6 col-12 mb-20">
                            <div class="banner banner-1 content-left content-top" id="banner2">
                                <a href="#" class="image">
                                    <img id="myImage2" src="{{ $photo ? asset('storage/' . $photo->photo) : asset('clients/assets/images/banner/banner-3.jpg') }}" alt="Banner Image">
                                </a>
                                <div class="content">
                                    <h1>{{ implode(' ', $firstPart) }} <br>{{ implode(' ', $secondPart) }}</h1>
                                    <a href="#" data-hover="ACHETER">ACHETER</a>
                                </div>
                            </div>
                        </div>

                    @else
                        <!-- Autres éléments -->
                        <div class="col-lg-4 col-md-6 col-12 mb-20">
                            <div class="banner banner-1 content-left content-middle">
                                <a href="#" class="image">
                                    <img src="{{ $photo ? asset('storage/' . $photo->photo) : asset('clients/assets/images/banner/banner-1.jpg') }}" alt="Banner Image">
                                </a>
                                <div class="content">
                                    <h1>{{ $category->name }}</h1>
                                    <a href="#" data-hover="ACHETER">ACHETER</a>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>--}}
    <!-- Banner Section End -->
    <!-- Product Section Start -->
    <div class="product-section section section-padding">
        <div class="container">

            <div class="row">
                <div class="section-title text-center col mb-30">
                    <h1>kits populaires</h1>
                    <p>Retrouvez un kit populaire ici</p>
                </div>
            </div>

            <div class="row mbn-40">
                @foreach ($categories->take(3) as $index => $category)
                <div class="col-xl-3 col-lg-4 col-md-6 col-12 mb-40 mx-auto">
                    <div class="product-item">
                        <div class="product-inner">
                            <div class="image">
                                <img src="{{ $category->photos->isNotEmpty() ? asset('storage/' . $category->photos->first()->photo)
                                    : asset('clients/assets/images/product/product-1.jpg') }}" width="270" height="320" alt="Image">
                                <div class="image-overlay">
                                    <div class="action-buttons">
                                        <button class="add-to-cart-btn" data-category-id="{{ $category->id }}" data-quantity="1">
                                            ajouter au panier
                                        </button>
                                        <button class="add-to-cart-btn" data-category-id="{{ $category->id }}" data-quantity="1" data-don="true">
                                            Offrir un kit
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="content">
                                    <div class="content-left ">
                                        <h4 class="title"><a href="{{ route('categories.show', ['slug' => $category->slug]) }}">{{ $category->name }}</a></h4>
                                        <div class="ratting">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                            <i class="fa fa-star-o"></i>
                                        </div>
                                    </div>
                                    <div class="content-right">
                                        <span class="price">{{ $category->price ? '€' . number_format($category->price, 2) : 'N/A' }}</span>
                                        <a href="{{ route('categories.show', ['slug' => $category->slug]) }}" class="btn btn-danger my-3 w-100">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

        </div>
    </div><!-- Product Section End -->

    <!-- Banner Section Start -->
    {{--<div class="banner-section section section-padding pt-0 fix">
        <div class="row row-5 mbn-10">

            @foreach($categories->take(3) as $index => $category)
                @php
                    // Choisir la deuxième photo, si elle existe
                    $photo = $category->photos->skip(1)->first(); // On utilise skip(1) pour obtenir la deuxième photo
                @endphp

                @if($index === 0)
                    <!-- Premier élément -->
                    <div class="col-lg-4 col-md-6 col-12 mb-10">
                        <div class="banner banner-3" id="banner4">
                            <a href="#" class="image">
                                <img id="myImage4" src="{{ $photo ? asset('storage/' . $photo->photo) : asset('clients/assets/images/banner/banner-4.jpg') }}" alt="Banner Image">
                            </a>
                            <div class="content" style="background-image: url({{asset('clients/assets/images/banner/banner-3-shape.png')}})">
                                <h1>{{ $category->name }}</h1>
                                <h2>Jusqu'à 35% de réduction</h2>
                                <h4>2 - 5 ans</h4>
                            </div>
                            <a href="#" class="shop-link" data-hover="ACHETER">ACHETER</a>
                        </div>
                    </div>

                @elseif($index === 1)
                    <!-- Deuxième élément -->
                    <div class="col-lg-4 col-md-6 col-12 mb-10">
                        <div class="banner banner-4" id="banner3">
                            <a href="#" class="">
                                <img id="myImage3" src="{{ $photo ? asset('storage/' . $photo->photo) : asset('clients/assets/images/banner/banner-5.jpg') }}" style="width: 560px !important; height: 215px !important;" alt="Banner Image">
                            </a>
                            <div class="content">
                                <div class="content-inner">
                                    <h1>{{ $category->name }}</h1>
                                    <h2>Forfait 25% de réduction <br>Nouvelle tendance pour 2024</h2>
                                    <a href="#" data-hover="ACHETER">ACHETER</a>
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif($index === 2)
                    <!-- Troisième élément -->
                    <div class="col-lg-4 col-md-6 col-12 mb-10">
                        <div class="banner banner-5" id="banner5">
                            <a href="#" class="image">
                                <img id="myImage5" src="{{ $photo ? asset('storage/' . $photo->photo) : asset('clients/assets/images/banner/banner-6.jpg') }}" alt="Banner Image">
                            </a>
                            <div class="content" style="background-image: url({{ asset('clients/assets/images/banner/banner-5-shape.png') }})">
                                <h1>{{ $category->name }}</h1>
                                <h2>Forfait 25% de réduction</h2>
                            </div>
                            <a href="#" class="shop-link" data-hover="ACHETER">ACHETER</a>
                        </div>
                    </div>

                @else
                    <!-- Autres éléments, s'il y en avait -->
                    <div class="col-lg-4 col-md-6 col-12 mb-10">
                        <div class="banner banner-3">
                            <a href="#" class="image">
                                <img src="{{ $photo ? asset('storage/' . $photo->photo) : asset('clients/assets/images/banner/banner-4.jpg') }}" alt="Banner Image">
                            </a>
                            <div class="content" style="background-image: url({{asset('clients/assets/images/banner/banner-3-shape.png')}})">
                                <h1>{{ $category->name }}</h1>
                                <h2>Up to 35% off</h2>
                                <h4>2 - 5 Years</h4>
                            </div>
                            <a href="#" class="shop-link" data-hover="ACHETER">ACHETER</a>
                        </div>
                    </div>
                @endif
            @endforeach

        </div>
    </div>--}}
    <!-- Banner Section End -->

    <!-- Product Section Start -->
    <div class="product-section section section-padding pt-0">
        <div class="container">
            <div class="row mbn-40">

                <div class="col-lg-4 col-md-6 col-12 mb-40">

                    <div class="row">
                        <div class="section-title text-start col mb-30">
                            <h1>MEILLEUR DEAL</h1>
                            <p>Exclusive deals pour vous</p>
                        </div>
                    </div>

                    <div class="best-deal-slider w-100">

                        @foreach ($categories->take(3) as $index => $category)
                            <div class="slide-item"  data-category-id="{{ $category->id }}">
                                <div class="best-deal-product" {{--wire:dispatch="categoryChanged" wire:dispatch-data="{ categoryId: {{ $category->id }} }"--}}>

                                    <img src="{{ $category->photos->isNotEmpty() ? asset('storage/' . $category->photos->first()->photo) :
                                    asset('clients/assets/images/product/best-deal-1.jpg') }}" alt="Image" width="370" height="547">

                                    <div class="content-top">

                                        <div class="content-top-left">
                                            <h4 class="title"><a href="{{ route('categories.show', ['slug' => $category->slug]) }}" wire:navigate>{{ $category->name }}</a></h4>
                                            <div class="ratting">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star-half-o"></i>
                                            </div>
                                        </div>

                                        <div class="content-top-right">
                                            <span class="price">€{{ $category->price }} <span class="old">€{{ $category->price }}</span></span>
                                        </div>

                                    </div>

                                    <div class="content-bottom">
                                        <div class="countdown" data-countdown="2023/06/20"></div>
                                        <a href="#" data-hover="ACHETER">Acheter</a>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-8 col-md-6 col-12 ps-3 ps-lg-4 ps-xl-5 mb-40">

                    <div class="row">
                        <div class="section-title text-start col mb-30">
                            <h1>Les composants</h1>
                            <p>Tous les composants liés à ce kit</p>
                        </div>
                    </div>

                    {{--<div class="small-product-slider row row-7 mbn-40" id="product-list">
                        @foreach($products as $product)
                        <div class="col mb-40">
                            <div class="on-sale-product">
                                <a href="single-product.html" class="image">
                                    @if($product->image  && file_exists(public_path('storage/' . $product->image)))
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="" style="height: 165px;">
                                    @else
                                        <img src="{{asset('clients/assets/images/product/on-sale-7.jpg')}}" alt="Image">
                                    @endif
                                </a>

                                <div class="content text-center">
                                    <h4 class="title"><a href="#">{{$product->name}}</a></h4>
                                    <div class="ratting">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star-half-o"></i>
                                        <i class="fa fa-star-o"></i>
                                    </div>
                                </div>
                            </div>

                        </div>
                        @endforeach
                    </div>--}}
                    <livewire:clients.category-product-slider :category_id="$categories->first()->id" />
                </div>

            </div>
        </div>
    </div><!-- Product Section End -->

    <!-- Feature Section Start -->
    <div class="feature-section bg-theme-two section section-padding fix" style="background-image: url({{asset('clients/assets/images/pattern/pattern-dot.png')}});">
        <div class="container">
            <div class="feature-wrap row justify-content-between mbn-30">

                <div class="col-md-4 col-12 mb-30">
                    <div class="feature-item text-center">

                        <div class="icon"><img src="{{asset('clients/assets/images/feature/feature-1.png')}}" alt="Image"></div>
                        <div class="content">
                            <h3>Livraison gratuite</h3>
                            <p>À partir de 100€</p>
                        </div>

                    </div>
                </div>

                <div class="col-md-4 col-12 mb-30">
                    <div class="feature-item text-center">

                        <div class="icon"><img src="{{asset('clients/assets/images/feature/feature-2.png')}}" alt="Image"></div>
                        <div class="content">
                            <h3>Garantie de remboursement</h3>
                            <p>De retour sous 14 jours</p>
                        </div>

                    </div>
                </div>

                <div class="col-md-4 col-12 mb-30">
                    <div class="feature-item text-center">

                        <div class="icon"><img src="{{asset('clients/assets/images/feature/feature-3.png')}}" alt="Image"></div>
                        <div class="content">
                            <h3>Paiement sécurisé</h3>
                            <p>Sécurité des paiements</p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div><!-- Feature Section End -->

    <!-- Galleries Section Start -->
    {{--<div class="product-section section section-padding pt-0 mt-4">
        <div class="container">

            <div class="row">
                <div class="section-title text-center col mb-30">
                    <h1>Notre gallerie</h1>
                </div>
            </div>

            <div class="product-slider slick-space">
                @foreach ($galleries as $gallery)
                <div class="slick-slide">
                    <div class="product-item">
                        <div class="product-inner">
                            <div class="image">
                                @if($gallery->image && file_exists(public_path('storage/' .$gallery->image)))
                                    <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->image }}" class="d-block w-100">
                                @else
                                    <img src="{{ asset('clients/assets/images/brands/brand-1.png') }}" alt="Image" class="d-block w-100">
                                @endif

                            </div>

                        </div>
                    </div>
                </div>
               @endforeach
            </div>

        </div>
    </div>--}}<!-- Product Section End -->
    <!-- Galleries Section End -->

    <!-- Galleries Section Start -->
    <div class="product-section section section-padding pt-0 mt-4">
        <div class="container">
            <div class="row">
                <div class="section-title text-center col mb-30">
                    <h1>Notre galerie</h1>
                </div>
            </div>

            <div class="product-slider slick-space row">
                {{--@foreach ($galleries->where('type', 'image') as $gallery)--}}
                @foreach ($galleries as $gallery)
                    <div class="col-md-3 mb-40">
                        <div class="product-item">
                            <div class="image">
                                @if($gallery->type === 'image')
                                    @if($gallery->image && file_exists(public_path('storage/' . $gallery->image)))
                                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->name }}" class="img-fluid" style="object-fit: cover; height: 250px; width: 100%;">
                                    @else
                                        <img src="{{ asset('clients/assets/images/brands/brand-1.png') }}" alt="Image par défaut" class="img-fluid" style="object-fit: cover; height: 250px; width: 100%;">
                                    @endif
                                @elseif($gallery->type === 'video')
                                    <video controls style="object-fit: cover; height: 250px; width: 100%;">
                                        <source src="{{ asset('storage/' . $gallery->image) }}" type="video/mp4">
                                        Votre navigateur ne supporte pas la lecture de vidéos.
                                    </video>
                                @elseif($gallery->type === 'youtube')
                                    <iframe width="100%" height="250" src="https://www.youtube.com/embed/{{ $gallery->image }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="object-fit: cover;"></iframe>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Galleries Section End -->

    <!-- Testimonial Section Start -->
    <{{--div class="testimonial-section section section-padding pt-0 mt-4">
        <div class="container">

            <div class="row">
                <div class="section-title text-center col mb-30">
                    <h1>AVIS CLIENTS</h1>
                    <p>Les clients parlent de nous</p>
                </div>
            </div>

            <div class="testimonial-slider slick-space d-flex">
                @foreach ($testimonials as $testimonial)
                <div class="slick-slide">
                    <div class="testimonial-item">
                        <p>  {{$testimonial->short}}</p>
                        <div class="testimonial-author">
                            @if($testimonial->image && file_exists(public_path('storage/' .$testimonial->image)))
                                <img src="{{asset('storage/'.$testimonial->image)}}" alt="{{$testimonial->image}}" width="99" height="96">
                            @else
                                <img src="{{asset('clients/assets/images/testimonial/testimonial-1.png')}}" alt="Image">
                            @endif
                            <div class="content">
                                <h4>{{$testimonial->short}}</h4>
                                <p>CEO, Momens Group</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>--}}
    <div class="testimonial-section section section-padding pt-0 mt-4">
        <div class="container">
            <div class="row">
                <div class="section-title text-center col mb-30">
                    <h1>AVIS CLIENTS</h1>
                    <p>Les clients parlent de nous</p>
                </div>
            </div>

            <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach ($testimonials as $key => $testimonial)
                        <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                            <div class="testimonial-item text-center">
                                <div class="testimonial-content p-4 bg-light rounded shadow-sm">
                                    <div class="testimonial-author mb-3">
                                        <div class="image-wrapper mx-auto mb-3">
                                            @if($testimonial->image && file_exists(public_path('storage/' . $testimonial->image)))
                                                <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}" class="rounded-circle">
                                            @else
                                                <img src="{{ asset('clients/assets/images/testimonial/testimonial-1.png') }}" alt="Image par défaut" class="rounded-circle">
                                            @endif
                                        </div>
                                        <h5 class="mb-0 fw-bold">{{ $testimonial->name }}</h5>
                                        <p class="mb-3 text-muted">CEO, Momens Group</p>
                                    </div>
                                    <p class="mb-0 font-italic">"{{ $testimonial->short }}"</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                    <span class="visually-hidden">Précédent</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                    <span class="visually-hidden">Suivant</span>
                </button>
            </div>
        </div>
    </div>
    <!-- Testimonial Section End -->
    <!-- Blog Section Start -->
    <div class="blog-section section section-padding pt-0">
        <div class="container">
            <div class="row">
                <div class="section-title text-center col mb-30">
                    <h1> BLOG</h1>
                    <p>Retrouvez toutes les derniers articles  <a href="{{route('blog')}}" class="link-primary">ici</a> </p>
                </div>
            </div>

            <div class="row mbn-40">
                @foreach ($blogs->take(2) as $index => $blog)
                <div class="col-lg-6 col-12 mb-40">
                    <div class="blog-item">
                        <div class="image-wrap">
                            <h4 class="date" style="font-size: 15px;">{{ $blog->month }} <span>{{ $blog->day }}</span></h4>
                            <a class="" href="{{ route('blogs.show', ['slug' => $blog->slug]) }}" wire:navigate>
                                @if($blog->image && file_exists(public_path('storage/' .$blog->image)))
                                    <img src="{{ asset('storage/' .$blog->image) }}" alt="" width="209" height="177">
                                @else
                                    <img src="{{asset('clients/assets/images/blog/blog-1.jpg')}}" alt="Image">
                                @endif
                            </a>
                        </div>
                        <div class="content">
                            <h4 class="title"><a href="{{ route('blogs.show', ['slug' => $blog->slug]) }}" wire:navigate>{{$blog->title}}</a></h4>
                            <div class="desc">
                                <p>{{$blog->short}}</p>
                            </div>
                            <ul class="meta">
                                <li><a href="{{ route('blogs.show', ['slug' => $blog->slug]) }}" wire:navigate>
                                        @if($blog->image && file_exists(public_path('storage/' .$blog->image)))
                                            <img src="{{ asset('storage/' .$blog->image) }}" alt="{{$blog->title}}" width="40" height="40">
                                        @else
                                            <img src="{{asset('clients/assets/images/blog/blog-author-1.jpg')}}" alt="Blog Author">
                                        @endif
                                            {{$blog->author}}</a></li>
                                {{--<li><a href="#">25 Likes</a></li>--}}
                                <livewire:clients.blog-like :blog="$blog" :key="$blog->id" />
                            </ul>
                        </div>
                    </div>
                </div>
                @endforeach
                    <!-- Ajouter un bouton 'Voir plus' ici -->
                    <div class="col-12 text-center ">
                        <a href="{{route('blog')}}" class="link-primary">Voir plus d'articles +</a>
                    </div>
            </div>
        </div>
    </div>
    <!-- Blog Section End -->

    <!-- FAQ Section Start -->
    {{--<div class="faq-section section py-5" style="margin-top: 25px; margin-bottom: 25px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="text-center mb-4">Frequently Asked Questions</h2>

                    <div class="accordion" id="faqAccordion">
                        @foreach ($faqs as $faq)
                            @if ($faq->is_active)
                                <div class="accordion-item mb-3">
                                    <h2 class="accordion-header" id="heading{{ $faq->id }}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse{{ $faq->id }}"
                                                aria-expanded="false" aria-controls="collapse{{ $faq->id }}">
                                            {{ $faq->question }}
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $faq->id }}" class="accordion-collapse collapse"
                                         aria-labelledby="heading{{ $faq->id }}"
                                         data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            {{ html_entity_decode(strip_tags($faq->answer)) }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                            <div class="col-12 text-center ">
                                <a href="{{route('client.faqs')}}" class="link-primary">Voir plus de réponses a vos questions +</a>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>--}}<!-- FAQ Section End -->
    {{--<div class="blog-section section section-padding">
        <div class="container">
            <div class="row mbn-40">

                <div class="col-xl-6 col-lg-5 col-12 mb-40">

                    <div class="row">
                        <div class="section-title text-start col mb-30">
                            <h1>CLIENTS REVIEW</h1>
                            <p>Clients says abot us</p>
                        </div>
                    </div>

                    <div class="row mbn-40">
                        @foreach ($testimonials->take(2) as $index => $testimonial)
                        <div class="col-12 mb-40">
                            <div class="testimonial-item">
                                <p> {{$testimonial->short}}</p>
                                <div class="testimonial-author">
                                    @if($testimonial->image && file_exists(public_path('storage/' .$testimonial->image)))
                                        <img src="{{asset('storage/'.$testimonial->image)}}" alt="{{$testimonial->image}}" width="99" height="96">
                                    @else
                                    <img src="{{asset('clients/assets/images/testimonial/testimonial-1.png')}}" alt="Image">
                                    @endif
                                    <div class="content">
                                        <h4>{{$testimonial->short}}</h4>
                                        <p>CEO, Momens Group</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                </div>

                <div class="col-xl-6 col-lg-7 col-12 mb-40">

                    <div class="row">
                        <div class="section-title text-start col mb-30">
                            <h1>FROM THE BLOG</h1>
                            <p>Find all latest update here</p>
                        </div>
                    </div>

                    <div class="row mbn-40">
                        @foreach ($blogs->take(2) as $index => $blog)
                        <div class="col-12 mb-40">
                            <div class="blog-item">
                                <div class="image-wrap">
                                    <h4 class="date">May <span>25</span></h4>
                                    <a class="" href="single-blog.html">
                                        @if($blog->image && file_exists(public_path('storage/' .$blog->image)))
                                            <img src="{{ asset('storage/' .$blog->image) }}" alt="" width="209" height="177">
                                        @else
                                            <img src="{{asset('clients/assets/images/blog/blog-1.jpg')}}" alt="Image">
                                        @endif
                                    </a>
                                </div>
                                <div class="content">
                                    <h4 class="title"><a href="single-blog.html">{{$blog->title}}</a></h4>
                                    <div class="desc">
                                        <p>{{$blog->short}}</p>
                                    </div>
                                    <ul class="meta">
                                        <li><a href="#">
                                                @if($blog->image && file_exists(public_path('storage/' .$blog->image)))
                                                    <img src="{{ asset('storage/' .$blog->image) }}" alt="{{$blog->title}}" width="40" height="40">
                                                @else
                                                    <img src="{{asset('clients/assets/images/blog/blog-author-1.jpg')}}" alt="Blog Author">
                                                @endif
                                                Muhin</a></li>
                                        <li><a href="#">25 Likes</a></li>
                                        <li><a href="#">05 Views</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>

                </div>

            </div>
        </div>
    </div>--}}
    <!-- Blog Section End -->
    <script>
        /*document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.add-to-cart-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const categoryId = this.getAttribute('data-category-id');
                    const quantity = this.getAttribute('data-quantity');
                    const don = this.getAttribute('data-don') || null;
                    Livewire.dispatch('add-to-cart', {
                        categoryId: parseInt(categoryId),
                        quantity: parseInt(quantity),
                        don: don ? true : null
                    });
                });
            });
        });*/

        function attachCartEventListeners() {
            document.querySelectorAll('.add-to-cart-btn').forEach(button => {
                button.removeEventListener('click', handleCartClick); // Supprimer les anciens écouteurs pour éviter la duplication
                button.addEventListener('click', handleCartClick); // Attacher un nouvel écouteur
            });
        }

        function handleCartClick(event) {
            const categoryId = this.getAttribute('data-category-id');
            const quantity = this.getAttribute('data-quantity');
            const don = this.getAttribute('data-don') || null;

            Livewire.dispatch('add-to-cart', {
                categoryId: parseInt(categoryId),
                quantity: parseInt(quantity),
                don: don ? true : null
            });
        }

        // Attacher les événements au chargement initial de la page
        document.addEventListener('DOMContentLoaded', function () {
            attachCartEventListeners();
        });

        // Réattacher les événements après chaque navigation avec Livewire
        document.addEventListener('livewire:navigated', function () {
            attachCartEventListeners();
        }, { once: true }); // L'option "once" empêche la duplication des écouteurs

    </script>
    {{--<script>
        function isDarkImage(imageElement) {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');

            canvas.width = 1;
            canvas.height = 1;

            // Dessiner une version réduite de l'image
            ctx.drawImage(imageElement, 0, 0, 1, 1);

            // Obtenir la couleur du pixel central
            const pixel = ctx.getImageData(0, 0, 1, 1).data;

            // Calcul de la luminosité du pixel (simplifié)
            const luminosity = 0.2126 * pixel[0] + 0.7152 * pixel[1] + 0.0722 * pixel[2];

            return luminosity < 128;
        }

        const imageElement = document.getElementById('myImage');
        imageElement.onload = () => {
            if (isDarkImage(imageElement)) {
                document.querySelector('.banner').classList.add('dark-image');
            }
        };
    </script>--}}
    <script>
        function isDarkImage(imageElement) {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');

            canvas.width = 1;
            canvas.height = 1;

            // Dessiner une version réduite de l'image
            ctx.drawImage(imageElement, 0, 0, 1, 1);

            // Obtenir la couleur du pixel central
            const pixel = ctx.getImageData(0, 0, 1, 1).data;

            // Calcul de la luminosité du pixel (simplifié)
            const luminosity = 0.2126 * pixel[0] + 0.7152 * pixel[1] + 0.0722 * pixel[2];

            return luminosity < 128;
        }

        function applyDarkImageClass(imageId, bannerId) {
            const imageElement = document.getElementById(imageId);
            const bannerElement = document.getElementById(bannerId);
            if (imageElement && bannerElement) {
                imageElement.onload = () => {
                    if (isDarkImage(imageElement)) {
                        bannerElement.classList.add('dark-image');
                    }
                };
            }
        }

        // Appliquer la détection de luminosité pour chaque image
        applyDarkImageClass('myImage1', 'banner1');
        applyDarkImageClass('myImage2', 'banner2');
        applyDarkImageClass('myImage4', 'banner4');
        applyDarkImageClass('myImage3', 'banner3');
        applyDarkImageClass('myImage5', 'banner5');
    </script>
    {{--<script>
        document.addEventListener('DOMContentLoaded', function () {
            const slides = document.querySelectorAll('.slide-item');

            slides.forEach(slide => {
                slide.addEventListener('click', function () {
                    const categoryId = this.getAttribute('data-category-id');

                    // Déclenche l'événement Livewire avec le categoryId
                    Livewire.dispatch('categoryChanged', { categoryId: categoryId });
                });
            });
        });
    </script>--}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.best-deal-slider').on('afterChange', function(event, slick, currentSlide){
                // Récupérer l'ID de la catégorie à partir du slide actif
                const activeSlide = slick.$slides[currentSlide];
                const categoryId = $(activeSlide).data('category-id');

                // Vérifier dans la console que l'ID de la catégorie est récupéré correctement
                console.log('Slide changé. ID de la catégorie:', categoryId);

                // Déclencher l'événement Livewire pour mettre à jour les produits
                Livewire.dispatch('categoryChanged', { categoryId: categoryId });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var testimonialCarousel = new bootstrap.Carousel(document.getElementById('testimonialCarousel'), {
                interval: 5000,
                wrap: true
            });
        });
    </script>

@endsection

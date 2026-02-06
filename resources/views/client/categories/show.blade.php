@extends('composants.layouts.app')
@section('content')
    <style>
        .no-border {
            border: none;
        }
    </style>
    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url({{asset('clients/assets/images/hero/hero-1.jpg')}})">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">

                    <h1>Produit unique</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="{{route('index')}}" wire:navigate>Accueil</a></li>
                        <li><a href="#">Produit unique</a></li>
                    </ul>

                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->

    <!-- Page Section Start -->
    <div class="page-section section section-padding">
        <div class="container">
            <div class="row row-30 mbn-50">

                <div class="col-12">
                    <div class="row row-20 mb-10">

                        <div class="col-lg-6 col-12 mb-40">

                            <div class="pro-large-img mb-10 fix easyzoom easyzoom--overlay easyzoom--with-thumbnails">
                                <a href="{{ asset('storage/' . $category->photos->first()->photo)}}">
                                    <img src="{{ asset('storage/' . $category->photos->first()->photo)}}" width="420" height="420" alt=""/>
                                </a>
                            </div>
                            <!-- Single Product Thumbnail Slider -->
                            <ul id="pro-thumb-img" class="pro-thumb-img">
                                @foreach ($category->photos as $photo)
                                <li><a href="{{ asset('storage/' . $photo->photo) }}" data-standard="{{ asset('storage/' . $photo->photo) }}">
                                        <img src="{{ asset('storage/' . $photo->photo) }}" alt="{{ $category->name }}" width="270" height="320">
                                        {{--<img src="{{asset('clients/assets/images/product/product-1.jpg')}}" alt="" />--}}
                                    </a></li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="col-lg-6 col-12 mb-40">
                            <div class="single-product-content">

                                <div class="head">
                                    <div class="head-left">

                                        <h3 class="title">{{$category->name}}</h3>

                                        <div class="ratting">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                            <i class="fa fa-star-o"></i>
                                        </div>

                                    </div>

                                    <div class="head-right">
                                        <span class="price">€{{$category->price}}</span>
                                    </div>
                                </div>

                                <div class="description">
                                    <p> {{$category->short}}</p>
                                </div>

                                <span class="availability">Disponibilité: <span>En stock</span></span>

                                <div class="quantity-colors">

                                    {{--<div class="quantity">
                                        <h5>Quantité:</h5>
                                        <div class="pro-qty"><input type="text" value="1"></div>
                                    </div>--}}

                                    {{--<div class="colors">
                                        <h5>Color:</h5>
                                        <div class="color-options">
                                            <button style="background-color: #ff502e"></button>
                                            <button style="background-color: #fff600"></button>
                                            <button style="background-color: #1b2436"></button>
                                        </div>
                                    </div>--}}

                                </div>

                                <div class="actions">

                                    <button class="add-to-cart-btn" data-category-id="{{ $category->id }}" data-quantity="1"><i class="ti-shopping-cart"></i><span>AJOUTER AU PANIER</span></button>
                                    <button class="box" data-tooltip="Compare"><i class="ti-control-shuffle"></i></button>
                                    <button class="box" data-tooltip="Wishlist"><i class="ti-heart"></i></button>

                                </div>

                                {{--<div class="tags">

                                    <h5>Tags:</h5>
                                    <a href="#">Electronic</a>
                                    <a href="#">Smartphone</a>
                                    <a href="#">Phone</a>
                                    <a href="#">Charger</a>
                                    <a href="#">Powerbank</a>

                                </div>--}}

                                <div class="share">

                                    <h5>Partager: </h5>
                                    <a href="#"><i class="fa fa-facebook"></i></a>
                                    <a href="#"><i class="fa fa-twitter"></i></a>
                                    <a href="#"><i class="fa fa-instagram"></i></a>
                                    <a href="#"><i class="fa fa-google-plus"></i></a>

                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="row mb-50">
                        <!-- Nav tabs -->
                        <div class="col-12">
                            <ul class="pro-info-tab-list section nav">
                                <li><a class="active" href="#more-info" data-bs-toggle="tab">Plus d'informations</a></li>
                                {{--<li><a href="#data-sheet" data-bs-toggle="tab">Data sheet</a></li>--}}
                                <li><a href="#reviews" data-bs-toggle="tab">Avis</a></li>
                            </ul>
                        </div>
                        <!-- Tab panes -->
                        <div class="tab-content col-12">
                            <div class="pro-info-tab tab-pane active" id="more-info">
                                <p>{{$category->description}}</p>
                            </div>
                            {{--<div class="pro-info-tab tab-pane" id="data-sheet">
                                <table class="table-data-sheet">
                                    <tbody>
                                    <tr class="odd">
                                        <td>Compositions</td>
                                        <td>Cotton</td>
                                    </tr>
                                    <tr class="even">
                                        <td>Styles</td>
                                        <td>Casual</td>
                                    </tr>
                                    <tr class="odd">
                                        <td>Properties</td>
                                        <td>Short Sleeve</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>--}}
                            <div class="pro-info-tab tab-pane" id="reviews">
                                <a href="#">Soyez le premier à rédiger votre avis !</a>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div><!-- Page Section End -->
    <div class="brand-section section section-padding pt-0">
        <div class="container-fluid">
            <div class="row">
                <div class="section-title text-center col mb-30">
                    <h1>Les produits</h1>
                    <p>Tous les produits liés à ce kit</p>
                </div>
            </div>
            <div class="row">
                @foreach ($category->products as $product)
                    <div class="col-md-3 mb-4">
                        <div class="card no-border" {{--style="width: 18rem;"--}}> <!-- Ajout d'une classe no-border -->
                            @if($product->image && file_exists(public_path('storage/' . $product->image)))
                                <img src="{{ asset('storage/' . $product->image) }}"  class="card-img-top" alt="{{ $product->name }}"  style="height: 200px; object-fit: cover; width: 100%;">
                            @else
                                <img src="{{ asset('clients/assets/images/brands/brand-1.png') }}" class="card-img-top" alt="Image par défaut">
                            @endif
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">{{ Str::limit(strip_tags($product->description), 20) }}</p> <!-- Limite à 20 caractères et échappement des balises HTML -->

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>


    <!-- Related Product Section Start -->
    <div class="section section-padding pt-0">
        <div class="container">

            <div class="section-title text-start mb-30">
                <h1>Voir les autres kits</h1>
            </div>

            <div class="related-product-slider related-product-slider-1 slick-space p-0">
                @foreach ($categories as $category)
                <div class="slick-slide">

                    <div class="product-item" data-category-id="{{ $category->id }}">
                        <div class="product-inner">

                            <div class="image">
                                <img src="{{ $category->photos->isNotEmpty() ? asset('storage/' . $category->photos->first()->photo) :
                                    asset('clients/assets/images/product/product-1.jpg') }}" alt="Image" width="270" height="320">

                                <div class="image-overlay">
                                    <div class="action-buttons">
                                        <button class="add-to-cart-btn" data-category-id="{{ $category->id }}" data-quantity="1">ajouter au panier</button>
                                        <button class="add-to-cart-btn" data-category-id="{{ $category->id }}" data-quantity="1" data-don="true">Offrir un kit</button>
                                    </div>
                                </div>

                            </div>

                            <div class="content">

                                <div class="content-left">

                                    <h4 class="title"><a href="{{ route('categories.show', ['slug' => $category->slug]) }}" wire:navigate>{{ $category->name }}</a></h4>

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
    </div><!-- Related Product Section End -->

    <script>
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
@endsection

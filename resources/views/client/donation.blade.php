@extends('composants.layouts.app')
@section('content')

    <style>
        .on-sale-product {
            border: 1px solid #ddd; /* Bordure autour du produit */
            border-radius: 8px; /* Coins arrondis */
            padding: 20px; /* Espacement interne */
            background-color: #f9f9f9; /* Couleur de fond */
        }

        .amount {
            font-weight: bold; /* Mettre le montant en gras */
        }

        .message {
            color: #666; /* Couleur grise pour le message */
        }

    </style>

    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url({{asset('clients/assets/images/hero/hero-1.jpg')}})">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">
                    <h1>Faite un don</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="{{route('index')}}" wire:navigate>Accueil</a></li>
                        <li><a href="{{route('donation.page')}}" wire:navigate>Donation</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->

    <!-- Page Section Start -->
    <div class="page-section section section-padding">
        <div class="container">
            <div class="row mbn-40 justify-content-center">

                <!-- Titre Pourquoi faire un don -->
                <div class="col-12 text-center mb-40">
                    <h2 class="section-title">Pourquoi faire un don ?</h2>
                    <p class="section-subtitle">Votre générosité nous aide à réaliser des projets importants et à soutenir ceux qui en ont le plus besoin.</p>
                </div>

                <!-- Vidéo de présentation -->
                <div class="col-lg-8 col-12 mb-40">
                    <div class="video-container text-center">
                        <iframe width="100%" height="400" src="https://www.youtube.com/embed/BL8r1jwxVK0"
                                frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                    </div>
                </div>
                <!-- Compteur de collecte des fonds -->
                <div class="col-12 text-center mb-40">
                    <livewire:clients.donation-total />
                    {{--<h3>Montant collecté jusqu'a présent : <span id="fund-amount">0</span>€</h3>--}}
                </div>

                <!-- Formulaire de don -->
                <div class="col-lg-6 col-12 mb-40">
                    <div class="donation-form-wrap text-center">
                        @guest
                            <div class="alert alert-warning text-center">
                                <i class="bi bi-info-circle-fill"></i>
                                Veuillez <a href="{{ route('login') }}" class="text-primary">vous connecter</a> avant de faire un don.
                            </div>
                        @endguest
                        <!-- Ajouter une icône ou une image de remerciement -->
                        <div class="thank-you-icon mb-4">
                            <i class="bi bi-heart-fill text-danger" style="font-size: 4rem;"></i>
                            <p class="mt-2">Merci pour votre générosité !</p>
                        </div>
                        <h3>Faire un Don</h3>
                        <!-- Formulaire de don -->
                        <form action="{{ route('donation.store') }}" method="POST" class="mb-30">
                            @csrf
                            <div class="row">
                                <!-- Montant du don -->
                                <div class="col-12 mb-15">
                                    <input type="number" id="amount" name="amount" placeholder="Montant du don (en €)"
                                           min="1" step="0.01" autofocus
                                           class="form-control @error('amount') is-invalid @enderror">
                                    @error('amount')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <!-- Message du donateur -->
                                <div class="col-12 mb-15">
                                    <textarea id="message" name="message" placeholder="Laissez un message (facultatif)" class="form-control @error('message') is-invalid @enderror"></textarea>
                                    @error('message')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <!-- Soumettre -->
                                <div class="col-12 mb-15">
                                    <button type="submit" class="btn btn-primary w-100">Faire un don</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>

                <!-- Carrousel des dons récents -->
                {{--<div class="col-12 mb-40">
                    <div class="small-product-slider row row-7 mbn-40" id="donation-list">
                        @foreach($recentDonations as $donation)
                            <div class="col mb-40">
                                <div class="on-sale-product text-center">
                                    <div class="content">
                                        <h4 class="title">
                                            {{ $donation->anonymous || is_null($donation->user_id) ? 'Donateur anonyme' : $donation->user->name }}
                                        </h4>
                                        <p class="amount">{{ $donation->amount }} €</p>
                                        <p class="message">{{ $donation->message ?? 'Aucun message laissé' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>--}}

            </div>
        </div>
    </div>

    <!-- Script pour le compteur de collecte de fonds -->
   {{-- <script>
        // Simulation dynamique de la collecte de fonds
        let currentAmount = 0;
        const targetAmount = 5000; // Par exemple, objectif de 5000€
        const increment = 50;

        function updateFundAmount() {
            if (currentAmount < targetAmount) {
                currentAmount += increment;
                document.getElementById('fund-amount').textContent = currentAmount.toLocaleString();
                setTimeout(updateFundAmount, 100); // Mise à jour toutes les 100ms
            }
        }

        // Démarre le compteur quand la page est chargée
        window.onload = updateFundAmount;
    </script>--}}


@endsection


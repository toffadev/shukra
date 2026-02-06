@extends('composants.layouts.app')
@section('content')

    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url({{asset('clients/assets/images/blog/single-blog-page-title.jpg')}})">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col text-center">

                    <h1>À propos de Shukrani</h1>
                    <p class="lead py-4">Une initiative humanitaire dédiée à accompagner les parents, tout en apportant une aide précieuse à ceux qui en ont besoin.</p>
                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->

    <div class="blog-section section section-padding">
        <div class="container my-5">
        <!-- Notre Mission Section -->
            <div class="row my-5 align-items-center">
                <div class="col-md-6" id="text-column">
                    <h2 class="mb-3">Notre Mission</h2>
                    <p>Chez Shukrani, nous croyons que chaque parent mérite de vivre l’arrivée de son enfant dans les meilleures conditions possibles, peu importe où il se trouve...</p>
                    <p>Nous proposons trois gammes de kits adaptés aux besoins spécifiques des parents africains vivant en Europe et ailleurs dans le monde, alliant qualité, praticité et bien-être.</p>
                </div>
                <div class="col-md-6 d-flex align-items-center" {{--id="image-column"--}}>
                    <img src="{{asset('clients/assets/images/about/about1.jpg')}}" class="img-fluid rounded shadow w-100"
                         {{--id="mission-image"--}} alt="Notre Mission" style="max-height: 300px; object-fit: cover;">
                </div>
            </div>

            <!-- Nos Valeurs Section -->
        <div class="row my-5 align-items-center">
            <div class="col-md-6 order-md-2">
                <h2 class="mb-3">Nos Valeurs</h2>
                <p><strong>Solidarité :</strong> Nous croyons au pouvoir de la solidarité et encourageons chacun à contribuer, que ce soit en achetant nos kits ou en participant à notre programme de dons.</p>
                <p><strong>Accessibilité :</strong> Nos kits sont conçus pour être accessibles à tous, avec des options de personnalisation qui répondent aux besoins individuels des familles.</p>
                <p><strong>Respect :</strong> Nous respectons les différences culturelles et les besoins variés des parents à travers le monde, en offrant des produits qui reflètent cette diversité.</p>
            </div>
            <div class="col-md-6 d-flex justify-content-center ">
                <img src="{{asset('clients/assets/images/about/about6.jpg')}}" class="img-fluid w-100 h-auto rounded shadow" alt="Nos Valeurs" style="max-height: 300px; object-fit: cover;">
            </div>
        </div>

        <!-- Notre Histoire Section -->
            <div class="row my-5 align-items-center">
                <div class="col-md-6">
                    <h2 class="mb-3">Notre Histoire</h2>
                    <p>Shukrani a été fondée sur une simple idée : offrir aux parents expatriés d’origine africaine une solution pratique pour préparer l’arrivée de leur enfant, tout en contribuant à une cause plus grande. Inspiré par des expériences personnelles et des défis rencontrés par de nombreuses familles en Europe, notre projet est devenu une plateforme où solidarité et accompagnement se rencontrent.</p>
                    <p>Depuis sa création, Shukrani a touché la vie de centaines de familles à travers ses kits d’accouchement et ses actions humanitaires, prouvant que même de petits gestes peuvent avoir un impact significatif.</p>
                </div>
                <div class="col-md-6 d-flex justify-content-center">
                    <img src="{{asset('clients/assets/images/about/about3.jpg')}}" class="img-fluid w-100 h-auto rounded shadow" alt="Notre Histoire" style="max-height: 300px; object-fit: cover;">
                </div>
            </div>





            <!-- Pourquoi Choisir Shukrani Section -->
        <div class="row my-5">
            <div class="col-lg-12 text-center">
                <h2 class="mb-4">Pourquoi Choisir Shukrani ?</h2>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <img src="{{asset('clients/assets/images/about/about2.jpg')}}" class="card-img-top" alt="Qualité des Produits">
                    <div class="card-body">
                        <h5 class="card-title">Produits de Qualité</h5>
                        <p class="card-text">Nos kits sont rigoureusement sélectionnés pour garantir sécurité, confort, et efficacité pour les futures mamans et leurs bébés.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <img src="{{asset('clients/assets/images/about/about4.jpg')}}" class="card-img-top" alt="Engagement Solidaire">
                    <div class="card-body">
                        <h5 class="card-title">Engagement Solidaire</h5>
                        <p class="card-text">Chaque achat contribue à nos initiatives humanitaires pour aider les familles dans le besoin à travers des dons et des kits gratuits.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <img src="{{asset('clients/assets/images/about/about5.jpg')}}" class="card-img-top" alt="Satisfaction Client">
                    <div class="card-body">
                        <h5 class="card-title">Satisfaction Client</h5>
                        <p class="card-text">Avec un service client dédié et des retours positifs, nous nous engageons à offrir une expérience de qualité à chaque étape.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
        {{--<script>
            // Récupère la hauteur de la colonne texte
            var textColumnHeight = document.getElementById('text-column').offsetHeight;
            // Applique cette hauteur à l'image
            document.getElementById('mission-image').style.height = textColumnHeight + 'px';
        </script>--}}
    </div><!-- Blog Section End -->

@endsection

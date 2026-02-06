{{--<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Politique de Confidentialité et Règlement</title>
    <!-- Lien Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f5f5f5;
        }

        .content {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
        }

        h1, h2 {
            color: #333;
        }

        h1 {
            font-size: 28px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }

        h2 {
            font-size: 24px;
            margin-top: 20px;
            color: #94c7eb;
        }

        h3 {
            font-size: 20px;
            margin-top: 15px;
            color: #333;
        }

        p, ul {
            color: #666;
            line-height: 1.6;
            font-size: 16px;
        }

        ul {
            margin-left: 20px;
        }

        a {
            color: #007BFF;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .text-muted {
            font-size: 14px;
            color: #999;
        }

        .text-primary {
            color: #007BFF !important;
        }

        .fw-semibold {
            font-weight: 600;
        }

        .fs-15 {
            font-size: 15px;
        }

        .mt-4 {
            margin-top: 1.5rem;
        }

        .text-center {
            text-align: center;
        }

        .mb-0 {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="auth-card mx-lg-3">
                <div class="card border-0 mb-0">
                    <div class="card-header border-0" style="background-color: #94c7eb">
                        <h1 class="text-white text-center">Politique de Confidentialité et Règlement</h1>
                        <p class="text-center mt-3">
                            <a href="/" class="text-white">Retour à l'accueil</a>
                        </p>
                    </div>
                    <div class="card-body">
                        <h2>1. Politique de Confidentialité</h2>

                        <h3>Collecte de données</h3>
                        <p>
                            Nous collectons des informations lorsque vous vous inscrivez sur notre site, passez une commande ou
                            souscrivez à notre newsletter. Les informations recueillies incluent votre nom, votre adresse e-mail,
                            votre numéro de téléphone et/ou votre adresse de facturation.
                        </p>

                        <h3>Utilisation des données</h3>
                        <p>
                            Les informations que nous recueillons auprès de vous peuvent être utilisées pour :
                        </p>
                        <ul>
                            <li>Personnaliser votre expérience et répondre à vos besoins individuels.</li>
                            <li>Améliorer notre site web.</li>
                            <li>Améliorer le service client.</li>
                            <li>Traiter des transactions.</li>
                            <li>Administrer un concours, une promotion, ou une enquête.</li>
                        </ul>

                        <h3>Confidentialité du commerce en ligne</h3>
                        <p>
                            Nous sommes les seuls propriétaires des informations recueillies sur ce site. Vos informations
                            personnelles ne seront ni vendues, ni échangées, ni transférées à une autre société pour n'importe quelle raison, sans votre consentement.
                        </p>

                        <h3>Protection des informations</h3>
                        <p>
                            Nous mettons en œuvre une variété de mesures de sécurité pour préserver la sécurité de vos informations
                            personnelles. Nous utilisons un cryptage avancé pour protéger les informations sensibles transmises en ligne.
                        </p>

                        <h2>2. Règlement</h2>

                        <h3>Conditions générales</h3>
                        <p>
                            En vous inscrivant à nos formations ou en achetant nos services, vous acceptez de respecter les
                            termes et conditions suivants.
                        </p>

                        <h3>Accès aux kits d'accouchement</h3>
                        <p>
                            Après l'achat d'un kit, vous avez un accès personnel et non transférable. Le partage de compte ou
                            la distribution de contenu est strictement interdit et entraînera la résiliation immédiate de votre accès.
                        </p>

                        <h3>Code de conduite</h3>
                        <p>
                            En utilisant nos services, vous vous engagez à adopter un comportement professionnel et respectueux
                            envers les autres utilisateurs et le personnel du site.
                        </p>

                        <h3>Modifications</h3>
                        <p>
                            Nous nous réservons le droit de modifier ou de remplacer ces termes à tout moment. Si une révision est
                            importante, nous fournirons un préavis d'au moins 30 jours avant l'entrée en vigueur des nouveaux termes.
                        </p>

                        <p class="text-muted fs-15">
                            Si vous êtes en train d'effectuer un achat, veuillez poursuivre en cliquant
                            <a href="{{ route('checkout')}}" class="fw-semibold text-primary text-decoration-underline">ici</a>.
                        </p>

                        <div class="mt-4 text-center">
                            <p class="mb-0">Vous n'avez pas de compte ?
                                <a href="{{ route('register')}}" class="fw-semibold text-primary text-decoration-underline">S'inscrire</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- end col -->
    </div><!-- end row -->
</div><!-- end container -->

<!-- Lien Bootstrap JS et dépendances -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>--}}
@extends('composants.layouts.app')
@section('content')

    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url({{asset('clients/assets/images/blog/single-blog-page-title.jpg')}})">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col text-center">
                    <h1>À propos des conditions de Shukrani</h1>
                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->
    <div class="faq-section section py-5" style="margin-top: 50px; margin-bottom: 50px;">

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    {!! $condition->contenu !!}
                </div>
            </div>
        </div>

    </div>
@endsection

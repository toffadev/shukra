<!-- Footer Top Section Start -->
<div class="footer-top-section section bg-theme-two-light section-padding">
    <div class="container">
        <div class="row mbn-40">

            <!-- Contact Section -->
            <div class="footer-widget col-lg-3 col-md-6 col-12 mb-40">
                <h4 class="title">NOUS CONTACTER</h4>
                <p>Votre adresse ici<br/> Lorem Ipsum texte</p>
                <p><a href="tel:+330774520494">07 745 20 494</a></p>
                <p><a href="mailto:shukrani@raynis.co">shukrani@raynis.co</a></p>
            </div>

            <!-- Shop Section -->
            <div class="footer-widget col-lg-3 col-md-6 col-12 mb-40">
                <h4 class="title">BOUTIQUE</h4>
                <ul>
                    <li><a href="{{route('shop')}}" wire:navigate>Boutique</a></li>
                    <li><a href="{{route('donation.page')}}" wire:navigate>Don financier</a></li>
                    <li><a href="{{route('cart.show')}}" wire:navigate>Panier</a></li>
                    <li><a href="{{route('checkout')}}" wire:navigate>Paiement</a></li>
                </ul>
            </div>

            <!-- Information Section -->
            <div class="footer-widget col-lg-3 col-md-6 col-12 mb-40">
                <h4 class="title">INFORMATIONS</h4>
                <ul>
                    <li><a href="{{route('about')}}" wire:navigate>À propos</a></li>
                    <li><a href="{{route('condition')}}" wire:navigate>Conditions générales</a></li>
                    <li><a href="{{route('login')}}" wire:navigate>Connecter & S'inscrire</a></li>
                    <li><a href="{{route('account')}}" wire:navigate>Mon compte</a></li>
                    <li><a href="{{route('client.faqs')}}" wire:navigate>Faqs</a></li>
                </ul>
            </div>

            <!-- Newsletter Section -->
            <div class="footer-widget col-lg-3 col-md-6 col-12 mb-40">
                <h4 class="title">NEWSLETTER</h4>
                <p>Inscrivez-vous à notre newsletter et recevez toutes les mises à jour sur nos produits.</p>

                <form id="mc-form" class="mc-form footer-subscribe-form">
                    <input id="mc-email" autocomplete="off" placeholder="Entrez votre email ici" name="EMAIL" type="email">
                    <button id="mc-submit"><i class="fa fa-paper-plane-o"></i></button>
                </form>

                <div class="mailchimp-alerts">
                    <div class="mailchimp-submitting"></div>
                    <div class="mailchimp-success"></div>
                    <div class="mailchimp-error"></div>
                </div>

                <h5>SUIVEZ-NOUS</h5>
                <p class="footer-social">
                    <a href="#">Facebook</a> - <a href="#">Twitter</a> - <a href="#">Google+</a>
                </p>
            </div>

        </div>
    </div>
</div>


<!-- Footer Top Section End -->

<!-- Footer Bottom Section Start -->
<div class="footer-bottom-section section bg-theme-two pt-15 pb-15">
    <div class="container">
        <div class="row">
            <div class="col text-center">
                <p class="footer-copyright">© 2024 Shukrani. Fait avec <i class="fa fa-heart heart-icon"></i> par <a target="_blank" href="https://raynis.co">RAYNIS</a></p>
                <a href="https://wa.me/0774520494" target="_blank" class="whatsapp-icon">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" style="width: 40px;">
                    Discutez
                </a>
            </div>
        </div>
    </div>
    <style>
        .whatsapp-icon {
            position: fixed; /* Permet de fixer l'élément dans la fenêtre */
            bottom: 20px; /* Distance par rapport au bas de la page */
            right: 15px;  /* Distance par rapport à la droite de la page */
            z-index: 1000; /* Pour que l'icône soit au-dessus d'autres éléments */
            background-color: white; /* Optionnel : ajouter un fond pour une meilleure lisibilité */
            padding: 10px; /* Optionnel : espacement interne */
            border-radius: 50px; /* Optionnel : arrondir les bords */
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.2); /* Optionnel : ajouter une ombre pour donner un effet flottant */
            text-align: center;
        }
        .whatsapp-icon img {
            width: 40px; /* Diminue la taille de l'icône */
            height: 40px;
            vertical-align: middle; /* Aligne l'icône et le texte */
        }
    </style>
</div><!-- Footer Bottom Section End -->

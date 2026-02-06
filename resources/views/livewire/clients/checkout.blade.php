<div>
    <style>
        .iti__flag-container {
            border-radius: 50px !important; /* Forcer les bordures arrondies */
            overflow: hidden !important; /* Forcer la coupure des coins */
            border: 1px solid #666666 !important; /* Harmoniser avec la bordure de l'input */
            padding: 10px 20px !important; /* Adapter le padding */
            background-color: transparent !important; /* Gérer la transparence */
        }

        .iti__flag {
            border-radius: 50px !important; /* Forcer les bords arrondis du drapeau */
        }

        .checkout-form input {
            border-radius: 50px !important; /* Forcer la bordure arrondie de l'input */
        }
        .select-pays{
            width: 100%;
            background-color: transparent;
            border: 1px solid #666666;
            border-radius: 50px;
            line-height: 23px;
            padding: 10px 20px;
            font-size: 14px;
            height: 45px;
            color: #1a161e;
            margin-bottom: 15px;
        }
    </style>

    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url({{asset('clients/assets/images/hero/hero-1.jpg')}})">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">
                    <h1>Paiement</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="{{route('index')}}" wire:navigate>Accueil</a></li>
                        <li><a href="{{route('checkout')}}" wire:navigate>Paiement</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->

    <!-- Page Section Start -->
    <div class="page-section section section-padding">
        <div class="container">

            <!-- Checkout Form s-->
            <form wire:submit.prevent="placeOrder" class="checkout-form">
                <div class="row row-50 mbn-40">
                    <div class="col-lg-7">
                        @if(Auth::guest())
                            <div class="card mb-4 border shadow-0">
                                <div class="p-2 d-flex justify-content-between">
                                    <div class="">
                                        <h5>Avez-vous un compte?</h5>
                                        <p class="mb-0 text-wrap ">Veuillez vous connectez ou vous inscrire pour éffectuer votre achat</p>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <a href="{{route('login')}}" class="link-primary">Se connecter</a>
                                    </div>
                                </div>
                            </div>

                        @endif
                        <!-- Billing Address -->
                        <div id="billing-form" class="mb-20">
                            <h4 class="" style="font-weight: 600; font-size: 24px; color: #1a161e; margin-bottom: 20px;">Adresse de livraison</h4>
                            <div class="row">

                                <div class="col-md-6 col-12 mb-5">
                                    <label>Nom et prenom*</label>
                                    <input type="text" placeholder="Nom prénom" wire:model="first_name">
                                    @error('first_name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6 col-12 mb-5">
                                    <label>Numéro de téléphone *</label>
                                    <input type="tel" id="phone" placeholder="Numéro de téléphone" wire:model="phone_number"    >
                                    <input type="hidden" id="dialCode" name="indicatifTel" />
                                    @error('phone_number') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-12 mb-5">
                                    <label>Adresse de livraison</label>
                                    <input type="text" placeholder="Adresse principal" wire:model="address1">
                                    @error('address1') <span class="text-danger">{{ $message }}</span> @enderror
                                    <input type="text" placeholder="Adresse secondaire" wire:model="address2">
                                    @error('address2') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6 col-12 mb-5">
                                    <label>Pays de livraison*</label>

                                    <select id="pays" class="{{--nice-select--}} select-pays">

                                    </select>
                                    {{--<input type="text" placeholder="Saisissez votre pays" wire:model="pays">
                                    <select id="pays" class="nice-select" wire:model.live="pays" wire:change="updatedPays">
                                        <option value="" disabled selected>Choose a country</option>
                                        <option value="Benin">Benin</option>
                                        <option value="Gabon">Gabon</option>
                                        <option value="France">France</option>
                                        <option value="usa">USA</option>
                                    </select>--}}

                                </div>

                                <div class="col-md-6 col-12 mb-5">
                                    <label>Ville de livraison *</label>
                                    <input type="text" placeholder="Ville" wire:model="city">
                                    @error('city') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6 col-12 mb-5">
                                    <label>État*</label>
                                    <input type="text" placeholder="État" wire:model="state">
                                    @error('state') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-6 col-12 mb-5">
                                    <label>Code *</label>
                                    <input type="text" placeholder="Code postal" wire:model="postal_code">
                                    @error('postal_code') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <!-- Bouton pour ajouter un message -->
                                <div class="col-12 mb-5">
                                    <span id="toggleMessage" class="text-primary" style="cursor: pointer; font-weight: 500;">
                                        <i class="bi bi-chat-dots"></i> Ajouter un message
                                    </span>
                                    {{--<button type="button" class="btn btn-outline-secondary" id="toggleMessage">
                                        Ajouter un message</button>--}}

                                </div>
                                <!-- Champ de message masqué au départ -->
                                <div class="col-12 mb-5" id="messageField" style="display: none;">
                                    <label>Message (facultatif)</label>
                                    <textarea placeholder="Laissez un message" wire:model="message" class="form-control"></textarea>
                                    @error('message') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mb-5">
                            {{--<div class="check-box mb-15">
                                <input type="checkbox" id="create_account" wire:model.defer="createAccount">
                                <label for="create_account">Create an Account?</label>
                            </div>--}}

                            <div class="single-method">
                                <input type="checkbox" id="accept_terms" wire:model="acceptTerms">
                                <label for="accept_terms"> <a href="{{route('condition')}}" class="link-success"> J'ai lu et acceptée les termes et conditions</a></label>

                                @error('acceptTerms') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Cart Total -->
                    <div class="col-lg-5" >
                            <div class="checkout-cart-total mb-40">
                                <h4>Kit <span>Total</span></h4>
                                <ul>
                                    @foreach($cartItems as $item)
                                        <li>{{ $item['name'] }} x {{ $item['quantity'] }}
                                            <span>{{ $item['price'] * $item['quantity'] }} €</span>
                                        </li>
                                    @endforeach
                                </ul>

                                <p>Sous-total <span>{{ $totalAmount }} €</span></p>
                                @if ($appliedCoupon)
                                    <p>Rabais ({{ $appliedCoupon->code }}) <span>- €{{ number_format($discountAmount, 2) }} </span></p>

                                    <p>Sous-total sans réduction <span>{{ number_format($totalAmount + $discountAmount, 2) }} €</span></p>
                                @endif

                                <p>Frais d'expédition <span>0.00 €</span></p>
                                <p><em>(TVA incluse de 18 %)</em></p>
                                <p>Dont TVA (18 %) <span>{{ number_format($totalAmount * 0.18, 2) }} €</span></p>
                                <h4>Total <span>{{ $totalAmount }} €</span></h4>
                            </div>

                            <!-- Payment Method -->
                            {{--<div class="checkout-payment-method">
                                <h4 class="">Mode de paiement</h4>

                                <!-- Virement bancaire -->
                                <div class="single-method">
                                    <input type="radio" id="payment_bank" wire:model="paymentMethod" value="bank">
                                    <label for="payment_bank">Virement bancaire direct</label>
                                    @error('paymentMethod') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <!-- Cartes Bancaires -->
                                <div class="single-method" style="margin-top: 5px;">
                                    <input type="radio" id="payment_card" wire:model="paymentMethod" value="card">
                                    <label for="payment_card">Carte de crédit/débit (Visa, MasterCard, American Express)</label>
                                    @error('paymentMethod') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <!-- Portefeuilles électroniques -->
                                <div class="single-method">
                                    <input type="radio" id="payment_wallet" wire:model="paymentMethod" value="wallet">
                                    <label for="payment_wallet">E-Wallets (PayPal, Google Pay, Apple Pay)</label>
                                    @error('paymentMethod') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>--}}
                        <div class="d-flex justify-content-end mt-2">
                            <button type="submit" id="submit-button" class="place-order" style="margin-top: 4px; ">Passer la commande</button>
                        </div>
                    </div>
                </div>
            </form>
            {{--<form id="checkout-form" class="checkout-form">
                <input type="text" placeholder="Nom prénom" id="first_name">
                <input type="tel" id="phone" placeholder="Numéro de téléphone">
                <input type="text" placeholder="Ligne d'adresse 1" id="address1">
                <input type="text" placeholder="Ligne d'adresse 2" id="address2">
                <select id="pays" class="nice-select" wire:ignore>
                    <option value="" disabled selected>Choose a country</option>
                    <option value="Benin">Benin</option>
                    <option value="Gabon">Gabon</option>
                    <option value="France">France</option>
                    <option value="USA">USA</option>
                </select>
                <input type="text" placeholder="Ville" id="city">
                <input type="text" placeholder="État" id="state">
                <input type="text" placeholder="Code postal" id="postal_code">
                <input type="checkbox" id="accept_terms">
                <button type="button" class="place-order" id="submit-button" style="margin-top: 4px;">Passer la commande</button>
            </form>--}}
            {{--<form wire:submit.prevent="placeOrder" class="checkout-form">
                <input type="text" placeholder="Nom prénom" id="first_name" wire:model="first_name">
                <input type="tel" id="phone" placeholder="Numéro de téléphone" wire:model="phone_number">
                <input type="hidden" id="dialCode" name="indicatifTel" />
                <input type="text" placeholder="Ligne d'adresse 1" id="address1" wire:model="address1">
                <input type="text" placeholder="Ligne d'adresse 2" id="address2" wire:model="address2">
                <select id="pays" class=""></select>
                --}}{{--<input type="text" id="drapeau" placeholder="Choisissez le drapeau du pays" wire:model="pays">
                <input type="hidden" id="dialDrapeau" name="dialdrapeau" />--}}{{--

                <input type="text" placeholder="Ville" id="city" wire:model="city">
                <input type="text" placeholder="État" id="state" wire:model="state">
                <input type="text" placeholder="Code postal" id="postal_code" wire:model="postal_code">
                <input type="checkbox" id="accept_terms" wire:model="acceptTerms">
                <button type="submit" class="place-order" id="submit-button" style="margin-top: 4px;">Passer la commande</button>
            </form>--}}

        </div>
    </div><!-- Page Section End -->
    {{--<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>--}}
    {{--<script>
        document.addEventListener("DOMContentLoaded", function() {
            const input = document.querySelector("#phone");
            window.intlTelInput(input, {
                initialCountry: "fr", // Set default country to France
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
            });
        });
    </script>--}}
    <script>
        document.getElementById('toggleMessage').addEventListener('click', function() {
            var messageField = document.getElementById('messageField');
            if (messageField.style.display === 'none') {
                messageField.style.display = 'block';
            } else {
                messageField.style.display = 'none';
            }
        });
    </script>

    <script>
        function initializePhoneInput() {
            const input = document.querySelector("#phone");
            const addressDropdown = document.querySelector("#pays");

            if (input && window.intlTelInput) {
                // Initialiser intl-tel-input
                const iti = window.intlTelInput(input, {
                    initialCountry: "fr",
                    separateDialCode: true,
                    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
                });

                // Remplir le dropdown avec les données des pays
                const countryData = window.intlTelInput.getCountryData();
                addressDropdown.innerHTML = ''; // Vider les options existantes

                countryData.forEach(country => {
                    const optionNode = document.createElement("option");
                    optionNode.value = country.iso2;
                    optionNode.textContent = country.name;
                    addressDropdown.appendChild(optionNode);
                });

                // Mettre à jour le dropdown avec le pays sélectionné
                addressDropdown.value = iti.getSelectedCountryData().iso2;

                // Écouter les changements sur le dropdown
                addressDropdown.addEventListener('change', () => {
                    iti.setCountry(addressDropdown.value);
                });

                // Écouter les changements sur le téléphone
                input.addEventListener('countrychange', () => {
                    addressDropdown.value = iti.getSelectedCountryData().iso2;
                });
            } else {
                console.error("intl-tel-input n'est pas chargé ou l'élément #phone est manquant.");
            }
        }

        // Initialisation lors du premier rendu de la page
        document.addEventListener('DOMContentLoaded', function () {
            initializePhoneInput();
        });

        // Réinitialiser lors de la navigation AJAX via Livewire
        document.addEventListener('livewire:navigated', function () {
            const input = document.querySelector("#phone");
            if (input) {
                if (!window.intlTelInput) {
                    const script = document.createElement('script');
                    script.src = "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js";
                    script.onload = initializePhoneInput; // Initialiser après le chargement
                    document.head.appendChild(script);
                } else {
                    initializePhoneInput(); // Si déjà chargé, initialiser directement
                }
            } else {
                console.error("L'élément #phone est manquant lors de la navigation.");
            }
        });
    </script>


    <script>
        /*document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('submit-button').addEventListener('click', function () {
                //event.preventDefault();
                const formData = {
                    first_name: document.getElementById('first_name').value,
                    phone_number: document.getElementById('phone').value,
                    address1: document.getElementById('address1').value,
                    address2: document.getElementById('address2').value,
                    pays: document.getElementById('pays').value,
                    city: document.getElementById('city').value,
                    state: document.getElementById('state').value,
                    postal_code: document.getElementById('postal_code').value,
                    acceptTerms: document.getElementById('accept_terms').checked,
                };
                //console.log(formData);


                // Dispatch the event with form data
                Livewire.dispatch('checkout-submit', {data: formData});
            });
        });*/

        /*document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('submit-button').addEventListener('click', function () {
                const selectedCountry = document.getElementById('pays').value;

                // Dispatch only the selected country value to Livewire
                Livewire.dispatch('country-selected', { pays: selectedCountry });
            });
        });*/

        /*document.addEventListener('DOMContentLoaded', function () {
            // Initialisation lors du premier rendu de la page
            initializePhoneInput();

            // Gestion de la sélection du pays
            document.getElementById('pays').addEventListener('change', function () {
                const selectedCountry = this.value;

                // Mettre à jour l'indicatif téléphonique en fonction du pays sélectionné
                const input = document.querySelector("#phone");
                if (input && window.intlTelInputGlobals) {
                    const iti = window.intlTelInputGlobals.getInstance(input);
                    if (iti) {
                        iti.setCountry(selectedCountry.toLowerCase()); // Met à jour le pays dans l'input de téléphone

                        // Récupérer le numéro complet avec l'indicatif
                        const formattedNumber = iti.getNumber(); // Récupère le numéro complet avec indicatif
                        console.log('Numéro formaté :', formattedNumber);

                        // Dispatch vers Livewire avec le pays et le numéro
                        Livewire.dispatch('country-selected', { pays: selectedCountry, phone_number: formattedNumber });
                    }
                }
            });
        });
        // Réinitialiser lors de la navigation AJAX via Livewire
        document.addEventListener('livewire:navigated', function () {
            if (!window.intlTelInput) {
                const script = document.createElement('script');
                script.src = "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js";
                script.onload = function () {
                    initializePhoneInput();
                };
                document.head.appendChild(script);
            } else {
                initializePhoneInput();
            }
        });*/

    </script>
    <script>
        // Déclaration de la variable `iti`
        let iti;
        // Fonction pour initialiser l'input de téléphone avec intl-tel-input
        function initializePhoneInput() {
            const input = document.querySelector("#phone");
            const countryData = window.intlTelInput.getCountryData();
            const addressDropdown = document.querySelector("#pays");
            addressDropdown.innerHTML = '';
            countryData.forEach(country => {
                const optionNode = document.createElement("option");
                optionNode.value = country.iso2;
                optionNode.textContent = country.name;
                addressDropdown.appendChild(optionNode);
            });
            //const drapeauInput = document.querySelector("#drapeau");
            /*for (let i = 0; i < countryData.length; i++) {
                const country = countryData[i];
                const optionNode = document.createElement("option");
                optionNode.value = country.iso2;
                const textNode = document.createTextNode(country.name);
                optionNode.appendChild(textNode);
                addressDropdown.appendChild(optionNode);
            }*/

            if (input && window.intlTelInput) {
                iti = window.intlTelInput(input, {
                    initialCountry: "fr", // Pays par défaut
                    separateDialCode: true, // Séparer l'indicatif du numéro
                    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js", // Script utils nécessaire pour le formatage
                });
            }

            // // Mettre à jour la valeur du dropdown initialement
            addressDropdown.value = iti.getSelectedCountryData().iso2;
            // Écouter les changements sur le téléphone et le dropdown
            input.addEventListener('countrychange', () => {
                addressDropdown.value = iti.getSelectedCountryData().iso2;
            });
            // listen to the address dropdown for changes
            addressDropdown.addEventListener('change', () => {
                iti.setCountry(addressDropdown.value);
            });

            /*if (drapeauInput && window.intlTelInput) {
                iti = window.intlTelInput(drapeauInput, {
                    initialCountry: "fr", // Pays par défaut
                    separateDialCode: true, // Séparer l'indicatif du numéro
                    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
                });
            }*/

        }


        // Initialiser lors du chargement du DOM
        document.addEventListener('DOMContentLoaded', function () {
            // Vérifiez que la librairie intlTelInput est bien chargée
            if (typeof window.intlTelInput === 'function') {
                initializePhoneInput();
                console.log('intl-tel-input initialized');
            } else {
                //console.error('intl-tel-input library not loaded.');
                const script = document.createElement('script');
                script.src = "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js";
                script.onload = initializePhoneInput;
                document.head.appendChild(script);
            }

            // Gérer la soumission du formulaire
            document.getElementById('submit-button').addEventListener('click', function () {
                if (iti) {
                    const dialCode = iti.getSelectedCountryData().dialCode;
                    document.getElementById('dialCode').value = "+" + dialCode;
                    //const selectedCountry = document.getElementById('pays').value;
                    const selectedCountry = iti.getSelectedCountryData().name;

                    // Envoyer les données avec Livewire dispatch
                    Livewire.dispatch('country-selected', {
                        pays: selectedCountry,
                        indicatif: dialCode
                    });
                }
            });
        });
        // Réinitialiser lors de la navigation AJAX via Livewire
        document.addEventListener('livewire:navigated', function () {
            if (typeof window.intlTelInput === 'function') {
                initializePhoneInput();
            }
        });
    </script>

</div>

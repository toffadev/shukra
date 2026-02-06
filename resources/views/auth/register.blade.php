@extends('composants.layouts.app')
@section('content')
    <style>
        .position-relative {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 30px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa; /* Couleur de l'icône pour correspondre à la couleur de texte */
        }

        /*.form-control {
            padding-right: 2.5rem; !* Ajustez pour faire de la place pour l'icône *!
        }*/

        .iti {
            width: 100% !important;
        }

        /*.iti__flag-container {
            border-radius: 50px !important; !* Forcer les bordures arrondies *!
            border: 1px solid #666666 !important; !* Harmoniser avec la bordure de l'input *!
            padding: 5px 10px !important; !* Adapter le padding *!
            background-color: transparent !important; !* Gérer la transparence *!
        }*/

    </style>

    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url({{asset('clients/assets/images/hero/hero-1.jpg')}})">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">

                    <h1>Login & Register</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="{{route('index')}}" wire:navigate>Accueil</a></li>
                    </ul>

                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->
    <!-- Page Section Start -->
    <div class="page-section section section-padding">
        <div class="container">
            <div class="row mbn-40 justify-content-center">
                <div class="col-lg-4 col-12 mb-40">
                    <div class="login-register-form-wrap text-center">
                        <h3>Inscription</h3>
                        <form method="POST" action="{{ route('register') }}" class="mb-30 form">
                            @csrf
                            <div class="row">
                                <!-- Name -->
                                <div class="col-12 mb-15">
                                    <input type="text" id="name" name="name" placeholder="Your Name"
                                           value="{{ old('name') }}" autofocus autocomplete="name"
                                           class="form-control @error('name') is-invalid @enderror">
                                    @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="col-12 mb-15">
                                    <input type="email" id="email" name="email" placeholder="Email"
                                           value="{{ old('email') }}" autocomplete="email"
                                           class="form-control @error('email') is-invalid @enderror">
                                    @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-12 mb-15">
                                    <input type="tel" id="phone" name="phone" placeholder="Numero de téléphone"
                                           value="{{ old('phone') }}" autocomplete="phone"
                                           class="form-control numbero">
                                    <input type="hidden" id="dialCode" name="indicatifTel" />
                                </div>

                                <!-- Password -->
                                <div class="col-12 mb-15 position-relative">
                                    <input type="password" id="password" name="password" placeholder="Password"
                                           autocomplete="new-password"
                                           class="form-control @error('password') is-invalid @enderror">
                                    <span class="toggle-password">
                                        <i class="fa fa-eye" id="togglePassword"></i>
                                    </span>
                                    @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div class="col-12 mb-15 position-relative">
                                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password"
                                           autocomplete="new-password"
                                           class="form-control @error('password_confirmation') is-invalid @enderror">
                                    <span class="toggle-password">
                                        <i class="fa fa-eye" id="togglePasswordConfirmation"></i>
                                    </span>
                                    @error('password_confirmation')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <!-- Submit Button -->
                                <div class=" col-12"><input type="submit" value="S'inscrire"></div>
                            </div>
                        </form>

                        <h4>Vous pouvez également vous connecter avec...</h4>
                        <a href="{{ route('auth.google') }}">
                            <img src="https://developers.google.com/identity/images/btn_google_signin_dark_normal_web.png">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- Page Section End -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');

            togglePassword.addEventListener('click', function () {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.classList.toggle('fa-eye-slash');
            });

            const togglePasswordConfirmation = document.getElementById('togglePasswordConfirmation');
            const passwordConfirmation = document.getElementById('password_confirmation');

            togglePasswordConfirmation.addEventListener('click', function () {
                const type = passwordConfirmation.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordConfirmation.setAttribute('type', type);
                this.classList.toggle('fa-eye-slash');
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialiser intl-tel-input sur le champ du téléphone
            var input = document.querySelector("#phone");
            var iti = window.intlTelInput(input, {
                initialCountry: "fr", // Pays par défaut
                separateDialCode: true,
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js" // Utilitaires pour la validation, etc.
            });

            // Lorsque le formulaire est soumis, récupérer l'indicatif du pays sélectionné
            var form = document.querySelector('form');
            form.addEventListener('submit', function() {
                var dialCode = iti.getSelectedCountryData().dialCode;
                document.querySelector("#dialCode").value = dialCode;
            });
        });
    </script>

@endsection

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

        .form-control {
            padding-right: 2.5rem; /* Ajustez pour faire de la place pour l'icône */
        }

    </style>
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
    </div>
    <div class="page-section section section-padding">
        <div class="container">
            <div class="row mbn-40 justify-content-center">
                <div class="col-lg-4 col-12 mb-40">
                    <div class="login-register-form-wrap text-center">
                        <h3>Connexion</h3>
                        <form method="POST" action="{{ route('login') }}" class="mb-30">
                            @csrf
                            <div class="row">
                                <!-- Email -->
                                <div class="col-12 mb-15">
                                    <input type="email" id="login-email" name="email" placeholder="Email"
                                           value="{{ old('email') }}" autocomplete="current-password"
                                           class="form-control @error('email') is-invalid @enderror">
                                    @error('email')
                                    <div class="text-danger mt-1">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="col-12 mb-15 position-relative">
                                    <input type="password" id="password" name="password" placeholder="Password"
                                           autocomplete="current-password"
                                           class="form-control @error('password') is-invalid @enderror">
                                    <span class="toggle-password">
                                        <i class="fa fa-eye" id="togglePassword"></i>
                                    </span>
                                    @error('password')
                                    <div class="text-danger mt-1">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12">
                                    <input type="submit" value="Se connecter" class="btn btn-primary">
                                </div>
                            </div>
                        </form>
                        @if (Route::has('password.request'))
                            <div class="mt-3">
                                <a class="btn btn-link text-decoration-none" href="{{ route('password.request') }}">
                                    Mot de passe oublié?
                                </a>
                            </div>
                        @endif

                        <!-- Include Font Awesome 4.7.0 -->

                        <!-- JavaScript to Toggle Password Visibility -->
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

            if (togglePassword && password) {
                togglePassword.addEventListener('click', function () {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    this.classList.toggle('fa-eye-slash');
                });
            }
        });
    </script>
@endsection

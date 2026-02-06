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
    <div class="page-section section section-padding">
        <div class="container">
            <div class="row mbn-40 justify-content-center">
                <div class="col-lg-4 col-12 mb-40">
                    <div class="login-register-form-wrap text-center">
                        <!-- Informational Message -->
                        <div class="alert alert-warning mb-4" role="alert">
                            Il s'agit d'une zone sécurisée de l'application. Veuillez confirmer votre mot de passe avant de continuer.
                        </div>
                        <h3>Connexion</h3>
                        <form method="POST" action="{{ route('password.confirm') }}" class="mb-30">
                            @csrf
                            <div class="row">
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
                                    <input type="submit" value="Confirmer le mot de passe" class="btn btn-primary">
                                </div>
                            </div>
                        </form>

                        <!-- Include Font Awesome 4.7.0 -->

                        <!-- JavaScript to Toggle Password Visibility -->
                        <h4>You can also login with...</h4>
                        <div class="social-login">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-google-plus"></i></a>
                            <a href="#"><i class="fa fa-pinterest"></i></a>
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                        </div>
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

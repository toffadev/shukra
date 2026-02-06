@extends('composants.layouts.app')
@section('content')
    <div class="page-section section section-padding">
        <div class="container">
            <div class="row mbn-40 justify-content-center">
                <div class="col-lg-4 col-12 mb-40">
                    <div class="login-register-form-wrap text-center">
                        <!-- Status Message -->
                        @if (session('status'))
                            <div class="alert alert-info mb-4" role="alert">
                                {{--{{ session('status') }}--}}
                                Nous vous avons envoyé par e-mail un lien de réinitialisation de votre mot de passe.
                            </div>
                        @endif
                        <!-- Informational Message -->
                        <div class="alert alert-warning mb-4" role="alert">
                            Vous avez oublié votre mot de passe ? Aucun problème. Indiquez-nous simplement votre adresse
                            e-mail et nous vous enverrons par e-mail un lien de réinitialisation de mot de passe qui vous
                            permettra d'en choisir un nouveau.
                        </div>
                        <h3>Connexion</h3>
                        <form method="POST" action="{{ route('password.email') }}" class="mb-30">
                            @csrf
                            <div class="row">
                                <!-- Password -->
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
                                <!-- Submit Button -->
                                <div class="col-12">
                                    <input type="submit" value="Obtenir le lien de réinitialisation" class="btn btn-primary">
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

@endsection


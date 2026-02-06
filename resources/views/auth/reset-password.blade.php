{{--<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>--}}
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
            color: #aaa;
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
                        <h3>Réinitialiser le Mot de Passe</h3>
                        <form method="POST" action="{{ route('password.store') }}" class="mb-30">
                            @csrf

                            <!-- Password Reset Token -->
                            <input type="hidden" name="token" value="{{ $request->route('token') }}">

                            <div class="row">
                                <!-- Email Address -->
                                <div class="col-12 mb-15">
                                    <input type="email" id="email" name="email" placeholder="Email"
                                           value="{{ old('email', $request->email) }}" required autofocus
                                           class="form-control @error('email') is-invalid @enderror">
                                    @error('email')
                                    <div class="text-danger mt-1">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="col-12 mb-15 position-relative">
                                    <input type="password" id="password" name="password" placeholder="Mot de Passe"
                                           required autocomplete="new-password"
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

                                <!-- Confirm Password -->
                                <div class="col-12 mb-15 position-relative">
                                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirmez le Mot de Passe"
                                           required autocomplete="new-password"
                                           class="form-control @error('password_confirmation') is-invalid @enderror">
                                    @error('password_confirmation')
                                    <div class="text-danger mt-1">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12">
                                    <input type="submit" value="Réinitialiser le Mot de Passe" class="btn btn-primary">
                                </div>
                            </div>
                        </form>

                        <!-- Include Font Awesome 4.7.0 -->
                        <!-- JavaScript to Toggle Password Visibility -->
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

                        <!-- Optionnel : ajouter des boutons sociaux ou autres éléments si nécessaire -->
                        <h4>Vous pouvez également vous connecter avec...</h4>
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


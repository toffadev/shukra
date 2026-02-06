@extends('composants.layouts.app')
@section('content')
    <!-- Page Banner Section Start -->
    <div class="page-banner-section section mb-4" style="background-image: url({{asset('clients/assets/images/hero/hero-1.jpg')}})">
        <div class="container">
            <div class="row ">
                <div class="page-banner-content text-center">

                    <h1 class="mb-4">Contactez-nous</h1>

                    <a href="mailto:orgcdchs54@gmail.com" class="btn btn-sm btn-primary py-2">
                        <i class="fa fa-envelope fa-xl" style="font-size: 36px"></i>
                    </a>
                    <!-- Lien vers WhatsApp -->
                    <a href="https://wa.me/33774520494" class="btn btn-sm btn-success py-2" target="_blank">
                        <i class="fa fa-whatsapp fa-xl" style="font-size: 36px"></i>
                    </a>

                    <div class="entry-meta meta-1 font-small color-white mt-15 mb-15">

                        <span class="time-reading" style="color: white; font-size: 20px;"><i class="ti-mobile"></i>0774520494</span>
                        <span class="hit-count" style="color: white; font-size: 20px; margin-left: 10px;"><i class="ti-email"></i>
                                                    shukrani@raynis.co</span>
                        {{--<span class="post-on d-block mt-3"><i
                                class="ti-location-pin"></i>Projet shukrani 54, C.D.A. 54,
                                                    Maison des donations 13, rue Jean Moulin 54510 Tomblaine</span>--}}
                    </div>
                    {{--<ul class="page-breadcrumb">
                        <li><a href="{{route('index')}}" wire:navigate>Accueil</a></li>
                        <li><a href="{{route('contact')}}" wire:navigate>Contactez nous</a></li>
                    </ul>--}}

                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->

    <!-- Page Section Start -->
    {{--<div class="page-section section section-padding">
        <div class="container">
            <div class="row row-30 mbn-40">

                <div class="contact-info-wrap col-md-6 col-12 mb-40">
                    <h3>Entrer en contact</h3>
                    <p>Une initiative humanitaire dédiée à accompagner les parents, tout en apportant une aide précieuse à ceux qui en ont besoin</p>
                    <ul class="contact-info">
                        <li>
                            <i class="fa fa-map-marker"></i>
                            <p>256, 1st AVE, You address <br>will be here</p>
                        </li>
                        <li>
                            <i class="fa fa-phone"></i>
                            <p><a href="#">+01 235 567 89</a><a href="#">+01 235 286 65</a></p>
                        </li>
                        <li>
                            <i class="fa fa-globe"></i>
                            <p><a href="#">info@example.com</a><a href="#">www.example.com</a></p>
                        </li>
                    </ul>
                </div>

                <div class="contact-form-wrap col-md-6 col-12 mb-40">
                    <h3>Laisser un message</h3>
                    <form id="" action="{{ route('contact.store') }}" method="post" class="contact-form">
                        @csrf

                        @if(Session::has('success'))
                            <div class="alert alert-success">
                                {{Session::get('success')}}
                            </div>
                        @endif

                        @if(Session::has('error'))
                            <div class="alert alert-danger">
                                {{Session::get('error')}}
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-lg-6 col-12 mb-30">
                                <input type="text" name="fullname" value="{{ old('fullname') }}" placeholder="Votre nom" required>
                                @if ($errors->has('fullname'))
                                    <span class="text-danger">{{ $errors->first('fullname') }}</span>
                                @endif
                            </div>

                            <div class="col-lg-6 col-12 mb-30">
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="Votre adresse email" required>
                                @if ($errors->has('email'))
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                @endif
                            </div>

                            <div class="col-12 mb-30">
                                <textarea name="message" placeholder="Votre message" required>{{ old('message') }}</textarea>
                                @if ($errors->has('message'))
                                    <span class="text-danger">{{ $errors->first('message') }}</span>
                                @endif
                            </div>

                            <!-- Champ anti-bot caché -->
                            <input type="hidden" name="robot_check">

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Envoyer</button>
                            </div>
                        </div>
                    </form>

                    <div class="form-message mt-3"></div>
                </div>

            </div>
        </div>
    </div>--}}<!-- Page Section End -->
@endsection

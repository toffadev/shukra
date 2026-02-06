@extends('composants.layouts.app')

@section('content')
    <style>
        .accordion-item {
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .accordion-button {
            background-color: #f8f9fa;
            color: #333;
            font-weight: bold;
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        .accordion-button:focus {
            box-shadow: none;
        }

        .accordion-body {
            background-color: #ffffff;
            padding: 20px;
            border-top: 1px solid #ddd;
            border-bottom-left-radius: 5px;
            border-bottom-right-radius: 5px;
        }

    </style>
    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url({{ asset('clients/assets/images/hero/hero-1.jpg') }})">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">
                    <h1>FAQ</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="{{ route('index') }}">Home</a></li>
                        <li>FAQ</li>
                    </ul>
                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->

    <!-- FAQ Section Start -->
    <div class="faq-section section py-5" style="margin-top: 50px; margin-bottom: 50px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="text-center mb-4">Foire aux questions</h2>

                    <div class="accordion" id="faqAccordion">
                        @foreach ($faqs as $faq)
                            @if ($faq->is_active)
                                <div class="accordion-item mb-3">
                                    <h2 class="accordion-header" id="heading{{ $faq->id }}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse{{ $faq->id }}"
                                                aria-expanded="false" aria-controls="collapse{{ $faq->id }}">
                                            {{ $faq->question }}
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $faq->id }}" class="accordion-collapse collapse"
                                         aria-labelledby="heading{{ $faq->id }}"
                                         data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            {{ html_entity_decode(strip_tags($faq->answer)) }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div><!-- FAQ Section End -->

@endsection

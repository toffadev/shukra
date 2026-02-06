@extends('composants.layouts.app')
@section('content')
    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url({{asset('clients/assets/images/hero/hero-1.jpg')}})">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">

                    <h1>Blog</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="{{route('index')}}" wire:navigate>Accueil</a></li>
                        <li><a href="{{route('index')}}" wire:navigate>Conditions</a></li>
                    </ul>

                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->

    <!-- Blog Section Start -->
    <div class="blog-section section section-padding">
        <div class="container">
            <div class="row">
                @foreach ($blogs as $blog)
                <div class="col-lg-6 col-12 mb-50">
                    <div class="blog-item">
                        <div class="image-wrap">
                            <h4 class="date">{{ $blog->month }} <span>{{ $blog->day }}</span></h4>
                            <a class="image" href="{{ route('blogs.show', ['slug' => $blog->slug]) }}" wire:navigate><img src="{{ asset('storage/' .$blog->image) }}" alt="" width="209" height="177"></a>
                        </div>
                        <div class="content">
                            <h4 class="title"><a href="{{ route('blogs.show', ['slug' => $blog->slug]) }}" wire:navigate>{{$blog->title}}</a></h4>
                            <div class="desc">
                                <p>{{$blog->short}}</p>
                            </div>
                            <ul class="meta">
                                <li><a href="#">
                                        @if($blog->image && file_exists(public_path('storage/' .$blog->image)))
                                            <img src="{{ asset('storage/' .$blog->image) }}" alt="{{$blog->title}}" width="40" height="40">
                                        @else
                                            <img src="{{asset('clients/assets/images/blog/blog-author-1.jpg')}}" alt="Blog Author">
                                        @endif
                                        {{$blog->author}}</a></li>
                                <livewire:clients.blog-like :blog="$blog" :key="$blog->id" />

                            </ul>
                        </div>
                    </div>
                </div>
                @endforeach

                {{--<div class="col-12">
                    <ul class="page-pagination">
                        <li><a href="#"><i class="fa fa-angle-left"></i></a></li>
                        <li class="active"><a href="#">1</a></li>
                        <li><a href="#">2</a></li>
                        <li><a href="#">3</a></li>
                        <li><a href="#">4</a></li>
                        <li><a href="#"><i class="fa fa-angle-right"></i></a></li>
                    </ul>
                </div>--}}
                    <div class="d-flex justify-content-center mt-4">
                        {{ $blogs->links('pagination::bootstrap-4') }}
                    </div>

            </div>
        </div>
    </div><!-- Blog Section End -->
@endsection

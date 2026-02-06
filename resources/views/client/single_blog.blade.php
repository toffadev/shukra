@extends('composants.layouts.app')
@section('content')
    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url({{asset('clients/assets/images/blog/single-blog-page-title.jpg')}})">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col text-center">

                    <h1>Lates and new Trens for baby fashion</h1>

                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->

    <!-- Blog Section Start -->
    <div class="blog-section section section-padding">
        <div class="container">
            <div class="row row-30 mbn-40">

                <div class="col-xl-9 col-lg-8 col-12 order-1 order-lg-2 mb-40">
                    <div class="single-blog">
                        <div class="image-wrap">
                            <h4 class="date">{{ $blog->month }} <span>{{ $blog->day }}</span></h4>

                            <a class="" href="#">
                                @if($blog->image && file_exists(public_path('storage/' .$blog->image)))
                                    <img src="{{ asset('storage/' .$blog->image) }}" alt="" width="800" height="417">
                                @else
                                    <img src="{{asset('clients/assets/images/blog/single-blog.jpg')}}" alt="">
                                @endif
                            </a>
                        </div>
                        <div class="content">
                            <ul class="meta">
                                <li><a href="#"><img src="{{asset('clients/assets/images/blog/blog-author-1.jpg')}}" alt="Blog Author">Muhin</a></li>
                                <livewire:clients.blog-like :blog="$blog" :key="$blog->id" />

                            </ul>
                            <div class="desc">
                                {{--<p>Jadusona is one of the most of a exclusive Baby shop .</p>
                                <p>Jadusona is one of the most of a exclusive Babym est, qui</p>
                                <blockquote class="blockquote">
                                    <p>Jadusona is one of the most .</p>
                                    <span>Arif Khan - Designer</span>
                                </blockquote>
                                <p>Jadusona is one sit  enim ipsam .</p>--}}
                                {!! $blog->content !!}
                            </div>

                            <div class="blog-footer row mt-45">

                                <div class="post-tags col-lg-6 col-12 mv-15">
                                    <h4>Tags:</h4>
                                    <ul class="tag">
                                        <li><a href="{{route('shop')}}" wire:navigate>kits</a></li>
                                        <li><a href="{{route('contact')}}" wire:navigate>Contacter</a></li>
                                        <li><a href="{{route('account')}}" wire:navigate>Compte</a></li>
                                    </ul>
                                </div>

                                <div class="post-share col-lg-6 col-12 mv-15">
                                    <h4>Share:</h4>
                                    <ul class="share">
                                        <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fa fa-pinterest"></i></a></li>
                                        <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                                        <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-xl-3 col-lg-4 col-12 order-2 order-lg-1 mb-40">

                    <div class="sidebar">
                        <h4 class="sidebar-title">Nos kits</h4>
                        <ul class="sidebar-list">
                            @foreach ($categories->take(3) as $index => $category)
                            <li><a href="{{ route('categories.show', ['slug' => $category->slug]) }}" wire:navigate>{{ $category->name }} <span class="num">18</span></a></li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="sidebar">
                        <h4 class="sidebar-title">Nos articles</h4>
                        <div class="sidebar-blog-wrap">
                            @foreach ($blogs->take(3) as $index => $blog)
                            <div class="sidebar-blog">
                                <a href="{{ route('blogs.show', ['slug' => $blog->slug]) }}" wire:navigate class="image"><img src="{{ asset('storage/' .$blog->image) }}" alt=""></a>
                                <div class="content">
                                    <a href="{{ route('blogs.show', ['slug' => $blog->slug]) }}" wire:navigate class="title">{{$blog->short}}</a>
                                    <span class="date">{{ $blog->created_at->format('d-m-Y') }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="sidebar">
                        <h3 class="sidebar-title">Tags</h3>
                        <ul class="sidebar-tag">
                            <li><a href="{{route('shop')}}" wire:navigate>kits</a></li>
                            <li><a href="{{route('contact')}}" wire:navigate>Contacter</a></li>
                            <li><a href="{{route('account')}}" wire:navigate>Compte</a></li>
                        </ul>
                    </div>

                </div>

            </div>
        </div>
    </div><!-- Blog Section End -->
@endsection

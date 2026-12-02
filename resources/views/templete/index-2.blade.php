@extends('templete.layouts.master')

@section('header')
    @include('templete.layouts.header-socials-left')
@endsection

@section('content')
<section class="banner">
    <div class="container">
        <div class="banner-img">
            <a href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/bg-banner-2.jpg') }}" alt="" class="img-fluid w-100"></a>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="banner-content text-center">
                    <div class="meta-cat">
                        <span class="text-capitalize letter-spacing-1 cat-name font-extra text-color">Travel</span>
                    </div>
                    <div class="post-title">
                        <h2><a href="{{ route('blog_single') }}">New summer hotspot in day life</a></h2>
                    </div>

                    <div class="post-meta footer-meta">
                        <ul class="list-inline">
                            <li class="post-like list-inline-item"><span class="count">197</span> Likes</li>
                            <li class="post-read list-inline-item">2 mins read</li>
                            <li class="post-view list-inline-item">189 Views</li>
                        </ul>
                    </div>
                    <div class="post-content">
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto quaerat necessitatibus tenetur ratione eius numquam!</p>
                        <a href="{{ route('blog_single') }}" class="btn btn-grey mt-3"> read more</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding pt-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                <article class="post-list mb-5 pb-4 border-bottom">
                    <a class="post-thumb mb-3 d-block" href="{{ route('blog_single') }}">
                        <img src="{{ asset('assets/images/fashion/bg-fashion.jpg') }}" alt="" class="img-fluid w-100">
                    </a>
                    <div class="meta-cat">
                        <span class="letter-spacing cat-name font-extra text-uppercase font-sm">Experience</span>
                    </div>
                    <h3 class="post-title mt-2"><a href="{{ route('blog_single') }}">A guide to Duxton Hill</a></h3>

                    <div class="post-meta footer-meta">
                        <ul class="list-inline">
                            <li class="post-like list-inline-item">
                                <span class="font-sm letter-spacing-1 text-uppercase"><i class="ti-time mr-2"></i>2 min read</span>
                            </li>
                            <li class="post-view list-inline-item letter-spacing-1">189 Views</li>
                        </ul>
                    </div>
                    <div class="post-content">
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto quaerat necessitatibus tenetur ratione eius numquam! elit. Earum in doloremque, odit quas repellat voluptatum illo nulla ullam sunt, enim animi eaque dolorem possimus saepe! Fuga voluptas sapiente, nemo sit.</p>
                    </div>
                </article>

                <div class="mb-4 post-list border-bottom pb-4">
                    <div class="row no-gutters">
                        <div class="col-md-5">
                            <a class="post-thumb" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/img-1.jpg') }}" alt="" class="img-fluid w-100"></a>
                        </div>
                        <div class="col-md-7">
                            <div class="post-article mt-sm-3">
                                <div class="meta-cat">
                                    <span class="letter-spacing cat-name font-extra text-uppercase font-sm">Explore</span>
                                </div>
                                <h3 class="post-title mt-2"><a href="{{ route('blog_single') }}">Launch a New space</a></h3>
                                <div class="post-meta">
                                    <ul class="list-inline">
                                        <li class="post-like list-inline-item">
                                            <span class="font-sm letter-spacing-1 text-uppercase"><i class="ti-time mr-2"></i>3 min read</span>
                                        </li>
                                        <li class="post-view list-inline-item letter-spacing-1">259 Views</li>
                                    </ul>
                                </div>
                                <div class="post-content">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto quaerat necessitatibus tenetur ratione eius numquam!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-4 post-list border-bottom pb-4">
                    <div class="row no-gutters">
                        <div class="col-md-5">
                            <a class="post-thumb" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/img-2.jpg') }}" alt="" class="img-fluid w-100"></a>
                        </div>
                        <div class="col-md-7">
                            <div class="post-article mt-sm-3">
                                <div class="meta-cat">
                                    <span class="letter-spacing cat-name font-extra text-uppercase font-sm">lifestyle</span>
                                </div>
                                <h3 class="post-title mt-2"><a href="{{ route('blog_single') }}">Bahamas morning</a></h3>
                                <div class="post-meta">
                                    <ul class="list-inline">
                                        <li class="post-like list-inline-item">
                                            <span class="font-sm letter-spacing-1 text-uppercase"><i class="ti-time mr-2"></i>2 min read</span>
                                        </li>
                                        <li class="post-view list-inline-item letter-spacing-1">320 Views</li>
                                    </ul>
                                </div>
                                <div class="post-content">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto quaerat necessitatibus tenetur ratione eius numquam!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-4 post-list border-bottom pb-4">
                    <div class="row no-gutters">
                        <div class="col-md-5">
                            <a class="post-thumb" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/img-3.jpg') }}" alt="" class="img-fluid w-100"></a>
                        </div>
                        <div class="col-md-7">
                            <div class="post-article mt-sm-3">
                                <div class="meta-cat">
                                    <span class="letter-spacing cat-name font-extra text-uppercase font-sm">Travel</span>
                                </div>
                                <h3 class="post-title mt-2"><a href="{{ route('blog_single') }}">New summer hotspot</a></h3>
                                <div class="post-meta">
                                    <ul class="list-inline">
                                        <li class="post-like list-inline-item">
                                            <span class="font-sm letter-spacing-1 text-uppercase"><i class="ti-time mr-2"></i>5 min read</span>
                                        </li>
                                        <li class="post-view list-inline-item letter-spacing-1">380 Views</li>
                                    </ul>
                                </div>
                                <div class="post-content">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto quaerat necessitatibus tenetur ratione eius numquam!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-4 post-list border-bottom pb-4">
                    <div class="row no-gutters">
                        <div class="col-md-5">
                            <a class="post-thumb" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/img-4.jpg') }}" alt="" class="img-fluid w-100"></a>
                        </div>
                        <div class="col-md-7">
                            <div class="post-article mt-sm-3">
                                <div class="meta-cat">
                                    <span class="letter-spacing cat-name font-extra text-uppercase font-sm">Weekends</span>
                                </div>
                                <h3 class="post-title mt-2"><a href="{{ route('blog_single') }}">One Week Itinerary</a></h3>
                                <div class="post-meta">
                                    <ul class="list-inline">
                                        <li class="post-like list-inline-item">
                                            <span class="font-sm letter-spacing-1 text-uppercase"><i class="ti-time mr-2"></i>4 min read</span>
                                        </li>
                                        <li class="post-view list-inline-item letter-spacing-1">89 Views</li>
                                    </ul>
                                </div>
                                <div class="post-content">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto quaerat necessitatibus tenetur ratione eius numquam!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-4 post-list border-bottom pb-4">
                    <div class="row no-gutters">
                        <div class="col-md-5">
                            <a class="post-thumb" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/img-5.jpg') }}" alt="" class="img-fluid w-100"></a>
                        </div>
                        <div class="col-md-7">
                            <div class="post-article mt-sm-3">
                                <div class="meta-cat">
                                    <span class="letter-spacing cat-name font-extra text-uppercase font-sm">lifestyle</span>
                                </div>
                                <h3 class="post-title mt-2"><a href="{{ route('blog_single') }}">Start Living Today</a></h3>
                                <div class="post-meta">
                                    <ul class="list-inline">
                                        <li class="post-like list-inline-item">
                                            <span class="font-sm letter-spacing-1 text-uppercase"><i class="ti-time mr-2"></i>2 min read</span>
                                        </li>
                                        <li class="post-view list-inline-item letter-spacing-1">572 Views</li>
                                    </ul>
                                </div>
                                <div class="post-content">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto quaerat necessitatibus tenetur ratione eius numquam!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-4 post-list border-bottom pb-4">
                    <div class="row no-gutters">
                        <div class="col-md-5">
                            <a class="post-thumb" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/img-6.jpg') }}" alt="" class="img-fluid w-100"></a>
                        </div>
                        <div class="col-md-7">
                            <div class="post-article mt-sm-3">
                                <div class="meta-cat">
                                    <span class="letter-spacing cat-name font-extra text-uppercase font-sm">Travel</span>
                                </div>
                                <h3 class="post-title mt-2"><a href="{{ route('blog_single') }}">Hint of Spring</a></h3>
                                <div class="post-meta">
                                    <ul class="list-inline">
                                        <li class="post-like list-inline-item">
                                            <span class="font-sm letter-spacing-1 text-uppercase"><i class="ti-time mr-2"></i>3 min read</span>
                                        </li>
                                        <li class="post-view list-inline-item letter-spacing-1">209 Views</li>
                                    </ul>
                                </div>
                                <div class="post-content">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto quaerat necessitatibus tenetur ratione eius numquam!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pagination mt-5 pt-4">
                    <ul class="list-inline">
                        <li class="list-inline-item"><a href="#" class="active">1</a></li>
                        <li class="list-inline-item"><a href="#">2</a></li>
                        <li class="list-inline-item"><a href="#">3</a></li>
                        <li class="list-inline-item"><a href="#" class="prev-posts"><i class="ti-arrow-right"></i></a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-8 col-sm-12 col-xs-12">
                @include('templete.layouts.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection

@section('footer')
<section class="footer-2 section-padding gray-bg pb-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="widget footer-widget mb-5 mb-lg-0">
                    <h5 class="widget-title text-uppercase letter-spacing-2 mb-4">About me</h5>
                    <img src="{{ asset('assets/images/about.jpg') }}" alt="" class="img-fluid">
                    <p class="mt-4">It is the best selling Blog &amp; Magazine html Theme of this year on Themefisher.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="widget footer-widget mb-5 mb-lg-0">
                    <h5 class="widget-title text-uppercase letter-spacing-2 mb-4">Trending</h5>

                    <div class="media pb-3 sidebar-post-item">
                        <a href="#"><img class="mr-4" src="{{ asset('assets/images/news/thumb-1.jpg') }}" alt=""></a>
                        <div class="media-body">
                            <span class="text-uppercase font-sm font-extra letter-spacing"> Travel</span>
                            <h4 class="mt-1"><a href="{{ route('blog_single') }}">Thoughtful living in los Angeles</a></h4>
                        </div>
                    </div>

                    <div class="media py-3 sidebar-post-item">
                        <a href="#"><img class="mr-4" src="{{ asset('assets/images/news/thumb-2.jpg') }}" alt=""></a>
                        <div class="media-body">
                            <span class="text-uppercase font-sm font-extra letter-spacing"> Travel</span>
                            <h4 class="mt-1"><a href="{{ route('blog_single') }}">Vivamus molestie gravida turpis.</a></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="widget footer-widget">
                    <h5 class="widget-title text-uppercase letter-spacing-2 mb-4">Gallery</h5>

                    <div class="row no-gutters">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6"><a href="#"><img class="img-fluid" src="{{ asset('assets/images/f1.jpg') }}" alt=""/></a></div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6"><a href="#"><img class="img-fluid" src="{{ asset('assets/images/f2.jpg') }}" alt=""/></a></div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6"><a href="#"><img class="img-fluid" src="{{ asset('assets/images/f3.jpg') }}" alt=""/></a></div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6"><a href="#"><img class="img-fluid" src="{{ asset('assets/images/f4.jpg') }}" alt=""/></a></div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6"><a href="#"><img class="img-fluid" src="{{ asset('assets/images/f2.jpg') }}" alt=""/></a></div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-6"><a href="#"><img class="img-fluid" src="{{ asset('assets/images/f3.jpg') }}" alt=""/></a></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-btm mt-5 pt-4 border-top">
            <div class="row">
                <div class="col-lg-12">
                    <ul class="list-inline footer-socials-2 text-center">
                        <li class="list-inline-item"><a href="#">Privacy policy</a></li>
                        <li class="list-inline-item"><a href="#">Support</a></li>
                        <li class="list-inline-item"><a href="#">About</a></li>
                        <li class="list-inline-item"><a href="#">Contact</a></li>
                        <li class="list-inline-item"><a href="#">Terms</a></li>
                        <li class="list-inline-item"><a href="#">Category</a></li>
                    </ul>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="copyright text-center">
                        © copyright all reserved to <a href="https://themefisher.com/">themefisher.com</a>-2019
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

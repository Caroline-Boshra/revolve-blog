@extends('templete.layouts.master')

@section('header')
    @include('templete.layouts.header-dark')

    <div class="header-logo py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center">
                    <a class="navbar-brand d-none d-lg-block" href="{{ route('home3') }}"><img src="{{ asset('assets/images/logo.png') }}" alt="" class="img-fluid"></a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
<section class="section-padding pt-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                <article class="post-grid mb-5">
                    <a class="post-thumb mb-4 d-block" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/bg-fashion.jpg') }}" alt="" class="img-fluid w-100"></a>
                    <span class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Lifestyle</span>
                    <h2 class="mb-1 mt-2 post-title"><a href="{{ route('blog_single') }}">Ultimate Summer Hat Guide</a></h2>
                    <div class="post-content mt-4">
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Optio iusto debitis repellat ab nostrum veritatis sequi harum delectus, explicabo suscipit incidunt, sunt veniam animi inventore. Sint fuga, laborum numquam eius!</p>
                    </div>
                </article>
                <div class="row">
                    <div class="col-lg-6">
                        <article class="post-grid mb-5">
                            <a class="post-thumb mb-4 d-block" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/img-1.jpg') }}" alt="" class="img-fluid"></a>
                            <span class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Travel</span>
                            <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog_single') }}">Trip to California</a></h3>
                            <div class="post-content mt-4">
                                <p>Quisque hendrerit lobortis faucibus. Fusce quis dignissim nunc, eget scelerisque lectus. Nunc id eros vel ante consequat laoreet non et mauris.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-lg-6">
                        <article class="post-grid mb-5">
                            <a class="post-thumb mb-4 d-block" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/img-3.jpg') }}" alt="" class="img-fluid"></a>
                            <span class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Explore</span>
                            <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog_single') }}">Ways To Reach Goals</a></h3>
                            <div class="post-content mt-4">
                                <p>Quisque hendrerit lobortis faucibus. Fusce quis dignissim nunc, eget scelerisque lectus. Nunc id eros vel ante consequat laoreet non et mauris.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-lg-6">
                        <article class="post-grid mb-5">
                            <a class="post-thumb mb-4 d-block" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/img-2.jpg') }}" alt="" class="img-fluid"></a>
                            <span class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Experience</span>
                            <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog_single') }}">Lets explore more</a></h3>
                            <div class="post-content mt-4">
                                <p>Quisque hendrerit lobortis faucibus. Fusce quis dignissim nunc, eget scelerisque lectus. Nunc id eros vel ante consequat laoreet non et mauris.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-lg-6">
                        <article class="post-grid mb-5">
                            <a class="post-thumb mb-4 d-block" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/img-4.jpg') }}" alt="" class="img-fluid"></a>
                            <span class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Travel</span>
                            <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog_single') }}">Feel Like Home</a></h3>
                            <div class="post-content mt-4">
                                <p>Quisque hendrerit lobortis faucibus. Fusce quis dignissim nunc, eget scelerisque lectus. Nunc id eros vel ante consequat laoreet non et mauris.</p>
                            </div>
                        </article>
                    </div>
                </div>

                <article class="post-grid mb-5">
                    <a class="post-thumb mb-4 d-block" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/img-5.jpg') }}" alt="" class="img-fluid w-100"></a>
                    <span class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Lifestyle</span>
                    <h3 class="mb-1 mt-2 post-title"><a href="{{ route('blog_single') }}">Manage your time in easy steps</a></h3>
                    <div class="post-content mt-4">
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Optio iusto debitis repellat ab nostrum veritatis sequi harum delectus, explicabo suscipit incidunt, sunt veniam animi inventore. Sint fuga, laborum numquam eius!</p>
                    </div>
                </article>
                <div class="row">
                    <div class="col-lg-6">
                        <article class="post-grid mb-5">
                            <a class="post-thumb mb-4 d-block" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/img-6.jpg') }}" alt="" class="img-fluid"></a>
                            <span class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Fashion</span>
                            <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog_single') }}">Best Bridal shower Tips</a></h3>
                            <div class="post-content mt-4">
                                <p>Quisque hendrerit lobortis faucibus. Fusce quis dignissim nunc, eget scelerisque lectus. Nunc id eros vel ante consequat laoreet non et mauris.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-lg-6">
                        <article class="post-grid mb-5">
                            <a class="post-thumb mb-4 d-block" href="{{ route('blog_single') }}"><img src="{{ asset('assets/images/fashion/img-2.jpg') }}" alt="" class="img-fluid"></a>
                            <span class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">lifestyle</span>
                            <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog_single') }}">8 Powerful Ways to Add Vibrant Colour to Your Life</a></h3>
                            <div class="post-content mt-4">
                                <p>Quisque hendrerit lobortis faucibus. Fusce quis dignissim nunc, eget scelerisque lectus. Nunc id eros vel ante consequat laoreet non et mauris.</p>
                            </div>
                        </article>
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

            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                @include('templete.layouts.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection

@section('footer')
    @include('templete.layouts.footer-subscribe')
@endsection

    @extends('templete.layouts.master')

    @section('title', 'Category')

    @section('content')


        <h2 class="lg-title">{{ $selectedCategory->name ?? 'All Categories' }}</h2>

        @foreach ($categories as $category)
            <li>
                <a href="{{ route('category.show', $category) }}">{{ $category->name }}</a>
            </li>
        @endforeach
        <div class="breadcrumb-wrapper">
            <div class="container">
                <div class="row" <div class="col-sm-12">
                    <div class="text-center">
                        <h2 class="lg-title">Travel</h2>
                    </div>
                </div>
            </div>
        </div>
        </div>

        <section class="section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <article class="post-grid mb-5">
                                    <div class="post-thumb mb-4">
                                        <img src="{{ asset('assets/images/news/f1.jpg') }}" alt=""
                                            class="img-fluid w-100">
                                    </div>
                                    <span
                                        class="cat-name text-color font-sm font-extra text-uppercase letter-spacing">Travel</span>
                                    <h3 class="post-title mt-1"><a href="{{ route('blog_single') }}">The best soft chocolate
                                            chip cookies</a></h3>
                                    <span class="text-muted text-capitalize">September 15, 2019</span>
                                </article>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <article class="post-grid mb-5">
                                    <div class="post-thumb mb-4">
                                        <img src="{{ asset('assets/images/news/f2.jpg') }}" alt=""
                                            class="img-fluid w-100">
                                    </div>
                                    <span
                                        class="cat-name text-color font-sm font-extra text-uppercase letter-spacing">Travel</span>
                                    <h3 class="post-title mt-1"><a href="{{ route('blog_single') }}">How to Make the Best
                                            Baked Oatmeal</a></h3>
                                    <span class="text-muted text-capitalize">August 05, 2019</span>
                                </article>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <article class="post-grid mb-5">
                                    <div class="post-thumb mb-4">
                                        <img src="{{ asset('assets/images/news/f8.jpg') }}" alt=""
                                            class="img-fluid w-100">
                                    </div>
                                    <span
                                        class="cat-name text-color font-sm font-extra text-uppercase letter-spacing">Travel</span>
                                    <h3 class="post-title mt-1"><a href="{{ route('blog_single') }}">5 ingredient cilantro
                                            vinaigrette</a></h3>
                                    <span class="text-muted text-capitalize">April 22, 2019</span>
                                </article>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <article class="post-grid mb-5">
                                    <div class="post-thumb mb-4">
                                        <img src="{{ asset('assets/images/news/f3.jpg') }}" alt=""
                                            class="img-fluid w-100">
                                    </div>
                                    <span
                                        class="cat-name text-color font-sm font-extra text-uppercase letter-spacing">Travel</span>
                                    <h3 class="post-title mt-1"><a href="{{ route('blog_single') }}">The best soft
                                            chocolate chip cookies</a></h3>
                                    <span class="text-muted text-capitalize">September 10, 2019</span>
                                </article>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <article class="post-grid mb-5">
                                    <div class="post-thumb mb-4">
                                        <img src="{{ asset('assets/images/news/f4.jpg') }}" alt=""
                                            class="img-fluid w-100">
                                    </div>
                                    <span
                                        class="cat-name text-color font-sm font-extra text-uppercase letter-spacing">Travel</span>
                                    <h3 class="post-title mt-1"><a href="{{ route('blog_single') }}">How to Make the Best
                                            Baked Oatmeal</a></h3>
                                    <span class="text-muted text-capitalize">January 04, 2019</span>
                                </article>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <article class="post-grid mb-5">
                                    <div class="post-thumb mb-4">
                                        <img src="{{ asset('assets/images/news/f5.jpg') }}" alt=""
                                            class="img-fluid w-100">
                                    </div>
                                    <span
                                        class="cat-name text-color font-sm font-extra text-uppercase letter-spacing">Travel</span>
                                    <h3 class="post-title mt-1"><a href="{{ route('blog_single') }}">5 ingredient cilantro
                                            vinaigrette</a></h3>
                                    <span class="text-muted text-capitalize">March 17, 2019</span>
                                </article>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <article class="post-grid mb-5">
                                    <div class="post-thumb mb-4">
                                        <img src="{{ asset('assets/images/news/f6.jpg') }}" alt=""
                                            class="img-fluid w-100">
                                    </div>
                                    <span
                                        class="cat-name text-color font-sm font-extra text-uppercase letter-spacing">Travel</span>
                                    <h3 class="post-title mt-1"><a href="{{ route('blog_single') }}">5 ingredient cilantro
                                            vinaigrette</a></h3>
                                    <span class="text-muted text-capitalize">July 28, 2019</span>
                                </article>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <article class="post-grid mb-5">
                                    <div class="post-thumb mb-4">
                                        <img src="{{ asset('assets/images/news/f7.jpg') }}" alt=""
                                            class="img-fluid w-100">
                                    </div>
                                    <span
                                        class="cat-name text-color font-sm font-extra text-uppercase letter-spacing">Travel</span>
                                    <h3 class="post-title mt-1"><a href="{{ route('blog_single') }}">The best soft
                                            chocolate chip cookies</a></h3>
                                    <span class="text-muted text-capitalize">October 02, 2019</span>
                                </article>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <article class="post-grid mb-5">
                                    <div class="post-thumb mb-4">
                                        <img src="{{ asset('assets/images/news/f8.jpg') }}" alt=""
                                            class="img-fluid w-100">
                                    </div>
                                    <span
                                        class="cat-name text-color font-sm font-extra text-uppercase letter-spacing">Travel</span>
                                    <h3 class="post-title mt-1"><a href="{{ route('blog_single') }}">How to Make the Best
                                            Baked Oatmeal</a></h3>
                                    <span class="text-muted text-capitalize">September 15, 2019</span>
                                </article>
                            </div>
                        </div>

                        <div class="pagination mt-5 pt-4">
                            <ul class="list-inline">
                                <li class="list-inline-item"><a href="#" class="active">1</a></li>
                                <li class="list-inline-item"><a href="#">2</a></li>
                                <li class="list-inline-item"><a href="#">3</a></li>
                                <li class="list-inline-item"><a href="#" class="prev-posts"><i
                                            class="ti-arrow-right"></i></a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                        @include('templete.layouts.sidebar')
                    </div>
                </div>
            </div>
        </section>
    @endsection

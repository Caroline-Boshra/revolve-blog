@extends('templete.layouts.master')

@section('content')
<section class="single-block-wrapper section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                <div class="row">
                    <div class="col-md-12">
                        <article class="post">
                            @include('templete.layouts.post-header')

                            <div class="post-img mb-4">
                                <a href="#"><img class="img-fluid" src="{{ asset('assets/images/fashion/bg-banner-2.jpg') }}" alt=""></a>
                            </div>

                            @include('templete.layouts.post-body')
                        </article>
                    </div>
                </div>

                @include('templete.layouts.post-extras')
            </div>

            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                @include('templete.layouts.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection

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

                            <div class="post-img position-relative mb-4">
                                <a href="#"><img class="img-fluid w-100" src="{{ asset('assets/images/fashion/b6.jpg') }}" alt=""></a>
                                <a href="https://www.youtube.com/watch?v=m2h8T1RGTag" class="play-btn popup-youtube"><i class="ti-control-play"></i></a>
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

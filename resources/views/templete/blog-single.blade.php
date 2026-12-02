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

                            <div class="post-audio mb-4">
                                <iframe width="100%" height="100%" scrolling="no" frameborder="no" allow="autoplay"
                                    src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/473475024&color=%23ff5500&auto_play=false&hide_related=false&show_comments=true&show_user=true&show_reposts=false&show_teaser=true&visual=true"></iframe>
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

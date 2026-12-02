@extends('templete.layouts.master')

@section('content')
<section class="single-block-wrapper section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                <div class="single-post">
                    @include('templete.layouts.post-header', ['featured' => 'assets/images/fashion/bg-banner.jpg'])
                    @include('templete.layouts.post-body')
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

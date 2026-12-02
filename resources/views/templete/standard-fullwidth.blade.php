@extends('templete.layouts.master')

@section('content')
<section class="single-block-wrapper section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12">
                <div class="single-post">
                    @include('templete.layouts.post-header', ['featured' => 'assets/images/fashion/bg-banner.jpg'])
                    @include('templete.layouts.post-body')
                </div>

                @include('templete.layouts.post-extras')
            </div>
        </div>
    </div>
</section>
@endsection

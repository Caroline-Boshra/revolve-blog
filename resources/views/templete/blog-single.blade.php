
@extends('templete.layouts.master')

@section('content')

<section class="single-block-wrapper section-padding">
    <div class="container">
        <div class="row">

            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">

                <div class="row">
                    <div class="col-md-12">

                        <article class="post">

                            @if ($post->image)
                                <div class="post-img mb-4">
                                    <img
                                        class="img-fluid"
                                        src="{{ asset($post->image) }}"
                                        alt="{{ $post->title }}"
                                    >
                                </div>
                            @endif

                            <h2 class="lg-title">
                                {{ $post->title }}
                            </h2>

                            <div class="post-meta mb-3">
                                {{ $post->created_at?->format('F d, Y') }}
                            </div>

                            <div class="post-content">
                                <p>{{ $post->content }}</p>
                            </div>

                        </article>

                    </div>
                </div>

                {{-- @include('templete.layouts.post-extras') --}}

            </div>

            {{-- <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                @include('templete.layouts.sidebar')
            </div> --}}

        </div>
    </div>
</section>

@endsection

@extends('templete.layouts.master')

@section('title', $post->title)

@section('content')

<section class="single-block-wrapper section-padding">
    <div class="container">
        <div class="row">

            <div class="col-lg-8 col-md-10 col-sm-12 mx-auto">

                <article class="post">

                    @if ($post->image)
                        <div class="post-img mb-4">
                            <img class="img-fluid w-100" src="{{ asset($post->image) }}" alt="{{ $post->title }}">
                        </div>
                    @endif

                    <div class="mb-2">
                        @foreach ($post->categories as $category)
                            <a href="{{ route('category.show', $category) }}"
                               class="cat-name text-color font-sm font-extra text-uppercase letter-spacing mr-2">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>

                    <h2 class="lg-title">{{ $post->title }}</h2>

                    <div class="post-meta mb-4 text-muted">
                        By {{ $post->user?->name }} · {{ $post->created_at?->format('F d, Y') }}
                    </div>

                    <div class="post-content">
                        <p>{{ $post->content }}</p>
                    </div>

                    <a href="{{ route('post') }}" class="mt-4 d-inline-block">
                        <i class="ti-arrow-left"></i> Back to all posts
                    </a>

                </article>

            </div>

        </div>
    </div>
</section>

@endsection
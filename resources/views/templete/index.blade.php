@extends('templete.layouts.master')

@section('title', 'Home')

@section('header')
    @include('templete.layouts.header-slider')
@endsection

@section('content')
@foreach ($posts as $post)
    <div class="col-lg-3 col-md-6">
        <article class="post-grid mb-5">
            @if ($post->image)
                <a class="post-thumb mb-4 d-block" href="{{ route('post.show', $post) }}">
                    <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="img-fluid w-100">
                </a>
            @endif

            @foreach ($post->categories as $category)
                <a href="{{ route('category.show', $category) }}"
                   class="cat-name text-color font-sm font-extra text-uppercase letter-spacing">{{ $category->name }}</a>
            @endforeach

            <h3 class="post-title mt-1">
                <a href="{{ route('post.show', $post) }}">{{ $post->title }}</a>
            </h3>
            <span class="text-muted text-capitalize">{{ $post->created_at?->format('F d, Y') }}</span>
        </article>
    </div>
@endforeach

        @include('templete.layouts.pagination', ['posts' => $posts])

@endsection

@section('footer')
    @include('templete.layouts.footer-subscribe')
@endsection

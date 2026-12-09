@extends('templete.layouts.master')

@section('title', $selectedCategory->name ?? 'All Categories')

@section('content')

<div class="breadcrumb-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 text-center">
                <h2 class="lg-title">{{ $selectedCategory->name ?? 'All Categories' }}</h2>
                <p class="text-muted mb-0">{{ $posts->total() }} posts</p>
            </div>
        </div>
    </div>
</div>

<section class="section-padding">
    <div class="container">

        <ul class="list-inline text-center mb-5">
            <li class="list-inline-item mx-2">
                <a href="{{ route('category') }}"
                   class="text-uppercase letter-spacing {{ $selectedCategory ? '' : 'text-color font-extra' }}">
                    All
                </a>
            </li>
            @foreach ($categories as $category)
                <li class="list-inline-item mx-2">
                    <a href="{{ route('category.show', $category) }}"
                       class="text-uppercase letter-spacing {{ $selectedCategory?->is($category) ? 'text-color font-extra' : '' }}">
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="row">
            @forelse ($posts as $post)
                <div class="col-lg-4 col-md-6">
                    <article class="post-grid mb-5">
                        @if ($post->image)
                            <a class="post-thumb mb-4 d-block" href="{{ route('post.show', $post) }}">
                                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}"
                                     class="img-fluid w-100" style="height: 240px; object-fit: cover;">
                            </a>
                        @endif

                        @foreach ($post->categories as $category)
                            <a href="{{ route('category.show', $category) }}"
                               class="cat-name text-color font-sm font-extra text-uppercase letter-spacing mr-2">
                                {{ $category->name }}
                            </a>
                        @endforeach

                        <h3 class="post-title mt-1">
                            <a href="{{ route('post.show', $post) }}">{{ $post->title }}</a>
                        </h3>

                        <p class="text-muted mb-2">{{ str($post->content)->limit(90) }}</p>

                        <span class="text-muted text-capitalize">
                            {{ $post->created_at?->format('F d, Y') }}
                        </span>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No posts in this category yet.</p>
                </div>
            @endforelse
        </div>

        <div class="m-auto">
            @include('templete.layouts.pagination', ['posts' => $posts])
        </div>

    </div>
</section>
@endsection
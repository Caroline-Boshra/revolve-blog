
@extends('templete.layouts.master')

@section('content')

<section class="single-block-wrapper section-padding">
    <div class="container">
        <div class="row">

            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">

                <h2 class="lg-title mb-4">All Posts</h2>

                @forelse ($posts as $post)

                    <article class="post mb-5">

                        @if ($post->image)
                            <div class="post-img mb-4">
                                <a href="{{ route('post.show', $post->id) }}">
                                    <img
                                        class="img-fluid"
                                        src="{{ asset($post->image) }}"
                                        alt="{{ $post->title }}"
                                    >
                                </a>
                            </div>
                        @endif

                        <h2 class="lg-title">
                            <a href="{{ route('post.show', $post->id) }}">
                                {{ $post->title }}
                            </a>
                        </h2>

                        <div class="post-meta mb-3">
                            {{ $post->created_at?->format('F d, Y') }}
                        </div>

                        <div class="post-content">
                            <p>{{ $post->content }}</p>
                        </div>

                    </article>

                @empty
                    <p>No posts found.</p>
                @endforelse


                @if ($posts->hasPages())

                    <div class="pagination mt-5 pt-4">
                        <ul class="list-inline">

                            @if ($posts->onFirstPage())
                                <li class="list-inline-item">
                                    <a href="#" class="prev-posts disabled">
                                        <i class="ti-arrow-left"></i>
                                    </a>
                                </li>
                            @else
                                <li class="list-inline-item">
                                    <a href="{{ $posts->previousPageUrl() }}" class="prev-posts">
                                        <i class="ti-arrow-left"></i>
                                    </a>
                                </li>
                            @endif

                            @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)

                                <li class="list-inline-item">
                                    <a href="{{ $url }}"
                                       class="{{ $posts->currentPage() == $page ? 'active' : '' }}">
                                        {{ $page }}
                                    </a>
                                </li>

                            @endforeach

                            @if ($posts->hasMorePages())
                                <li class="list-inline-item">
                                    <a href="{{ $posts->nextPageUrl() }}" class="prev-posts">
                                        <i class="ti-arrow-right"></i>
                                    </a>
                                </li>
                            @endif

                        </ul>
                    </div>

                @endif

            </div>

            {{-- <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                @include('templete.layouts.sidebar')
            </div> --}}

        </div>
    </div>
</section>

@endsection

@php
use App\Models\Category;
    $navCategories =Category::orderBy('name')->get();
@endphp


<li class="nav-item dropdown {{ $firstClass ?? '' }}">
    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Home</a>
    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
        <a class="dropdown-item" href="{{ route('home1') }}">Home 1</a>
        <a class="dropdown-item" href="{{ route('home2') }}">Home 2</a>
        <a class="dropdown-item" href="{{ route('home3') }}">Home 3</a>
        <a class="dropdown-item" href="{{ route('home4') }}">Home 4</a>
        <a class="dropdown-item" href="{{ route('home5') }}">Home 5</a>
        <a class="dropdown-item" href="{{ route('home6') }}">Home 6</a>
    </div>
</li>
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Blog Posts</a>
    <div class="dropdown-menu" aria-labelledby="navbarDropdown2">
        <a class="dropdown-item" href="{{ route('fullwidth') }}">Standard Fullwidth</a>
        <a class="dropdown-item" href="{{ route('left_sidebar') }}">Standard Left Sidebar</a>
        <a class="dropdown-item" href="{{ route('right_sidebar') }}">Standard Right Sidebar</a>
    </div>
</li>
<li class="nav-item"><a href="{{ route('about') }}" class="nav-link">About</a></li>
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown4" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Category</a>
    <div class="dropdown-menu" aria-labelledby="navbarDropdown4">
        <a class="dropdown-item" href="{{ route('category') }}">All Categories</a>

        @foreach ($navCategories as $cat)
            <a class="dropdown-item" href="{{ route('category.show', $cat) }}">{{ $cat->name }}</a>
        @endforeach
    </div>
</li>
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown3" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Post Formats</a>
    <div class="dropdown-menu" aria-labelledby="navbarDropdown3">
        <a class="dropdown-item" href="{{ route('video') }}">Video Formats</a>
        <a class="dropdown-item" href="{{ route('audio') }}">Audio Format</a>
        <a class="dropdown-item" href="{{ route('quote') }}">Quote Format</a>
        <a class="dropdown-item" href="{{ route('gallery') }}">Gallery Format</a>
        <a class="dropdown-item" href="{{ route('image') }}">Image Format</a>
    </div>
</li>
<li class="nav-item"><a href="{{ route('contact') }}" class="nav-link">Contact</a></li>

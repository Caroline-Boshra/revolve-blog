<header class="header-top bg-dark py-4">
    <div class="container">
        <nav class="navbar navbar-expand-lg navigation menu-white">
            <a class="navbar-brand" href="{{ route('home1') }}">
                <img src="{{ asset('assets/images/logo-w.png') }}" alt="" class="img-fluid">
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-collapse" aria-controls="navbar-collapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="ti-menu text-white"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="menu navbar-nav ml-auto">
                    @include('templete.layouts.nav-items')
                </ul>
                <div class="text-lg-right search ml-4">
                    <div class="search_toggle"><i class="ti-search text-white"></i></div>
                </div>
            </div>
        </nav>
    </div>
</header>

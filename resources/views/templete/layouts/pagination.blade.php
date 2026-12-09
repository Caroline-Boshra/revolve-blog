@if ($posts->hasPages())
    <div class="pagination mt-5 pt-4">
        <ul class="list-inline">

            <li class="list-inline-item">
                @if ($posts->onFirstPage())
                    <a href="#" class="prev-posts disabled"><i class="ti-arrow-left"></i></a>
                @else
                    <a href="{{ $posts->previousPageUrl() }}" class="prev-posts"><i class="ti-arrow-left"></i></a>
                @endif
            </li>

            @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                <li class="list-inline-item">
                    <a href="{{ $url }}" class="{{ $posts->currentPage() == $page ? 'active' : '' }}">{{ $page }}</a>
                </li>
            @endforeach

            @if ($posts->hasMorePages())
                <li class="list-inline-item">
                    <a href="{{ $posts->nextPageUrl() }}" class="prev-posts"><i class="ti-arrow-right"></i></a>
                </li>
            @endif

        </ul>
    </div>
@endif
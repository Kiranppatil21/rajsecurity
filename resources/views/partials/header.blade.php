<nav>
    <ul class="navbar-nav">
        @foreach($headerPages as $page)
            <li class="nav-item">
                <a class="nav-link" href="{{ route('page.show', $page->slug) }}">
                    {{ $page->title }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>

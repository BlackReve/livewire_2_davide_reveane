<nav class="navbar navbar-expand-lg bg-danger" data-bs-theme="dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bolder" href="{{ route('homepage') }}">ANIMEBLOG</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link @if (request()->routeIs('homepage')) active @endif" href="{{ route('homepage') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if (request()->routeIs('articles.index')) active @endif" href="{{ route('articles.index') }}">I nostri articoli</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if (request()->routeIs('articles.create')) active @endif" href="{{ route('articles.create') }}">Scrivi un articolo</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

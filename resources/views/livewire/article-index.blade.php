<div class="row justify-content-center">
    @if (session()->has('successMessage'))
        <div class="col-12 col-md-8">
            <div class="alert alert-success">{{ session('successMessage') }}</div>
        </div>
    @endif

    <div class="col-12 text-center mb-4">
        <a href="{{ route('articles.create') }}" class="btn btn-light">Aggiungi un articolo</a>
    </div>

    @forelse ($articles as $article)
        {{-- wire:key aiuta Livewire a capire quale card togliere dopo un'eliminazione --}}
        <div class="col-12 col-md-6 col-lg-3 d-flex" wire:key="article-{{ $article->id }}">
            <div class="card mb-3 w-100">
                @if ($article->img)
                    <img src="{{ asset('storage/' . $article->img) }}" class="card-img-top cardImg" alt="locandina di {{ $article->title }}">
                @else
                    <img src="https://picsum.photos/300/450" class="card-img-top cardImg" alt="nessuna locandina">
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $article->title }}</h5>
                    <h6 class="card-subtitle text-muted mb-2">{{ $article->studio }} - {{ $article->year }}</h6>
                    <p class="card-text">{{ Str::limit($article->body, 100) }}</p>
                    <div class="d-flex flex-wrap gap-2 mt-auto">
                        <a href="{{ route('articles.show', $article) }}" class="btn btn-primary">Leggi di più</a>
                        <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Modifica
                        </a>
                        <button class="btn btn-danger" wire:click="destroy({{ $article->id }})"
                            wire:confirm="Sei sicuro di voler eliminare '{{ $article->title }}'?">
                            <i class="bi bi-trash"></i> Elimina
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center">
            <p class="lead text-white">Non ci sono ancora articoli. Inserisci il primo!</p>
        </div>
    @endforelse
</div>

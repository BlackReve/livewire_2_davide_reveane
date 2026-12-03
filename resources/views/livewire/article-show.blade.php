<div class="card shadow p-4">
    <div class="row">
        <div class="col-12 col-md-5 mb-3 text-center">
            @if ($article->img)
                <img src="{{ asset('storage/' . $article->img) }}" class="img-fluid rounded" alt="locandina di {{ $article->title }}">
            @else
                <img src="https://picsum.photos/300/450" class="img-fluid rounded" alt="nessuna locandina">
            @endif
        </div>
        <div class="col-12 col-md-7">
            <h3>{{ $article->title }}</h3>
            <h5 class="text-muted">{{ $article->studio }} - {{ $article->year }}</h5>
            <p class="mt-3">{{ $article->body }}</p>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="{{ route('articles.index') }}" class="btn btn-secondary">Torna agli articoli</a>
                <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Modifica
                </a>
                <button class="btn btn-danger" wire:click="destroy"
                    wire:confirm="Sei sicuro di voler eliminare '{{ $article->title }}'?">
                    <i class="bi bi-trash"></i> Elimina
                </button>
            </div>
        </div>
    </div>
</div>

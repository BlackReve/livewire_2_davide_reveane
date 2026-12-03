<div class="card p-4 shadow">
    <form wire:submit="update">
        <div class="mb-3">
            <label for="title" class="form-label">Titolo:</label>
            <input type="text" id="title" class="form-control @error('title') is-invalid @enderror"
                wire:model.blur="title">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="studio" class="form-label">Studio di animazione:</label>
            <input type="text" id="studio" class="form-control @error('studio') is-invalid @enderror"
                wire:model.blur="studio">
            @error('studio') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="year" class="form-label">Anno di uscita:</label>
            <input type="number" id="year" class="form-control @error('year') is-invalid @enderror"
                wire:model.blur="year">
            @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- gestione della locandina: attuale, eliminazione e sostituzione --}}
        <div class="mb-3">
            <label class="form-label d-block">Locandina attuale:</label>
            @if (session()->has('imgMessage'))
                <div class="alert alert-warning py-1">{{ session('imgMessage') }}</div>
            @endif
            @if ($article->img)
                <img src="{{ asset('storage/' . $article->img) }}" class="img-thumbnail" style="max-width: 150px;"
                    alt="locandina di {{ $article->title }}">
                <button type="button" class="btn btn-sm btn-outline-danger ms-2" wire:click="deleteImg"
                    wire:confirm="Vuoi eliminare la locandina attuale?">
                    <i class="bi bi-trash"></i> Elimina locandina
                </button>
            @else
                <p class="text-muted small mb-0">Questo articolo non ha una locandina.</p>
            @endif
        </div>

        <div class="mb-3">
            <label for="newImg" class="form-label">
                {{ $article->img ? 'Sostituisci la locandina (facoltativo):' : 'Aggiungi una locandina (facoltativo):' }}
            </label>
            <input type="file" id="newImg" accept="image/*" class="form-control @error('newImg') is-invalid @enderror"
                wire:model="newImg">
            @error('newImg') <div class="invalid-feedback">{{ $message }}</div> @enderror

            <div wire:loading wire:target="newImg" class="text-muted small mt-1">Caricamento immagine...</div>

            @if ($newImg && ! $errors->has('newImg'))
                <div class="mt-2">
                    <img src="{{ $newImg->temporaryUrl() }}" class="img-thumbnail" style="max-width: 150px;" alt="anteprima">
                    <button type="button" class="btn btn-sm btn-outline-secondary ms-2" wire:click="removeNewImg">
                        <i class="bi bi-x-lg"></i> Annulla
                    </button>
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label for="body" class="form-label">Recensione:</label>
            <textarea id="body" rows="8" class="form-control @error('body') is-invalid @enderror"
                wire:model.blur="body"></textarea>
            @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-warning" wire:loading.attr="disabled">Salva le modifiche</button>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary">Annulla</a>
    </form>
</div>

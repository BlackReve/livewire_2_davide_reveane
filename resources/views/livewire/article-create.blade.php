<div class="card p-4 shadow">
    @if (session()->has('successMessage'))
        <div class="alert alert-success">
            {{ session('successMessage') }} — <a href="{{ route('articles.index') }}">vai agli articoli</a>
        </div>
    @endif

    {{-- wire:submit chiama il metodo store() del componente senza ricaricare la pagina --}}
    <form wire:submit="store">
        <div class="mb-3">
            <label for="title" class="form-label">Titolo:</label>
            {{-- .blur: il valore viene inviato (e validato) quando esco dal campo --}}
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

        <div class="mb-3">
            <label for="img" class="form-label">Locandina:</label>
            <input type="file" id="img" accept="image/*" class="form-control @error('img') is-invalid @enderror"
                wire:model="img">
            @error('img') <div class="invalid-feedback">{{ $message }}</div> @enderror

            <div wire:loading wire:target="img" class="text-muted small mt-1">Caricamento immagine...</div>

            {{-- anteprima dell'immagine prima di salvare l'articolo --}}
            @if ($img && ! $errors->has('img'))
                <div class="mt-2">
                    <img src="{{ $img->temporaryUrl() }}" class="img-thumbnail" style="max-width: 150px;" alt="anteprima">
                    <button type="button" class="btn btn-sm btn-outline-danger ms-2" wire:click="removeImg">
                        <i class="bi bi-x-lg"></i> Rimuovi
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

        <button type="submit" class="btn btn-danger" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="store">Inserisci il tuo articolo</span>
            <span wire:loading wire:target="store">Salvataggio...</span>
        </button>
    </form>
</div>

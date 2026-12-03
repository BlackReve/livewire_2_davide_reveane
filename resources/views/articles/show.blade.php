<x-layout>
    <div class="container-fluid articles py-5">
        <h2 class="display-5 text-white fw-bold text-center mb-4">Dettaglio dell'articolo</h2>
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                {{-- componente Livewire: dettaglio dell'articolo + eliminazione --}}
                <livewire:article-show :article="$article" />
            </div>
        </div>
    </div>
</x-layout>

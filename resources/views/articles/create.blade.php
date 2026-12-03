<x-layout>
    <div class="container-fluid articles py-5">
        <h2 class="display-5 text-white fw-bold text-center mb-4">Scrivi un articolo sul tuo anime preferito</h2>
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                {{-- componente Livewire: form di creazione --}}
                <livewire:article-create />
            </div>
        </div>
    </div>
</x-layout>

<x-layout>
    <div class="container-fluid articles py-5">
        <h2 class="display-5 text-white fw-bold text-center mb-4">Modifica l'articolo: {{ $article->title }}</h2>
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                {{-- passo l'articolo al componente Livewire, che lo riceve nel metodo mount() --}}
                <livewire:article-edit :article="$article" />
            </div>
        </div>
    </div>
</x-layout>

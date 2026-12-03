<?php

namespace App\Livewire;

use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class ArticleIndex extends Component
{
    /**
     * Destroy: elimina l'articolo dal database e la sua locandina dallo storage.
     */
    public function destroy($id)
    {
        // dal bottone arriva solo l'id: recupero l'articolo (404 se non esiste)
        $article = Article::findOrFail($id);

        // prima cancello il file dell'immagine, altrimenti resterebbe "orfano" nello storage
        if ($article->img) {
            Storage::disk('public')->delete($article->img);
        }

        $article->delete();

        session()->flash('successMessage', "Hai eliminato l'articolo \"{$article->title}\"");
    }

    /**
     * Index: render viene richiamato a ogni aggiornamento del componente,
     * quindi dopo un'eliminazione la lista si aggiorna da sola senza ricaricare la pagina.
     */
    public function render()
    {
        return view('livewire.article-index', [
            'articles' => Article::latest()->get(),
        ]);
    }
}

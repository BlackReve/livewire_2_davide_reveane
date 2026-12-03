<?php

namespace App\Livewire;

use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class ArticleShow extends Component
{
    // l'articolo da mostrare, passato dalla vista: <livewire:article-show :article="$article" />
    public Article $article;

    /**
     * Show: mount() riceve l'articolo di cui mostrare il dettaglio.
     */
    public function mount(Article $article)
    {
        $this->article = $article;
    }

    /**
     * Destroy dalla pagina di dettaglio: elimina immagine e articolo, poi torna alla lista.
     */
    public function destroy()
    {
        if ($this->article->img) {
            Storage::disk('public')->delete($this->article->img);
        }

        $title = $this->article->title;
        $this->article->delete();

        session()->flash('successMessage', "Hai eliminato l'articolo \"{$title}\"");

        return $this->redirectRoute('articles.index');
    }

    public function render()
    {
        return view('livewire.article-show');
    }
}

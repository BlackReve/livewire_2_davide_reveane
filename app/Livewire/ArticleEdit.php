<?php

namespace App\Livewire;

use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ArticleEdit extends Component
{
    use WithFileUploads;

    // l'articolo da modificare, passato dalla vista: <livewire:article-edit :article="$article" />
    public Article $article;

    public $title;

    public $studio;

    public $year;

    public $body;

    // nuova immagine scelta dall'utente (facoltativa)
    public $newImg;

    /**
     * Edit: mount() viene eseguito una sola volta, quando il componente nasce.
     * Qui recupero le informazioni dell'articolo e precompilo il form.
     */
    public function mount(Article $article)
    {
        $this->article = $article;
        $this->title = $article->title;
        $this->studio = $article->studio;
        $this->year = $article->year;
        $this->body = $article->body;
    }

    protected function rules()
    {
        return [
            'title' => 'required|min:2|max:100',
            'studio' => 'required|min:2|max:100',
            'year' => 'required|integer|min:1917|max:'.(date('Y') + 1),
            'body' => 'required|min:10',
            // in modifica l'immagine non è obbligatoria: se non la cambio resta quella vecchia
            'newImg' => 'nullable|image|max:2048',
        ];
    }

    protected function messages()
    {
        return [
            'title.required' => 'Il titolo è obbligatorio',
            'title.min' => 'Il titolo deve avere almeno :min caratteri',
            'title.max' => 'Il titolo può avere al massimo :max caratteri',
            'studio.required' => 'Lo studio di animazione è obbligatorio',
            'studio.min' => 'Lo studio deve avere almeno :min caratteri',
            'studio.max' => 'Lo studio può avere al massimo :max caratteri',
            'year.required' => "L'anno di uscita è obbligatorio",
            'year.integer' => "L'anno deve essere un numero",
            'year.min' => "L'anno deve essere almeno il :min",
            'year.max' => "L'anno non può superare il :max",
            'body.required' => 'La recensione è obbligatoria',
            'body.min' => 'La recensione deve avere almeno :min caratteri',
            'newImg.image' => 'Il file deve essere un\'immagine',
            'newImg.max' => "L'immagine non può superare i 2MB",
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    /**
     * Update: salva le modifiche dell'articolo nel database.
     */
    public function update()
    {
        $this->validate();

        $this->article->fill([
            'title' => $this->title,
            'studio' => $this->studio,
            'year' => $this->year,
            'body' => $this->body,
        ]);

        // se è stata scelta una nuova immagine cancello la vecchia e salvo la nuova
        if ($this->newImg) {
            if ($this->article->img) {
                Storage::disk('public')->delete($this->article->img);
            }
            $this->article->img = $this->newImg->store('images', 'public');
        }

        $this->article->save();

        session()->flash('successMessage', "Hai correttamente modificato l'articolo");

        return $this->redirectRoute('articles.index');
    }

    /**
     * Elimina l'immagine attuale dell'articolo (dal disco e dal database).
     */
    public function deleteImg()
    {
        if ($this->article->img) {
            Storage::disk('public')->delete($this->article->img);
            $this->article->update(['img' => null]);
        }

        session()->flash('imgMessage', 'Locandina eliminata');
    }

    /**
     * Annulla la scelta della nuova immagine (prima di salvare).
     */
    public function removeNewImg()
    {
        $this->reset('newImg');
    }

    public function render()
    {
        return view('livewire.article-edit');
    }
}

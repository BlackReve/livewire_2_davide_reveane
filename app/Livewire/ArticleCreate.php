<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithFileUploads;

class ArticleCreate extends Component
{
    // trait necessario per gestire l'upload di file con Livewire
    use WithFileUploads;

    // proprietà collegate ai campi del form con wire:model
    public $title = '';

    public $studio = '';

    public $year = '';

    public $body = '';

    // file caricato (finché non salvo è un file temporaneo di Livewire)
    public $img;

    /**
     * Regole di validazione dei campi del form.
     */
    protected function rules()
    {
        return [
            'title' => 'required|min:2|max:100',
            'studio' => 'required|min:2|max:100',
            'year' => 'required|integer|min:1917|max:'.(date('Y') + 1),
            'body' => 'required|min:10',
            'img' => 'required|image|max:2048',
        ];
    }

    /**
     * Messaggi di errore personalizzati in italiano.
     */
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
            'img.required' => 'La locandina è obbligatoria',
            'img.image' => 'Il file deve essere un\'immagine',
            'img.max' => "L'immagine non può superare i 2MB",
        ];
    }

    /**
     * Validazione in tempo reale: ogni volta che un campo cambia valido solo quel campo.
     */
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    /**
     * Store: salva il nuovo articolo nel database.
     */
    public function store()
    {
        // se qualcosa non va, validate() si ferma qui e mostra gli errori nel form
        $this->validate();

        Article::create([
            'title' => $this->title,
            'studio' => $this->studio,
            'year' => $this->year,
            'body' => $this->body,
            // sposto il file temporaneo in storage/app/public/images
            'img' => $this->img->store('images', 'public'),
        ]);

        // svuoto il form per poter inserire subito un altro articolo
        $this->reset();

        session()->flash('successMessage', 'Hai correttamente inserito il tuo articolo');
    }

    /**
     * Toglie l'immagine scelta prima di salvare.
     */
    public function removeImg()
    {
        $this->reset('img');
    }

    public function render()
    {
        return view('livewire.article-create');
    }
}

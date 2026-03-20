<?php

namespace App\View\Components\Superadmin\Kategori;

use App\Models\Kategori;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormKategori extends Component
{
    public $id, $nama_kategori, $deskripsi;
    public function __construct($id = null)
    {
        if ($id) {
            $kategori = Kategori::find($id);
            $this->id = $kategori->id;
            $this->nama_kategori = $kategori->nama_kategori;
            $this->deskripsi = $kategori->deskripsi;
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.superadmin.kategori.form-kategori');
    }
}

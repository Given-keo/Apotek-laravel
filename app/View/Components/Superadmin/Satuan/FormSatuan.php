<?php

namespace App\View\Components\Superadmin\Satuan;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormSatuan extends Component
{
    public $id;

    public function __construct($id = null)
    {
        $this->id = $id;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.superadmin.satuan.form-satuan');
    }
}

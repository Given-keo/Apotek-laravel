<?php

namespace App\View\Components\Superadmin\Product;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormProduct extends Component
{
    public $id;
    public $categories;
    public $units;

    public function __construct($id = null, $categories = [], $units = [])
    {
        $this->id = $id;
        $this->categories = $categories;
        $this->units = $units;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.superadmin.product.form-product');
    }
}

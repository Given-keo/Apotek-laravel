<?php

namespace App\View\Components\Superadmin\Customer;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormCustomer extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public $kode = null)
    {
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.superadmin.customer.form-customer');
    }
}

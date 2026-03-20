<?php

namespace App\View\Components\Superadmin\Users;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormUsers extends Component
{
    public $id;
    public $name;
    public $email;
    public $role;

    public function __construct($id = null, $name = null, $email = null, $role = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->role = $role;
    }

    public function render(): View|Closure|string
    {
        return view('components.superadmin.users.form-users');
    }
}

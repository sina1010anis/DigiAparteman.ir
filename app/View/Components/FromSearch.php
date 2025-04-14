<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FromSearch extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public $route, public $placeholder, public $name = 'search_globale')
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form-search');
    }
}

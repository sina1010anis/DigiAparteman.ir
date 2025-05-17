<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class titlePage extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public $title, public $desc, public $icon, public $url = null)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.title-page');
    }
}

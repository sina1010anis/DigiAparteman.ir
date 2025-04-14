<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProsFile extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public $prosId, public $lineId, public $textId)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.pros-file');
    }
}

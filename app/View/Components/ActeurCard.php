<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ActeurCard extends Component
{
    public $acteur;
    public $pivot;
    /**
     * Create a new component instance.
     */
    public function __construct($acteur, $pivot=null)
    {
        $this->acteur=$acteur;
        $this->pivot=$pivot;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.acteur-card');
    }
}

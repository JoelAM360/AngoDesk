<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormSuggestions extends Component
{
    public $end;
    public $title;
    public function __construct($title, $end = '')
    {
        $this->title = $title;
        $this->end = $end;
    }


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form-suggestions');
    }
}

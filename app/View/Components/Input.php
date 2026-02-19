<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Input extends Component
{
    public $name;
    public $required;
    public $label;
    public $class;

    /**
     * Cria uma nova instância do componente.
     */
    public function __construct($name, $label, $required = false, $class = '')
    {
        $this->name = $name;
        $this->label = $label;
        $this->required = $required;
        $this->class = $class;
    }

    /**
     * Renderizar a view do componente.
     */
    public function render(): View|Closure|string
    {
        return view('components.input');
    }
}

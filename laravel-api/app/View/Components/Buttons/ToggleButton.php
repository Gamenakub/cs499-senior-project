<?php

namespace App\View\Components\Buttons;

use Illuminate\View\Component;

class ToggleButton extends Component
{
    public bool $active;
    public string $url;
    public string $method;

    public function __construct(
        bool $active,
        string $url,
        string $method = 'PATCH'
    ) {
        $this->active = $active;
        $this->url = $url;
        $this->method = strtoupper($method);
    }

    public function render()
    {
        return view('components.buttons.toggle-button');
    }
}


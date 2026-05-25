<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * show this component
     */
    public function render(): View
    {
        return view('layouts.app');
    }
}

<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FlowBrand extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return <<<'HTML'
                <a href="/" wire:navigate>
                    <!-- Hidden when collapsed -->
                    <div {{ $attributes->class("hidden-when-collapsed h-[52px] pt-5 ms-1.5") }}>
                       <img src="/images/flow2.png" class="h-[37px] max-w-none" />
                    </div>

                    <!-- Display when collapsed -->
                    <div class="display-when-collapsed hidden h-[52px] pt-6 ms-4">
                        <img src="/images/flow.png" class="h-[30px]"  />
                    </div>
                </a>
            HTML;
    }
}

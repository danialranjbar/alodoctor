<?php

namespace App\View\Components\Common;

use Illuminate\View\Component;

class PageHeader extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
        public string $page,
        public string $title,
        public string $subtitle,
        public array $navigation,
        public string $background,
        public string $image = '',
        public string $cover = ''
    )
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.common.page-header');
    }
}

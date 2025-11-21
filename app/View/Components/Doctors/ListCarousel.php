<?php

namespace App\View\Components\Doctors;

use App\Models\User;
use Illuminate\View\Component;

class ListCarousel extends Component
{
    private $limit;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(int $limit)
    {
        $this->limit = $limit;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $doctors = User::GetDoctors()->limit($this->limit)->get();
        return view('components.doctors.list-carousel')->with('doctors', $doctors);
    }
}

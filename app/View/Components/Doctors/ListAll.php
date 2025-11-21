<?php

namespace App\View\Components\Doctors;

use App\Models\User;
use Illuminate\View\Component;

class ListAll extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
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
        $doctors = User::GetDoctors()->get();
        return view('components.doctors.list-all')->with('doctors', $doctors);
    }
}

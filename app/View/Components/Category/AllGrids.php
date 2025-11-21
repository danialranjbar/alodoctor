<?php

namespace App\View\Components\Category;

use App\Models\Category;
use Illuminate\View\Component;

class AllGrids extends Component
{
    /**
     * @var array $categories
     */
    public array $categories;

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
        $categories = Category::GetCategoriesForHomeGridModule();
        $categories_class = [
            'category-color1',
            'category-color2',
            'category-color3',
            'category-color4',

            'category-color3',
            'category-color1',
            'category-color4',
            'category-color2',
        ];
        foreach ($categories as $category){
            if(!$category instanceof Category){
                continue;
            }
            $this->categories[] = [
                'id' => $category->id,
                'name' => $category->name,
                'question_count' => $category->question_count,
                'picture' => $category->picture()->first()->getUrl(),
                'icon' => $category->icon()->first()->getUrl(),
                'class' => array_pop($categories_class),
            ];
        }
        return view('components.category.all-grids');
    }
}

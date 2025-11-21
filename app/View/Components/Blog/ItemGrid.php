<?php

namespace App\View\Components\Blog;

use App\Models\Post;
use Illuminate\View\Component;

class ItemGrid extends Component
{
    /**
     * @var int
     */
    private $limit;

    /**
     * @param int $limit
     */
    public function __construct(int $limit = 3)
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
        $posts = Post::GetList()->limit($this->limit)
            ->orderBy('id', 'desc')
            ->get();
        return view(
            'components.blog.item-grid',
            ['posts' => $posts]
        );

    }
}

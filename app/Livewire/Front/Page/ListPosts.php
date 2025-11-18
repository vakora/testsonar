<?php

namespace App\Livewire\Front\Page;

use App\Models\Post;
use App\Models\PostCategory;
use Livewire\Component;
use Livewire\WithPagination;

class ListPosts extends Component
{
    use WithPagination;

    public $categorySlug = null;
    public $category = null;
    public $pageTitle = 'وبلاگ';
    public $categories;

    public function mount($categorySlug = null)
    {
        $this->categorySlug = $categorySlug;

        $this->categories = PostCategory::withCount('posts')
            ->having('posts_count', '>', 0)
            ->orderBy('name')
            ->get();
        if ($categorySlug) {
            $this->category = PostCategory::where('slug', $categorySlug)->firstOrFail();
            $this->pageTitle = $this->category->name;
        }
    }

    public function render()
    {
        $query = Post::with(['category']);

        if ($this->categorySlug) {
            $query->whereHas('category', function ($query) {
                $query->where('slug', $this->categorySlug);
            });
        }

        $posts = $query->latest()->paginate(10);

        return view('livewire.front.page.list-posts', [
            'posts' => $posts,
            'category' => $this->category,
            'pageTitle' => $this->pageTitle
        ])->layout('components.layouts.page-app');
    }
}

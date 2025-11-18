<?php

namespace App\Livewire\Front\Page;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class SearchPosts extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Post::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        $posts = $query->with(['category'])
            ->latest()
            ->paginate(10);

        return view('livewire.front.page.search-posts', [
            'posts' => $posts,
            'search' => $this->search
        ])->layout('components.layouts.page-app');
    }
}

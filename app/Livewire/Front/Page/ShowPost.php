<?php

namespace App\Livewire\Front\Page;

use App\Models\Post;
use App\Models\PostCategory;
use Livewire\Component;

class ShowPost extends Component
{
    public Post $post;
    public $categories;

    public function mount($slug)
    {
        $this->post = Post::where('slug', $slug)
            ->with(['category', 'user'])
            ->firstOrFail();
        $this->categories = PostCategory::withCount('posts')
            ->having('posts_count', '>', 0)
            ->orderBy('name')
            ->get();
    }

    public function render()
    {
        // Get SEO data from the post relationship
        if ($this->post->seo) {
            // Set meta title - fall back to post title if SEO title not set
            $title = $this->post->seo->title ?: $this->post->title;

            // Set meta description
            $description = $this->post->seo->description;

            // Set canonical URL if available
            $canonical = $this->post->seo->canonical_url;

            // Share SEO data with the view
            view()->share('seo', [
                'title' => $title,
                'description' => $description,
                'canonical' => $canonical,
                'ogImage' => $this->post->feature_image, // Use post feature image for og:image
            ]);
        }

        return view('livewire.front.page.show-post', [
            'post' => $this->post,
        ])->layout('components.layouts.page-app');
    }
}

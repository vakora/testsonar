<?php

namespace App\Livewire\Front\Page;

use App\Models\Page;
use Livewire\Component;

class ShowPage extends Component
{
    public $page;
    public $slug;
    public $breadcrumbs = [];

    public function mount($slug)
    {
        $this->slug = $slug;
        $this->page = Page::where('slug', $slug)->firstOrFail();



        // Set up breadcrumbs
        $this->breadcrumbs = [
            ['title' => 'Home', 'url' => route('home')],
            ['title' => $this->page->title, 'url' => null]
        ];
    }

    public function render()
    {
        return view('livewire.front.page.show-page')
            ->layout('components.layouts.page-app');
    }
}

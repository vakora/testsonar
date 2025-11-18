<?php

namespace App\Livewire;

use Livewire\Component;
use Biostate\FilamentMenuBuilder\Models\Menu;

class HeaderMenu extends Component
{
    public $menuSlug = 'top-bar-menu'; // Default menu slug for the top bar
    public $menuItems = [];
    public $hasMenu = false;
    public function mount($slug = null)
    {
        // Allow overriding the default slug
        if ($slug) {
            $this->menuSlug = $slug;
        }

        $this->loadMenu();
    }
    protected function loadMenu()
    {
        $menu = Menu::where('slug', $this->menuSlug)->first();
        if ($menu && $menu->items) {
            $this->menuItems = $menu->items->whereNull('parent_id')->values();
            $this->hasMenu = count($this->menuItems) > 0;
        }
    }

    public function render()
    {
        return view('livewire.front.page.header-menu');
    }
}

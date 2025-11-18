<?php

namespace App\Livewire;

use Biostate\FilamentMenuBuilder\Facades\FilamentMenuBuilder;
use Biostate\FilamentMenuBuilder\Models\Menu;
use Illuminate\View\Component;

class MainMenu extends Component
{
    public $menuItems;

    public function __construct($slug = 'main-menu')
    {
        $menu = Menu::where('slug', $slug)->first();

        // Get the menu items using the nested set structure
        if ($menu) {
            // This retrieves all items ordered by their left value (nested set pattern)
            // This automatically maintains the hierarchy in the proper order
            $this->menuItems = $menu->items()
                ->defaultOrder() // This uses the _lft field for ordering
                ->get()
                ->toTree(); // Convert flat items to a nested collection
        } else {
            $this->menuItems = collect();
        }
    }

    public function render()
    {
        return view('components.main-menu');
    }
}

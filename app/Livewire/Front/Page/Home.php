<?php

namespace App\Livewire\Front\Page;

use App\Facades\Settings;
use App\Models\ProductGroup;
use Livewire\Component;

class Home extends Component
{
    public $productGroups = [];
    public function mount(): void
    {

        $this->productGroups = ProductGroup::whereNull('parent_id')->get();
    }
    public function render()
    {


        return view('livewire.front.page.home');
    }
}

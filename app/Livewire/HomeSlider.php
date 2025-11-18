<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Setting;

class HomeSlider extends Component
{
    public array $sliders = [];

    public function mount()
    {
        $this->loadSliders();
    }

    protected function loadSliders()
    {
        $sliderData = Setting::get('home_sliders', '[]');

        // If the data is a JSON string, decode it
        if (is_string($sliderData)) {
            $sliderData = json_decode($sliderData, true);
        }

        // Filter out inactive sliders
        if (is_array($sliderData)) {
            $this->sliders = collect($sliderData)
                ->filter(fn($slider) => $slider['active'] ?? true)
                ->toArray();
        }
    }

    public function render()
    {
        return view('livewire.front.page.home-slider');
    }
}

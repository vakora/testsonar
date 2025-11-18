<?php

namespace App\Livewire\Front\Page;

use App\Models\Page;
use Livewire\Component;

class ContactPage extends Component
{
    public $pageTitle = 'تماس با ما';



    public function render()
    {


        return view('livewire.front.page.contact-page')
            ->layout('components.layouts.page-app', ['title' => $this->pageTitle]);
    }
}

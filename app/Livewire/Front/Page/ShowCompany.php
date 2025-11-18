<?php

namespace App\Livewire\Front\Page;

use App\Models\Company;
use App\Models\Conference;
use App\Models\ProductGroup;
use App\Models\State;
use Livewire\Component;

class ShowCompany extends Component
{
    public $company;
    public $productGroups;
    public $states;
    public $conferences;
    public $relatedCompanies;
    public $slug;
    public $title;
    public $loading;

    public function mount($slug)
    {
        $this->slug = $slug;
        $this->loading = false;
        $this->loadCompany();
        $this->loadRelatedData();
    }

    public function loadCompany()
    {

        $this->title = __('company.fields.list_companies');
        // Get company with eager loaded relationships including sliders
        $this->company = Company::with([
            'user',
            'state',
            'productGroup',
            'conference',
            'sliders' // Load the company sliders
        ])->where('slug', $this->slug)->firstOrFail();
    }

    public function loadRelatedData()
    {
        // Get product groups for sidebar filter
        $this->productGroups = ProductGroup::all();

        // Get states for sidebar filter
        $this->states = State::all();

        // Get active conferences
        $this->conferences = Conference::where('is_active', true)->get();

        // Get related companies from the same product group
        $this->relatedCompanies = Company::where('product_group_id', $this->company->product_group_id)
            ->where('id', '!=', $this->company->id)
            ->limit(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.front.page.show-company')
            ->layout('components.layouts.page-app');
    }
}

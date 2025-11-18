<?php

namespace App\Livewire\Front\Page;

use App\Models\Company;
use App\Models\ProductGroup;
use App\Models\State;
use Livewire\Component;
use Livewire\WithPagination;

class ShowCompanies extends Component
{
    use WithPagination;

    // URL Parameter
    public $slug = null;
    public $title = '';

    // Filter Properties
    public $searchTerm = '';
    public $selectedProductGroup = '';
    public $selectedCity = '';
    public $productionCapacity = '';
    public $productionType = '';
    public $group = null;


    // Pagination & Sorting
    public $perPage = 12;
    public $sortField = 'company_name';
    public $sortDirection = 'asc';


    protected $queryString = [
        'searchTerm' => ['except' => ''],
        'selectedProductGroup' => ['except' => ''],
        'selectedCity' => ['except' => ''],
        'productionCapacity' => ['except' => ''],
        'productionType' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function getPaginationSummary()
    {
        $paginator = $this->companies;

        if (!$paginator) {
            return [
                'from' => 0,
                'to' => 0,
                'total' => 0
            ];
        }

        return [
            'from' => $paginator->firstItem() ?? 0,
            'to' => $paginator->lastItem() ?? 0,
            'total' => $paginator->total()
        ];
    }


    public function mount($slug = null)
    {
        $this->slug = $slug;
        $this->title = __('company.fields.list_companies');

        if ($this->slug) {
            $this->group = ProductGroup::where('slug', $this->slug)->first();
            $this->selectedProductGroup = $this->slug;

            if (!$this->group) {
                abort(404);
            }
        }
    }

    public function updatedSearchTerm()
    {
        $this->resetPage();
    }

    public function updatedSelectedProductGroup()
    {
        $this->resetPage();
    }

    public function updatedSelectedCity()
    {
        $this->resetPage();
    }

    public function updatedProductionCapacity()
    {
        $this->resetPage();
    }

    public function updatedProductionType()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->searchTerm = '';
        $this->selectedProductGroup = $this->slug ?: '';
        $this->selectedCity = '';
        $this->productionCapacity = '';
        $this->productionType = '';
        $this->resetPage();
    }



    public function render()
    {
        $query = Company::query()
            ->when($this->searchTerm, function ($q) {
                $q->where('company_name', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('brand_name', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('goods_name', 'like', '%' . $this->searchTerm . '%');
            })
            ->when($this->selectedProductGroup, function ($q) {
                $q->where('product_group_id', function ($subquery) {
                    $subquery->select('id')
                        ->from('product_groups')
                        ->where('slug', $this->selectedProductGroup);
                });
            })
            ->when($this->selectedCity, function ($q) {
                $q->whereHas('state', function ($query) {
                    $query->where('id', $this->selectedCity);
                });
            })
            ->when($this->productionCapacity, function ($q) {
                // Assuming production capacity is stored as a numeric field
                $q->where('nominal_production_capacity', '>=', $this->productionCapacity);
            })
            ->when($this->productionType, function ($q) {
                // Add logic based on your production type field
                // This is a placeholder and should be adjusted based on your data model
                $q->where('distribution_type', $this->productionType);
            })
            ->orderBy($this->sortField, $this->sortDirection);

        $companies = $query->paginate($this->perPage);




        // Get all product groups for filter dropdown
        $productGroups = ProductGroup::orderBy('name')->get();

        // Get all states/cities for filter dropdown
        $states = State::orderBy('name')->get();

        return view('livewire.front.page.show-companies', [
            'companies' => $companies,
            'productGroups' => $productGroups,
            'states' => $states,
            'companies' => $companies,
        ])
            ->layout('components.layouts.page-app');
    }
}

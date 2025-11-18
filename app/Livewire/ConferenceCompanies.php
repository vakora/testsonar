<?php

namespace App\Livewire;

use App\Models\Company;
use App\Models\Conference;
use Livewire\Component;

class ConferenceCompanies extends Component
{
    public $conferences = [];
    public $activeConferenceId = null;
    public $featuredCompanies = [];

    public function mount()
    {
        // Get active conferences
        $this->conferences = Conference::orderBy('created_at', 'asc')
            ->take(5) // Limit to 5 conferences for tabs
            ->get();

        if ($this->conferences->count() > 0) {
            // Find the first active conference
            $activeConference = $this->conferences->firstWhere('is_active', true);


            // If found, set it as the active conference
            if ($activeConference) {
                $this->activeConferenceId = $activeConference->id;
            } else {
                // Fallback to first conference in the collection if somehow none are active
                // (this should not happen as we already filtered for is_active=true above)
                $this->activeConferenceId = $this->conferences->first()->id;
            }

            $this->loadCompanies($this->activeConferenceId);
        }
    }

    public function loadCompanies($conferenceId)
    {
        $this->activeConferenceId = $conferenceId;

        // Get featured companies for this conference using the one-to-many relationship
        $this->featuredCompanies = Company::where('conference_id', $conferenceId)
            ->with(['productGroup'])
            ->take(6) // Limit to 6 companies per tab
            ->get();
    }

    public function render()
    {
        return view('livewire.front.page.conference-companies');
    }
}

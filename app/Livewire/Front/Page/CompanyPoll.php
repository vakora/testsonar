<?php

namespace App\Livewire\Front\Page;

use App\Models\Company;
use App\Models\Poll;
use App\Models\PollQuestion;
use App\Models\PollResponse;
use App\Models\Conference;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CompanyPoll extends Component
{
    public Company $company;
    public $poll;
    public $questions = [];
    public $responses = [];
    public $hasParticipated = false;
    public $showSuccessMessage = false;
    public $errorMessage = '';
    public $loading = false;
    public $successMessageTimer = null;

    protected $rules = [
        'responses.*' => 'required|integer|min:1|max:10',
    ];

    protected $messages = [
        'responses.*.required' => 'لطفاً به همه سوالات پاسخ دهید.',
        'responses.*.integer' => 'امتیاز باید عددی باشد.',
        'responses.*.min' => 'حداقل امتیاز 1 است.',
        'responses.*.max' => 'حداکثر امتیاز 10 است.',
    ];

    protected $listeners = [
        'autoHideSuccess' => 'closeSuccessMessage'
    ];

    public function mount(Company $company)
    {
        $this->company = $company;
        $this->loadPoll();
        $this->checkParticipation();
    }

    public function closeSuccessMessage()
    {
        $this->showSuccessMessage = false;

        // Clear any existing timer
        if ($this->successMessageTimer) {
            $this->successMessageTimer = null;
        }
    }

    public function showSuccessWithAutoHide()
    {
        $this->showSuccessMessage = true;

        // Auto-hide after 8 seconds using JavaScript
        $this->dispatch('startSuccessTimer');
    }

    public function loadPoll()
    {
        // Find active poll for this company's product group
        $this->poll = Poll::with(['questions', 'conference'])
            ->where('product_group_id', $this->company->product_group_id)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->where('start_at', '<=', now())
                    ->orWhereNull('start_at');
            })
            ->where(function ($query) {
                $query->where('end_at', '>=', now())
                    ->orWhereNull('end_at');
            })
            ->first();

        if ($this->poll) {
            // Check if conference is public (if poll belongs to a conference)
            if ($this->poll->conference_id) {
                $conference = Conference::find($this->poll->conference_id);
                if (!$conference || !$conference->is_public) {
                    $this->poll = null;
                    return;
                }
            }

            $this->questions = $this->poll->questions()->orderBy('order')->get();

            // Initialize responses array
            foreach ($this->questions as $question) {
                $this->responses[$question->id] = '';
            }
        }
    }

    public function checkParticipation()
    {
        if (!$this->poll || !Auth::check()) {
            return;
        }

        $user = Auth::user();

        // Check if user has already participated based on responsed_by
        $this->hasParticipated = PollResponse::where('poll_id', $this->poll->id)
            ->where('company_id', $this->company->id)
            ->where('responsed_by', $user->id)
            ->exists();

        // Also check by nationalId if different users might have same nationalId
        if (!$this->hasParticipated && $user->nationalId) {
            $this->hasParticipated = PollResponse::where('poll_id', $this->poll->id)
                ->where('company_id', $this->company->id)
                ->whereHas('user', function ($query) use ($user) {
                    $query->where('nationalId', $user->nationalId);
                })
                ->exists();
        }
    }

    public function submitPoll()
    {
        if (!Auth::check()) {
            $this->errorMessage = 'برای شرکت در نظرسنجی باید وارد شوید.';
            return;
        }

        if (!$this->poll) {
            $this->errorMessage = 'نظرسنجی یافت نشد.';
            return;
        }

        if ($this->hasParticipated) {
            $this->errorMessage = 'شما قبلاً در این نظرسنجی شرکت کرده‌اید.';
            return;
        }

        $this->loading = true;
        $this->errorMessage = '';

        try {
            $this->validate();

            DB::transaction(function () {
                $user = Auth::user();

                // Double-check participation to prevent race conditions
                $existingResponse = PollResponse::where('poll_id', $this->poll->id)
                    ->where('company_id', $this->company->id)
                    ->where('responsed_by', $user->id)
                    ->first();

                if ($existingResponse) {
                    throw new \Exception('شما قبلاً در این نظرسنجی شرکت کرده‌اید.');
                }

                // Prepare answered data in the simplified JSON format
                $answeredData = [];
                $totalScore = 0;
                $questionCount = 0;

                foreach ($this->responses as $questionId => $score) {
                    if (!empty($score)) {
                        $answeredData[(string)$questionId] = [
                            'score' => (int)$score
                        ];
                        $totalScore += (int)$score;
                        $questionCount++;
                    }
                }

                // Calculate average score
                $averageScore = $questionCount > 0 ? round($totalScore / $questionCount, 1) : 0;

                // Create single poll response record with JSON answers
                PollResponse::create([
                    'poll_id' => $this->poll->id,
                    'company_id' => $this->company->id,
                    'responsed_by' => $user->id,
                    'user_phone' => $user->phone ?? null,
                    'answered' => $answeredData, // JSON field with simplified format
                    'score' => $averageScore,
                    'response_date' => now(),
                    'ip_address' => request()->ip(),
                    'response_type' => 'public',
                    'completed_at' => now(),
                ]);

                // Update company poll statistics if needed
                $this->updateCompanyPollStats();
            });

            $this->hasParticipated = true;
            $this->loading = false;

            // Show success message with auto-hide
            $this->showSuccessWithAutoHide();

            // Reset form
            $this->responses = [];

            // Dispatch browser event for additional effects
            $this->dispatch('pollSubmitted', [
                'company' => $this->company->name,
                'poll' => $this->poll->title
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->loading = false;
            // Validation errors will be shown automatically
        } catch (\Exception $e) {
            $this->loading = false;
            $this->errorMessage = $e->getMessage();
        }
    }

    private function updateCompanyPollStats()
    {
        // Calculate updated statistics for the company in this poll
        $responses = PollResponse::where('poll_id', $this->poll->id)
            ->where('company_id', $this->company->id)
            ->get();

        if ($responses->count() > 0) {
            $averageScore = $responses->avg('score');
            $totalResponses = $responses->count();

            // You can update company statistics here if needed
            // For example, update a company_poll_stats table
        }
    }

    public function resetForm()
    {
        $this->responses = [];
        $this->errorMessage = '';

        // Re-initialize responses array
        if ($this->questions) {
            foreach ($this->questions as $question) {
                $this->responses[$question->id] = '';
            }
        }
    }

    public function refreshPoll()
    {
        $this->loadPoll();
        $this->checkParticipation();
        $this->resetForm();
    }

    public function render()
    {
        return view('livewire.front.page.company-poll');
    }
}

<?php

namespace App\Livewire;

use App\Models\AwardIndicator;
use App\Models\AwardQuestion;
use App\Models\AwardQuestionOption;
use App\Models\Company;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Illuminate\Support\Collection;
use Livewire\Component;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AwardIndicatorForm extends Component implements HasForms
{
    use InteractsWithForms;

    public ?Company $company = null;
    public $companyId;
    public Collection $indicators;
    public $formData = [];
    public $notes = [];

    public function mount($companyId)
    {
        $this->companyId = $companyId;
        $this->company = Company::findOrFail($companyId);
        $this->loadIndicators();
        $this->loadExistingAnswers();
    }

    // Add this form method required by HasForms interface
    public function form(Form $form): Form
    {
        return $form;
    }

    protected function loadIndicators()
    {
        // Check if the relationship table exists
        if (!Schema::hasTable('award_indicator_product_group')) {
            // If table doesn't exist, get all indicators
            $this->indicators = AwardIndicator::with(['questions.options'])->get();
            return;
        }

        // If table exists, get indicators related to product groups
        $productGroupId = $this->company->product_group_id;

        if (!$productGroupId) {
            // If no product group assigned, get all indicators
            $this->indicators = AwardIndicator::with(['questions.options'])->get();
            return;
        }

        // Get indicators by product group
        $this->indicators = AwardIndicator::whereHas('productGroups', function ($query) use ($productGroupId) {
            $query->where('product_groups.id', $productGroupId);
        })->with(['questions.options'])->get();

        // Fallback: if no indicators found by product group, get all
        if ($this->indicators->isEmpty()) {
            $this->indicators = AwardIndicator::with(['questions.options'])->get();
        }
    }

    public function removeIndicator($indicatorId)
    {
        try {
            // Get the company and detach the indicator
            $this->company->awardIndicators()->detach($indicatorId);

            // Remove answers related to this indicator's questions
            foreach ($this->indicators as $indicator) {
                if ($indicator->id == $indicatorId) {
                    foreach ($indicator->questions as $question) {
                        $fieldName = "question_{$question->id}";
                        if (isset($this->formData[$fieldName])) {
                            unset($this->formData[$fieldName]);
                        }
                    }
                    break;
                }
            }

            // Remove notes for this indicator
            if (isset($this->notes[$indicatorId])) {
                unset($this->notes[$indicatorId]);
            }

            $this->dispatch('notify', [
                'message' => 'شاخص با موفقیت حذف شد',
                'type' => 'success',
            ]);

            // Reload indicators to refresh the list
            $this->loadIndicators();

            Log::info('Removed indicator ' . $indicatorId . ' for company ' . $this->companyId);
        } catch (\Exception $e) {
            Log::error('Error removing indicator: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            $this->dispatch('notify', [
                'message' => 'خطا در حذف شاخص: ' . $e->getMessage(),
                'type' => 'error',
            ]);
        }
    }
    protected function loadExistingAnswers()
    {
        // Initialize with empty collection if the table doesn't exist
        if (!Schema::hasTable('company_award_indicator')) {
            return;
        }

        // Get existing answers from the pivot table
        try {
            $existingAnswers = $this->company->awardIndicators()
                ->with('questions.options')
                ->get();

            foreach ($existingAnswers as $indicator) {
                $pivotData = $indicator->pivot;

                // Load notes
                $this->notes[$indicator->id] = $pivotData->notes ?? '';

                // Load answers if they exist
                if (!empty($pivotData->question_answers)) {
                    $answers = json_decode($pivotData->question_answers, true);
                    if (is_array($answers)) {
                        foreach ($answers as $questionId => $optionId) {
                            $this->formData["question_{$questionId}"] = $optionId;
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            // Log the error but continue
            Log::error('Error loading existing award indicator answers: ' . $e->getMessage());
        }
    }

    public function saveAnswers($indicatorId)
    {
        // Check if the table exists before trying to save
        if (!Schema::hasTable('company_award_indicator')) {
            $this->dispatch('notify', [
                'message' => 'The award indicators tables have not been created yet. Please run the migrations first.',
                'status' => 'error',
            ]);
            return;
        }

        $indicator = AwardIndicator::findOrFail($indicatorId);
        $answers = [];
        $totalScore = 0;

        // Collect answers for this indicator
        foreach ($indicator->questions as $question) {
            $fieldName = "question_{$question->id}";

            if (isset($this->formData[$fieldName])) {
                $optionId = $this->formData[$fieldName];
                $answers[$question->id] = $optionId;

                // Calculate score
                $option = AwardQuestionOption::find($optionId);
                if ($option) {
                    $totalScore += $option->score;
                }
            }
        }

        // Save to pivot table
        $company = Company::findOrFail($this->companyId);
        $company->awardIndicators()->syncWithoutDetaching([
            $indicatorId => [
                'question_answers' => json_encode($answers),
                'total_score' => $totalScore,
                'completed_at' => now(),
                'notes' => $this->notes[$indicatorId] ?? null,
            ]
        ]);

        $this->dispatch('notify', [
            'message' => 'Answers saved successfully!',
            'status' => 'success',
        ]);
    }

    public function saveAllAnswers()
    {
        // Check if the table exists before trying to save
        if (!Schema::hasTable('company_award_indicator')) {
            $this->dispatch('notify', [
                'message' => 'The award indicators tables have not been created yet. Please run the migrations first.',
                'status' => 'error',
            ]);
            return;
        }

        foreach ($this->indicators as $indicator) {
            $this->saveAnswers($indicator->id);
        }

        $this->dispatch('notify', [
            'message' => 'All answers saved successfully!',
            'status' => 'success',
        ]);
    }

    public function render()
    {
        return view('livewire.award-indicator-form');
    }
}

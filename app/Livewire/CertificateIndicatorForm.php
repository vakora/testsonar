<?php

namespace App\Livewire;

use App\Models\CertificateIndicator;
use App\Models\CertificateQuestion;
use App\Models\CertificateQuestionOption;
use App\Models\Company;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class CertificateIndicatorForm extends Component
{
    public $companyId;
    public array $indicators = [];
    public array $answers = [];
    public array $notes = [];

    public function mount($company)
    {
        // If $company is the actual model instance
        if ($company instanceof Company) {
            $this->companyId = $company->id;
        }
        // If $company is just an ID
        else if (is_numeric($company)) {
            $this->companyId = $company;
        }
        // Handle unexpected cases
        else {
            throw new \Exception("Invalid company parameter passed to CertificateIndicatorForm");
        }

        $this->loadIndicators();
        $this->loadExistingAnswers();
    }

    protected function getCompany()
    {
        return Company::findOrFail($this->companyId);
    }

    protected function loadIndicators()
    {
        try {
            // Log the start of loading indicators for debugging
            Log::info('Loading indicators for company ID: ' . $this->companyId);

            // Get all certificate indicators with their questions and options
            $certificateIndicators = CertificateIndicator::with(['questions.options'])->get();

            Log::info('Found ' . $certificateIndicators->count() . ' indicators');

            $this->indicators = [];

            foreach ($certificateIndicators as $indicator) {
                $questions = [];

                foreach ($indicator->questions as $question) {
                    $options = [];

                    foreach ($question->options as $option) {
                        $options[] = [
                            'id' => $option->id,
                            'title' => $option->title ?? $option->option_text ?? 'No Title', // Try both possible field names
                            'score' => $option->score ?? 0,
                        ];
                    }

                    $questions[] = [
                        'id' => $question->id,
                        'title' => $question->title ?? $question->question_text ?? 'No Title', // Try both possible field names
                        'max_score' => $question->max_score ?? 0,
                        'options' => $options,
                    ];
                }

                $this->indicators[] = [
                    'id' => $indicator->id,
                    'title' => $indicator->title ?? $indicator->name ?? 'No Title', // Try both possible field names
                    'description' => $indicator->description ?? '',
                    'questions' => $questions,
                ];
            }

            // Log the structured data for debugging
            Log::info('Structured indicators data: ', ['count' => count($this->indicators)]);
        } catch (\Exception $e) {
            Log::error('Error loading indicators: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            $this->indicators = [];
        }
    }

    protected function loadExistingAnswers()
    {
        try {
            $company = $this->getCompany();
            $companyIndicators = $company->certificateIndicators ?? collect();

            Log::info('Loading existing answers for company ID: ' . $this->companyId);
            Log::info('Found ' . $companyIndicators->count() . ' answered indicators');

            foreach ($companyIndicators as $indicator) {
                $this->notes[$indicator->id] = $indicator->pivot->notes ?? '';

                $questionAnswers = json_decode($indicator->pivot->question_answers ?? '{}', true);

                foreach ($questionAnswers as $questionId => $optionId) {
                    $this->answers[$questionId] = $optionId;
                }
            }

            Log::info('Loaded answers count: ' . count($this->answers));
            Log::info('Loaded notes count: ' . count($this->notes));
        } catch (\Exception $e) {
            Log::error('Error loading existing answers: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            $this->answers = [];
            $this->notes = [];
        }
    }

    public function saveIndicator($indicatorId)
    {
        try {
            $indicator = CertificateIndicator::find($indicatorId);
            $company = $this->getCompany();

            if (!$indicator) {
                return;
            }

            $questionAnswers = [];
            $totalScore = 0;

            foreach ($indicator->questions as $question) {
                if (isset($this->answers[$question->id])) {
                    $optionId = $this->answers[$question->id];
                    $option = CertificateQuestionOption::find($optionId);

                    if ($option) {
                        $questionAnswers[$question->id] = $optionId;
                        $totalScore += $option->score;
                    }
                }
            }

            $company->certificateIndicators()->syncWithoutDetaching([
                $indicatorId => [
                    'total_score' => $totalScore,
                    'question_answers' => json_encode($questionAnswers),
                    'notes' => $this->notes[$indicatorId] ?? '',
                ]
            ]);

            $this->dispatch('notify', [
                'message' => 'شاخص با موفقیت ذخیره شد',
                'type' => 'success',
            ]);

            Log::info('Saved indicator ' . $indicatorId . ' for company ' . $this->companyId);
        } catch (\Exception $e) {
            Log::error('Error saving indicator: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            $this->dispatch('notify', [
                'message' => 'خطا در ذخیره شاخص: ' . $e->getMessage(),
                'type' => 'error',
            ]);
        }
    }

    public function saveAllIndicators()
    {
        try {
            foreach ($this->indicators as $indicator) {
                $this->saveIndicator($indicator['id']);
            }

            $this->dispatch('notify', [
                'message' => 'تمام شاخص ها با موفقیت ذخیره شدند',
                'type' => 'success',
            ]);

            Log::info('Saved all indicators for company ' . $this->companyId);
        } catch (\Exception $e) {
            Log::error('Error saving all indicators: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            $this->dispatch('notify', [
                'message' => 'خطا در ذخیره شاخص ها: ' . $e->getMessage(),
                'type' => 'error',
            ]);
        }
    }

    public function removeIndicator($indicatorId)
    {
        try {
            $company = $this->getCompany();
            $company->certificateIndicators()->detach($indicatorId);

            // Remove answers related to this indicator's questions
            foreach ($this->indicators as $indicator) {
                if ($indicator['id'] == $indicatorId) {
                    foreach ($indicator['questions'] as $question) {
                        unset($this->answers[$question['id']]);
                    }
                    break;
                }
            }

            // Remove notes for this indicator
            unset($this->notes[$indicatorId]);

            $this->dispatch('notify', [
                'message' => 'شاخص با موفقیت حذف شد',
                'type' => 'success',
            ]);

            Log::info('Removed indicator ' . $indicatorId . ' for company ' . $this->companyId);
        } catch (\Exception $e) {
            Log::error('Error removing indicator: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            $this->dispatch('notify', [
                'message' => 'خطا در حذف شاخص: ' . $e->getMessage(),
                'type' => 'error',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.certificate-indicator-form', [
            'company' => $this->getCompany()
        ]);
    }
}

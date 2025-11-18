<?php

namespace App\Filament\Resources\CompanyResource\Pages;

use App\Filament\Resources\CompanyResource;
use App\Models\Company;
use App\Models\CompanyEvaluationSetting;
use App\Models\CompanyEvaluationResponse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Resources\Pages\Page;
use Filament\Actions;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CompanyEvaluation extends Page implements Forms\Contracts\HasForms
{
    use InteractsWithFormActions;
    use Forms\Concerns\InteractsWithForms;

    protected static string $resource = CompanyResource::class;

    protected static string $view = 'filament.resources.company-resource.pages.company-evaluation';

    public Company $record;

    public ?array $data = [];

    public function mount(Company $record): void
    {
        $this->record = $record;

        // Check if user can access this page
        if (!Auth::user()->isBrokerUser()) {
            abort(403, 'شما مجوز دسترسی به این صفحه را ندارید.');
        }

        // Load existing responses
        $this->loadExistingResponses();
        $this->form->fill($this->data);
    }

    protected function loadExistingResponses(): void
    {
        $responses = CompanyEvaluationResponse::where('company_id', $this->record->id)
            ->where('submitted_by', Auth::id())
            ->get()
            ->keyBy('evaluation_setting_id');

        $this->data = [];
        foreach ($responses as $settingId => $response) {
            $this->data["evaluation_{$settingId}"] = $response->file_path;
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema($this->getEvaluationFormSchema())
            ->statePath('data');
    }

    protected function getEvaluationFormSchema(): array
    {
        $evaluationSettings = CompanyEvaluationSetting::active()->ordered()->get();

        if ($evaluationSettings->isEmpty()) {
            return [
                Forms\Components\Placeholder::make('no_evaluations')
                    ->label('')
                    ->content('هیچ فیلد ارزیابی تعریف نشده است.'),
            ];
        }

        $schema = [];

        foreach ($evaluationSettings as $setting) {
            $fieldComponent = Forms\Components\FileUpload::make("evaluation_{$setting->id}")
                ->label($setting->field_title)
                ->required($setting->is_required)
                ->maxSize($setting->max_file_size)
                ->directory('company-evaluations')
                ->visibility('private')
                ->helperText($setting->description);

            // Add allowed extensions if specified
            if (!empty($setting->allowed_extensions)) {
                $extensions = is_array($setting->allowed_extensions)
                    ? $setting->allowed_extensions
                    : json_decode($setting->allowed_extensions, true);

                if (is_array($extensions)) {
                    $fieldComponent->acceptedFileTypes(array_map(fn($ext) => 'application/' . $ext, $extensions));
                }
            }

            $schema[] = Forms\Components\Section::make($setting->field_title)
                ->description($setting->description)
                ->schema([$fieldComponent])
                ->collapsible();
        }

        return $schema;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label('بازگشت')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(fn() => CompanyResource::getUrl('view', ['record' => $this->record])),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $evaluationSettings = CompanyEvaluationSetting::active()->get();
        $savedCount = 0;

        foreach ($evaluationSettings as $setting) {
            $fieldKey = "evaluation_{$setting->id}";

            if (isset($data[$fieldKey]) && !empty($data[$fieldKey])) {
                // Check if response already exists
                $existingResponse = CompanyEvaluationResponse::where([
                    'company_id' => $this->record->id,
                    'evaluation_setting_id' => $setting->id,
                    'submitted_by' => Auth::id(),
                ])->first();

                if ($existingResponse) {
                    // Delete old file if exists
                    if ($existingResponse->file_path && Storage::disk('private')->exists($existingResponse->file_path)) {
                        Storage::disk('private')->delete($existingResponse->file_path);
                    }

                    // Update existing response
                    $existingResponse->update([
                        'file_path' => $data[$fieldKey],
                        'file_name' => basename($data[$fieldKey]),
                        'updated_at' => now(),
                    ]);
                } else {
                    // Create new response
                    CompanyEvaluationResponse::create([
                        'company_id' => $this->record->id,
                        'evaluation_setting_id' => $setting->id,
                        'submitted_by' => Auth::id(),
                        'file_path' => $data[$fieldKey],
                        'file_name' => basename($data[$fieldKey]),
                    ]);
                }

                $savedCount++;
            }
        }

        if ($savedCount > 0) {
            Notification::make()
                ->title('ذخیره شد')
                ->body("تعداد {$savedCount} فایل با موفقیت ذخیره شد.")
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('هیچ فایلی انتخاب نشد')
                ->body('لطفاً حداقل یک فایل انتخاب کنید.')
                ->warning()
                ->send();
        }

        // Refresh the form with updated data
        $this->loadExistingResponses();
        $this->form->fill($this->data);
    }

    protected function getFormActions(): array
    {
        return [
            Forms\Components\Actions\Action::make('save')
                ->label('ذخیره')
                ->action('save')
                ->color('success'),

            Forms\Components\Actions\Action::make('cancel')
                ->label('انصراف')
                ->color('gray')
                ->url(fn() => CompanyResource::getUrl('view', ['record' => $this->record])),
        ];
    }

    public function getTitle(): string
    {
        return "فرم ارزیابی - {$this->record->name}";
    }

    public function getHeading(): string
    {
        return "فرم ارزیابی شرکت: {$this->record->name}";
    }

    public function getBreadcrumbs(): array
    {
        return [
            CompanyResource::getUrl() => 'شرکت‌ها',
            CompanyResource::getUrl('view', ['record' => $this->record]) => $this->record->name,
            '#' => 'فرم ارزیابی',
        ];
    }
}

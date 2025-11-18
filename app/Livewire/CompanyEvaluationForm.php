<?php

namespace App\Livewire;

use App\Models\Company;
use App\Models\CompanyEvaluationSetting;
use App\Models\CompanyEvaluationResponse;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class CompanyEvaluationForm extends Component implements HasForms
{
    use InteractsWithForms;

    public Company $company;
    public $data = [];

    public function mount(Company $company): void
    {
        $this->company = $company;
        $this->loadExistingData();
    }

    protected function loadExistingData(): void
    {
        try {
            // Load existing responses for the current user
            $existingResponses = CompanyEvaluationResponse::where('company_id', $this->company->id)
                ->where('user_id', Auth::id())
                ->get()
                ->keyBy('evaluation_setting_id');

            $evaluationSettings = CompanyEvaluationSetting::where('is_active', true)->get();

            foreach ($evaluationSettings as $setting) {
                $existingResponse = $existingResponses->get($setting->id);
                if ($existingResponse && $existingResponse->file_path) {
                    // Make sure the file exists before adding it to the form
                    if (Storage::disk('public')->exists($existingResponse->file_path)) {
                        $this->data["evaluation_{$setting->id}"] = [$existingResponse->file_path];
                    }
                }
            }

            $this->form->fill($this->data);
        } catch (\Exception $e) {
            Log::error('Error loading existing evaluation data: ' . $e->getMessage());
        }
    }

    public function form(Form $form): Form
    {
        $evaluationSettings = CompanyEvaluationSetting::where('is_active', true)->get();
        $schema = [];

        foreach ($evaluationSettings as $setting) {
            $fileUpload = FileUpload::make("evaluation_{$setting->id}")
                ->label($setting->field_title)
                ->helperText($this->getFileUploadHelperText($setting))
                ->disk('public')
                ->directory('company-evaluations')
                ->visibility('public')
                ->maxSize($setting->max_file_size ?: 10240)
                ->required($setting->is_required)
                ->downloadable()
                ->openable()
                ->previewable()
                ->deletable(true)
                ->reorderable(false)
                ->maxFiles(1)
                ->storeFileNamesIn("evaluation_{$setting->id}_names"); // Store original names

            // Set accepted file types
            if (!empty($setting->allowed_extensions)) {
                $extensions = is_array($setting->allowed_extensions)
                    ? $setting->allowed_extensions
                    : explode(',', $setting->allowed_extensions);

                $mimeTypes = [];
                foreach ($extensions as $ext) {
                    $ext = strtolower(trim($ext, '. '));
                    switch ($ext) {
                        case 'pdf':
                            $mimeTypes[] = 'application/pdf';
                            break;
                        case 'doc':
                            $mimeTypes[] = 'application/msword';
                            break;
                        case 'docx':
                            $mimeTypes[] = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
                            break;
                        case 'xls':
                            $mimeTypes[] = 'application/vnd.ms-excel';
                            break;
                        case 'xlsx':
                            $mimeTypes[] = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
                            break;
                        case 'jpg':
                        case 'jpeg':
                            $mimeTypes[] = 'image/jpeg';
                            break;
                        case 'png':
                            $mimeTypes[] = 'image/png';
                            break;
                        default:
                            $mimeTypes[] = '.' . $ext;
                    }
                }
                if (!empty($mimeTypes)) {
                    $fileUpload->acceptedFileTypes($mimeTypes);
                }
            }

            $schema[] = Section::make($setting->field_title)
                ->description($setting->description)
                ->schema([$fileUpload])
                ->collapsible()
                ->persistCollapsed()
                ->id("section-{$setting->id}");
        }

        return $form
            ->schema($schema)
            ->statePath('data')
            ->model($this->company);
    }

    protected function getFileUploadHelperText(CompanyEvaluationSetting $setting): string
    {
        $text = [];

        if ($setting->allowed_extensions) {
            $extensions = is_array($setting->allowed_extensions)
                ? $setting->allowed_extensions
                : explode(',', $setting->allowed_extensions);
            $text[] = "فرمت‌های مجاز: " . implode(', ', $extensions);
        }

        $maxSize = $setting->max_file_size ?: 10240;
        $text[] = "حداکثر حجم: " . number_format($maxSize / 1024, 1) . " MB";

        if ($setting->is_required) {
            $text[] = "این فیلد اجباری است";
        }

        return implode(' | ', $text);
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();
            $evaluationSettings = CompanyEvaluationSetting::where('is_active', true)->get();

            foreach ($evaluationSettings as $setting) {
                $fieldName = "evaluation_{$setting->id}";

                if (isset($data[$fieldName]) && !empty($data[$fieldName])) {
                    $filePath = is_array($data[$fieldName]) ? $data[$fieldName][0] : $data[$fieldName];

                    // Skip if the file path is just a single character (like "c")
                    if (strlen($filePath) < 3) {
                        continue;
                    }

                    // Get file information
                    $fileName = basename($filePath);
                    $fileSize = 0;

                    try {
                        if (Storage::disk('public')->exists($filePath)) {
                            $fileSize = Storage::disk('public')->size($filePath);
                        }
                    } catch (\Exception $e) {
                        Log::warning("Could not get file size for {$filePath}: " . $e->getMessage());
                    }

                    // Update or create response
                    CompanyEvaluationResponse::updateOrCreate(
                        [
                            'company_id' => $this->company->id,
                            'user_id' => Auth::id(),
                            'evaluation_setting_id' => $setting->id,
                        ],
                        [
                            'file_path' => $filePath,
                            'file_name' => $fileName,
                            'file_size' => $fileSize,
                            'uploaded_at' => now(),
                        ]
                    );
                }
            }

            Notification::make()
                ->title('موفقیت')
                ->body('فایل‌های ارزیابی با موفقیت ذخیره شدند.')
                ->success()
                ->send();

            // Refresh the form with updated data
            $this->loadExistingData();
        } catch (\Exception $e) {
            Log::error('Error saving company evaluation form: ' . $e->getMessage());

            Notification::make()
                ->title('خطا')
                ->body('خطایی در ذخیره سازی فایل‌ها رخ داد. لطفاً دوباره تلاش کنید.')
                ->danger()
                ->send();
        }
    }

    public function render()
    {
        return view('livewire.company-evaluation-form');
    }
}

<?php

namespace App\Livewire;

use App\Models\Company;
use App\Models\CompanyDocument;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Support\Str;

class CompanyDocumentForm extends Component implements HasForms
{
    use InteractsWithForms;

    #[Locked]
    public int $companyId;

    public ?array $data = [];
    public Company $company;

    public array $documentTypes = [];
    public array $existingCustomDocumentIdsOnLoad = [];


    public function mount($company): void
    {
        $this->companyId = $company->id;
        $this->company = $company; // Ensure company exists

        // Define document types configuration
        // Moved from form method to be accessible in mount/save
        $this->documentTypes = [
            'financial_statements' => [
                'label' => 'صورتهای مالی سال',
                'multiple' => false,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'quarterly_statements' => [
                'label' => 'چهار ماهه اول سال (در صورت امکان)',
                'multiple' => false,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'audit_report' => [
                'label' => 'گزارش حسابرسی سال (بازرس قانونی)',
                'multiple' => false,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'quality_certifications' => [
                'label' => 'گواهینامههای دریافتی اعم از داخلی و خارجی مربوط به کیفیت',
                'multiple' => true,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'operation_license' => [
                'label' => 'پروانه بهرهبرداری و مجوز تاسیس',
                'multiple' => false,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'health_license' => [
                'label' => 'پروانه بهداشتی (پروانه ساخت)',
                'multiple' => false,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'price_list' => [
                'label' => 'لیست قیمت و آمار فروش /ارائه خدمت محصوالت/ خدمت شرکت در سال',
                'multiple' => false,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'complaint_forms' => [
                'label' => 'نمونهای از فرمهای رسیدگی به شکایات مصرفکنندگان',
                'multiple' => true,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'service_centers' => [
                'label' => 'لیست کلیه مراکز یا نمایندگیهای فروش/ ارائه خدمات (با ذکر آدرس دقیق)',
                'multiple' => false,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'warranty_forms' => [
                'label' => 'نمونهای از فرمهای مربوط به ضمانت نامه و خدمات پس از فروش/ ارائه خدمت',
                'multiple' => true,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'info_system' => [
                'label' => 'ارایه تصویر مشخص از نظام اطالعرسانی شرکت',
                'multiple' => false,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'persian_manual' => [
                'label' => 'ارائه نمونهای از دفترچه راهنمای فارسی',
                'multiple' => false,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'import_export' => [
                'label' => 'میزان اقالم وارداتی و صادراتی در چهار ماه اول سال جاری',
                'multiple' => false,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'research_status' => [
                'label' => 'شرح مختصری از چگونگی وضعیت تحقیق و پژوهش و ارتقای سطح علمی کارکنان و تولید',
                'multiple' => false,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'production_capacity' => [
                'label' => 'وضعیت ظرفیت واقعی تولید/ خدمت در سال و چهار ماهه اول سال جاری',
                'multiple' => false,
                'notes' => true,
                'directory' => 'company-documents'
            ],
            'company_history' => [
                'label' => 'خالصهای از تاریخچه تأسیس، نوع فعالیت، ترکیب سهامداران',
                'multiple' => false,
                'notes' => true,
                'directory' => 'company-documents'
            ],
        ];

        $this->loadAndFillFormData();
    }


    protected function loadAndFillFormData()
    {
        $this->company = Company::find($this->companyId); // Ensure company is loaded

        if (!$this->company) {
            $this->form->fill([]); // Fill with empty to avoid errors
            $this->existingCustomDocumentIdsOnLoad = []; // Initialize
            return;
        }

        $standardDocumentsData = [];
        $dbStandardDocuments = CompanyDocument::where('company_id', $this->companyId)
            ->whereIn('document_type', array_keys($this->documentTypes))
            ->get();

        foreach ($dbStandardDocuments as $doc) {
            if (isset($this->documentTypes[$doc->document_type])) {
                // FileUpload expects an array of paths for its state, or null if no file
                $standardDocumentsData[$doc->document_type] = $doc->file_path ? [$doc->file_path] : null;
                $standardDocumentsData[$doc->document_type . '_notes'] = $doc->notes;
            }
        }

        // Load Custom Documents
        $dbCustomDocuments = CompanyDocument::where('company_id', $this->companyId)
            ->where('document_type', 'custom')
            ->orderBy('id')
            ->get();

        $customDocumentsForForm = $dbCustomDocuments->map(function ($doc) {
            $filePathForForm = null;
            if ($doc->file_path) {
                // Verify file exists on disk before adding to form state
                // This prevents trying to display/load a non-existent file in FileUpload
                if (Storage::disk($this->getStorageDisk())->exists($doc->file_path)) {
                    $filePathForForm = [$doc->file_path]; // Must be an array for FileUpload
                } else {
                    Log::warning("LOADANDFILL - File missing from disk for custom doc ID {$doc->id}: {$doc->file_path}. Not adding to form state.");
                }
            }
            return [
                'id' => $doc->id,
                'custom_title' => $doc->file_name,
                'custom_file' => $filePathForForm, // Array of paths or null
                'custom_notes' => $doc->notes,
            ];
        })->toArray();

        // CRITICAL: Initialize existingCustomDocumentIdsOnLoad
        $this->existingCustomDocumentIdsOnLoad = $dbCustomDocuments->pluck('id')->toArray();


        $this->form->fill(array_merge(
            $standardDocumentsData,
            ['custom_documents' => $customDocumentsForForm]
        ));
    }

    public function form(Form $form): Form
    {
        $storageDisk = $this->getStorageDisk();
        $baseDirectory = "company_documents/{$this->companyId}"; // Base directory for this company
        $user = auth()->user();
        $isAdminGroup = $user->isSuperAdmin() || $user->isAdmin() || $user->isReviewer(); // Define admin group
        $isCompanyUser = $user->isCompanyUser();

        $schema = [];

        // --- Standard Document Sections ---
        foreach ($this->documentTypes as $type => $detailsConfiguration) {
            $label = is_array($detailsConfiguration) ? $detailsConfiguration['label'] : $detailsConfiguration;
            $isMultiple = is_array($detailsConfiguration) && ($detailsConfiguration['multiple'] ?? true); // Default to true if not specified
            $hasNotes = is_array($detailsConfiguration) && ($detailsConfiguration['notes'] ?? true); // Default to true
            $typeDirectory = is_array($detailsConfiguration) && isset($detailsConfiguration['directory']) ? $detailsConfiguration['directory'] : Str::snake($type);
            $directoryPath = $baseDirectory . '/' . $typeDirectory; // Specific directory for this type


            $fieldSchema = [];
            $fileUploadField = FileUpload::make($type)
                ->label($label)
                ->disk($storageDisk)
                ->directory($directoryPath) // Store in type-specific subfolder
                ->downloadable()
                ->openable()
                // ->maxFiles($isMultiple ? 5 : 1) // Example
                ->acceptedFileTypes(['application/pdf', 'image/*', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                ->saveUploadedFileUsing(function (TemporaryUploadedFile $file, FileUpload $component) use ($directoryPath, $storageDisk, $type, $label) {
                    try {
                        $originalName = $file->getClientOriginalName();
                        $extension = $file->getClientOriginalExtension();
                        // Sanitize, ensure filename doesn't become too long or just "_"
                        $baseName = pathinfo($originalName, PATHINFO_FILENAME);
                        $sanitizedName = Str::slug(substr($baseName, 0, 100)); // Limit length before slug
                        if (empty($sanitizedName)) {
                            $sanitizedName = 'file'; // Default if slug becomes empty
                        }
                        $uniqueName = $sanitizedName . '_' . uniqid() . '.' . $extension;

                        $finalPath = $file->storeAs($directoryPath, $uniqueName, $storageDisk);

                        if (!$finalPath) {
                            Log::error("Failed to store file {$originalName} in {$directoryPath} for type '{$type}'.");
                            Notification::make()->title('File Upload Error')
                                ->body("امکان ذخیرع فایل وجود ندارد: {$originalName} با عنوان {$label}. در مسیر: {$directoryPath}")->danger()->send();
                            throw new \Exception("Failed to store file {$originalName}."); // Throw to signal error
                        }
                        Log::info("File uploaded via saveUploadedFileUsing for type '{$type}': {$finalPath}");
                        return $finalPath;
                    } catch (\Exception $e) {
                        Log::error("Exception in saveUploadedFileUsing for type '{$type}', file '{$file->getClientOriginalName()}': " . $e->getMessage());
                        Notification::make()->title('مشکل در بارگذاری اسناد')
                            ->body("خطا در پردازش اسناد مرتبط: {$file->getClientOriginalName()} با {$label}. " . $e->getMessage())->danger()->send();
                        // Returning null or throwing exception: Filament should handle this by not adding the file to the list.
                        // It's crucial that Filament's internal state doesn't include a file that failed to save.
                        return null; // Or rethrow $e
                    }
                })
                // Note: loadStateFromModelsUsing is more for when form is bound to a single Eloquent model directly.
                // We handle loading in loadAndFillFormData().
            ;

            $fieldSchema[] = $fileUploadField;

            if ($hasNotes) {
                if ($isAdminGroup) {
                    // Editable textarea for admin users
                    $fieldSchema[] = Textarea::make("{$type}_notes")
                        ->label('یادداشت سند ' . $label)
                        ->rows(3);
                } elseif ($isCompanyUser) {
                    // Read-only text view for company users
                    $fieldSchema[] = \Filament\Forms\Components\Placeholder::make("{$type}_notes_display")
                        ->label(new HtmlString('<strong style="color:#5a59a9;">یادداشت ناظر برای: </strong>' . $label))
                        ->content(function (callable $get) use ($type) {
                            $notes = $get("{$type}_notes");
                            return $notes ? $notes : 'هیچ یادداشتی ثبت نشده است.';
                        })
                        ->visible(function (callable $get) use ($type) {
                            // Fixed: Use the same field name as in content
                            $notes = $get("{$type}_notes");
                            return !empty($notes) && trim($notes) !== '';
                        })
                        ->extraAttributes([
                            'class' => 'text-sm text-gray-600 dark:text-gray-400 bg-gray-50 dark:bg-gray-800 p-3 rounded-md border'
                        ]);
                }
            }

            $schema[] = Section::make($label)
                ->description("بارگذاری سند مرتباط " . strtolower($label) . " .")
                ->aside($hasNotes)
                ->compact()
                ->collapsible()
                ->schema($fieldSchema);
        }


        // --- Custom Documents Section (Repeater) ---
        $schema[] = Section::make('Custom Documents')
            ->description('سایر اسناد مرتبط در صورت نیاز در این بخش بارگذاری شود.')
            ->collapsible()
            ->schema([
                Repeater::make('custom_documents')
                    ->label('سایر اسناد')
                    ->addActionLabel('افزودن سند جدید')
                    ->schema([
                        Hidden::make('id'), // To track existing documents for updates/deletions
                        TextInput::make('custom_title')
                            ->label('عنوان سند')
                            ->required()
                            ->maxLength(255),
                        FileUpload::make('custom_file')
                            ->label('بارگذاری سند')
                            ->required() // Each custom document must have a file
                            ->multiple(false) // Assuming one file per custom document entry
                            ->disk($storageDisk)
                            ->directory($baseDirectory . '/custom') // Subfolder for custom docs
                            ->saveUploadedFileUsing(function (TemporaryUploadedFile $file) use ($baseDirectory, $storageDisk) {
                                $originalName = $file->getClientOriginalName();
                                $extension = $file->getClientOriginalExtension();
                                $sanitizedName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME));
                                $uniqueName = $sanitizedName . '_' . uniqid() . '.' . $extension;
                                $finalPath = $file->storeAs($baseDirectory . '/custom', $uniqueName, $storageDisk);
                                if (!$finalPath) {
                                    Log::error("Failed to store custom file {$originalName}");
                                    throw new \Exception("Failed to store custom file {$originalName}.");
                                }
                                return $finalPath;
                            })
                            ->deleteUploadedFileUsing(function (string $path) use ($storageDisk) {
                                if (Storage::disk($storageDisk)->exists($path)) {
                                    Storage::disk($storageDisk)->delete($path);
                                }
                            }),
                        Textarea::make('custom_notes')
                            ->label('توضیحات سند')
                            ->rows(2),
                    ])
                    ->reorderableWithButtons()
                    ->collapsible()
                    ->collapsed(fn(string $operation) => $operation === 'edit') // Collapse items when editing by default
                    ->itemLabel(fn(array $state): ?string => $state['custom_title'] ?? null)
                    ->defaultItems(0), // Start with 0 custom documents
            ]);

        return $form->schema($schema)->statePath('data');
    }

    public function save()
    {
        try {
            $formData = $this->form->getState();
            $storageDisk = $this->getStorageDisk();
            $userId = auth()->id();

            // --- Process Standard Documents ---
            foreach ($this->documentTypes as $type => $detailsConfiguration) {
                $label = is_array($detailsConfiguration) ? $detailsConfiguration['label'] : $detailsConfiguration;
                $isMultiple = is_array($detailsConfiguration) && ($detailsConfiguration['multiple'] ?? true); // From form config

                // $formData[$type] is an array of paths because FileUpload is ->multiple()
                // or an array with one path if not multiple but a file is uploaded.
                // It can also be null or empty array if no file is present.
                $currentFilePathsFromForm = $formData[$type] ?? [];
                if (!is_array($currentFilePathsFromForm)) {
                    // Should ideally always be array from FileUpload, but ensure for safety
                    $currentFilePathsFromForm = $currentFilePathsFromForm ? [$currentFilePathsFromForm] : [];
                }


                $notesForThisType = $formData["{$type}_notes"] ?? null;

                $existingDocsForType = CompanyDocument::where('company_id', $this->companyId)
                    ->where('document_type', $type)
                    ->get();

                $pathsInDb = $existingDocsForType->pluck('file_path')->filter()->all(); // Ensure no null paths from DB

                // 1. Identify and delete documents/files no longer in the form's list for this type
                $pathsToDelete = array_diff($pathsInDb, $currentFilePathsFromForm);

                foreach ($pathsToDelete as $path) {
                    if (empty($path) || !is_string($path)) continue; // Skip invalid paths
                    $docToDelete = $existingDocsForType->firstWhere('file_path', $path);
                    if ($docToDelete) {
                        if (Storage::disk($storageDisk)->exists($docToDelete->file_path)) {
                            Storage::disk($storageDisk)->delete($docToDelete->file_path);
                            Log::info("Deleted physical file (standard): {$docToDelete->file_path}");
                        }
                        $docToDelete->delete();
                        Log::info("Deleted DB record for standard doc: {$path}");
                    }
                }

                // 2. Identify and add/update documents based on the form's list for this type
                foreach ($currentFilePathsFromForm as $filePathFromForm) {
                    if (empty($filePathFromForm) || !is_string($filePathFromForm)) {
                        Log::warning("Invalid file path skipped during save for standard doc type '{$type}': ", [$filePathFromForm]);
                        continue;
                    }

                    $existingDoc = $existingDocsForType->firstWhere('file_path', $filePathFromForm);

                    if ($existingDoc) {
                        // File already exists in DB (path matches). Update its notes if they differ and type has notes.
                        $hasNotesField = is_array($detailsConfiguration) && ($detailsConfiguration['notes'] ?? true);
                        if ($hasNotesField && $existingDoc->notes !== $notesForThisType) {
                            $existingDoc->update(['notes' => $notesForThisType, 'uploaded_by' => $userId]);
                        }
                    } else {
                        // New file for this type, create a new record
                        CompanyDocument::create([
                            'company_id' => $this->companyId,
                            'document_type' => $type,
                            'file_name' => basename($filePathFromForm),
                            'file_path' => $filePathFromForm,
                            'notes' => (is_array($detailsConfiguration) && ($detailsConfiguration['notes'] ?? true)) ? $notesForThisType : null,
                            'uploaded_by' => $userId,
                        ]);
                    }
                }

                // 3. Handle notes if all files for a type are removed, but notes are still present for the "type".
                $hasNotesFieldForType = is_array($detailsConfiguration) && ($detailsConfiguration['notes'] ?? true);
                if ($hasNotesFieldForType && empty($currentFilePathsFromForm) && !empty($notesForThisType)) {
                    // All files removed, but notes exist for the type.
                    // Do we want a "note-only" record? Let's assume for now notes are tied to files.
                    // If you want to save notes without files for a type, you'd add logic here to
                    // create/update a CompanyDocument with null file_path but with these notes.
                    // For now, existing records were deleted if their files were removed. New files get notes.
                    // If you want to clear notes from DB if notes field is empty and files exist:
                } else if ($hasNotesFieldForType && !empty($currentFilePathsFromForm) && is_null($notesForThisType)) {
                    // Files exist for the type, but the notes field for the type is now empty. Clear notes on these files.
                    CompanyDocument::where('company_id', $this->companyId)
                        ->where('document_type', $type)
                        ->whereIn('file_path', $currentFilePathsFromForm) // Only for the current files of this type
                        ->update(['notes' => null, 'uploaded_by' => $userId]);
                }
            }


            // --- Process Custom Documents (from Repeater) ---
            $submittedCustomDocsData = $formData['custom_documents'] ?? [];

            $processedCustomDocIds = [];

            if (is_array($submittedCustomDocsData)) {
                foreach ($submittedCustomDocsData as $index => $customDocItem) {



                    $docId = $customDocItem['id'] ?? null;
                    $title = trim($customDocItem['custom_title'] ?? '');
                    $customNotes = $customDocItem['custom_notes'] ?? null;

                    // VERY CRITICAL LOGGING FOR 'custom_file'
                    $filePathFromForm = $customDocItem['custom_file'] ?? null;

                    $currentFilePath = null;
                    if (is_array($filePathFromForm) && !empty($filePathFromForm) && is_string($filePathFromForm[0])) {
                        $currentFilePath = $filePathFromForm[0];
                    } elseif (is_string($filePathFromForm)) {
                        // This case *should not* happen with a standard FileUpload component,
                        // as it always returns an array of paths. If it does, it's a big clue.
                        $currentFilePath = $filePathFromForm;
                    }



                    // Check if $currentFilePath is "c" or otherwise invalid
                    if ($currentFilePath === "c") {
                        Notification::make()->title("خطا در بارگذاری")->body("خطا در پردازش سند با عنوان '{$title}'. مسیر سند 'c'.")->danger()->send();
                        continue; // Skip this item
                    }



                    if ($docId) { // Existing document
                        $document = CompanyDocument::find($docId);
                        if ($document && $document->company_id == $this->companyId) {
                            $updateData = [
                                'file_name' => $title,
                                'notes' => $customNotes,
                                'uploaded_by' => $userId,
                            ];

                            if ($currentFilePath) { // A new file was uploaded for existing item
                                if ($document->file_path !== $currentFilePath && $document->file_path && Storage::disk($storageDisk)->exists($document->file_path)) {
                                    Storage::disk($storageDisk)->delete($document->file_path);
                                }
                                $updateData['file_path'] = $currentFilePath;
                            } elseif (array_key_exists('custom_file', $customDocItem) && is_null($filePathFromForm) && $document->file_path) {
                                // File was explicitly removed from an existing item
                                Storage::disk($storageDisk)->delete($document->file_path);
                                $updateData['file_path'] = null;
                            }
                            // If $currentFilePath is null and no file was submitted, file_path isn't added to $updateData, existing path is kept (unless explicitly removed above)

                            $document->update($updateData);
                            $processedCustomDocIds[] = $document->id;
                        }
                    } elseif ($currentFilePath && !empty($title)) { // New document
                        try {
                            $newDoc = CompanyDocument::create([
                                'company_id' => $this->companyId,
                                'document_type' => 'custom',
                                'file_name' => $title,
                                'file_path' => $currentFilePath, // This MUST be the correct relative path on disk
                                'notes' => $customNotes,
                                'uploaded_by' => $userId,
                            ]);
                            $processedCustomDocIds[] = $newDoc->id;
                        } catch (\Exception $e) {
                            Notification::make()->title("خطا در دیتابیس")->body("خطای در ذخیره سند '{$title}' در دیتابیس.")->danger()->send();
                        }
                    }
                }
            }


            if (isset($this->existingCustomDocumentIdsOnLoad)) {
                $idsToDelete = array_diff($this->existingCustomDocumentIdsOnLoad, $processedCustomDocIds);
                if (!empty($idsToDelete)) {
                    $docsToDelete = CompanyDocument::where('company_id', $this->companyId)
                        ->where('document_type', 'custom')
                        ->whereIn('id', $idsToDelete)
                        ->get();
                    foreach ($docsToDelete as $docToDel) {
                        if ($docToDel->file_path && Storage::disk($storageDisk)->exists($docToDel->file_path)) {
                            Storage::disk($storageDisk)->delete($docToDel->file_path);
                        }
                        $docToDel->delete();
                    }
                }
            }

            Notification::make()->title('اسناد با موفقیت ذخیره شد')->success()->send();
            $this->loadAndFillFormData(); // Reload data
            $this->dispatch('documents-saved');
        } catch (\Throwable $e) {

            Notification::make()
                ->title('خطا در ذخیره اسناد')
                ->body('یک خطا ناشناختاه با کد روبرور ایجاد شد: ' . Str::limit($e->getMessage(), 100))
                ->danger()
                ->persistent()
                ->send();
        }
    }

    protected function getStorageDisk(): string
    {
        // Ensure 'company_docs' disk is configured in config/filesystems.php
        // Or use your preferred disk.
        return config('filesystems.company_documents_disk', 'public');
    }

    public function render(): View
    {
        return view('livewire.company-document-form');
    }
}

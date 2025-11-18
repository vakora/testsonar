<?php

namespace App\Livewire;

use App\Models\Company;
use App\Models\CompanyDocument;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class CompanyDocumentForm extends Component implements HasForms
{
    use InteractsWithForms;

    public $companyId;
    public $company;
    public ?array $data = [];

    public $documentTypes = [
        'business_license' => 'Business License',
        'tax_certificate' => 'Tax Certificate',
        'registration_certificate' => 'Registration Certificate',
        'quality_certification' => 'Quality Certification',
    ];

    public function mount($company)
    {
        if ($company instanceof Company) {
            $this->companyId = $company->id;
        }

        $this->company = $company;

        if ($this->company) {
            $this->loadExistingDocuments();
        }

        $this->form->fill($this->data);
    }

    public function loadExistingDocuments()
    {
        // Load standard documents
        $standardDocs = CompanyDocument::where('company_id', $this->companyId)
            ->whereIn('document_type', array_keys($this->documentTypes))
            ->get();

        foreach ($standardDocs as $doc) {
            $this->data[$doc->document_type] = $doc->file_path;
        }

        // Load custom documents
        $customDocs = CompanyDocument::where('company_id', $this->companyId)
            ->where('document_type', 'custom')
            ->get();

        $this->data['custom_documents'] = $customDocs->map(function ($doc) {
            return [
                'id' => $doc->id,
                'title' => $doc->name,
                'file_path' => $doc->file_path,
            ];
        })->toArray();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Standard Documents')
                    ->schema(
                        collect($this->documentTypes)->map(function ($label, $key) {
                            return FileUpload::make($key)
                                ->label($label)
                                ->disk('public')
                                ->directory('company-documents')
                                ->visibility('public')
                                ->downloadable()
                                ->openable();
                        })->toArray()
                    ),
                Section::make('Custom Documents')
                    ->schema([
                        FileUpload::make('custom_documents')
                            ->label('Custom Documents')
                            ->disk('public')
                            ->directory('company-documents')
                            ->visibility('public')
                            ->downloadable()
                            ->openable()
                    ]),
            ])
            ->statePath('data');
    }

    public function save()
    {
        $data = $this->form->getState();

        // Save standard documents
        foreach ($this->documentTypes as $type => $label) {
            if (isset($data[$type])) {
                CompanyDocument::updateOrCreate(
                    [
                        'company_id' => $this->companyId,
                        'document_type' => $type
                    ],
                    [
                        'file_name' => $label,
                        'file_path' => $data[$type],
                        'uploaded_by' => auth()->id()
                    ]
                );
            }
        }

        // Save custom documents
        if (isset($data['custom_documents']) && is_array($data['custom_documents'])) {
            foreach ($data['custom_documents'] as $customDoc) {
                if (isset($customDoc['id'])) {
                    // Update existing document
                    CompanyDocument::where('id', $customDoc['id'])->update([
                        'file_name' => $customDoc['title'] ?? 'Custom Document',
                        'file_path' => $customDoc['file_path'],
                        'uploaded_by' => auth()->id()
                    ]);
                } else {
                    // Create new document
                    CompanyDocument::create([
                        'company_id' => $this->companyId,
                        'document_type' => 'custom',
                        'file_name' => $customDoc['title'] ?? 'Custom Document',
                        'file_path' => $customDoc['file_path'],
                        'uploaded_by' => auth()->id()
                    ]);
                }
            }
        }

        $this->dispatch('documents-saved');
    }

    public function render()
    {
        return view('livewire.company-document-form');
    }
}

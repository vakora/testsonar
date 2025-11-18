<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CompanyDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_size',
        'mime_type',
        'company_id',
        'uploaded_by',      // Ensure this matches your DB column
        'document_type',
        'file_name',        // Ensure this matches your DB column
        'file_path',
        'notes',

    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function getFileUrlAttribute()
    {
        if ($this->file_path && Storage::disk(config('filesystems.default_company_docs_disk', 'public'))->exists($this->file_path)) {
            return Storage::disk(config('filesystems.default_company_docs_disk', 'public'))->url($this->file_path);
        }
        return null;
    }
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}

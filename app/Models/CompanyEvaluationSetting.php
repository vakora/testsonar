<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompanyEvaluationSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'field_title',
        'description',
        'is_required',
        'max_file_size',
        'allowed_extensions',
        'is_active',
        'created_by',
        'sort_order',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'is_active' => 'boolean',
        'max_file_size' => 'integer',
        'sort_order' => 'integer',
        'allowed_extensions' => 'array', // This will automatically handle JSON encoding/decoding
    ];

    public function responses(): HasMany
    {
        return $this->hasMany(CompanyEvaluationResponse::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    /**
     * Scope for required settings
     */
    public function scopeRequired($query)
    {
        return $query->where('is_required', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    // Accessor for allowed extensions to ensure it's always an array
    public function getAllowedExtensionsAttribute($value)
    {
        if (is_null($value)) {
            return [];
        }

        if (is_array($value)) {
            return $value;
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    // Mutator for allowed extensions to ensure proper storage
    public function setAllowedExtensionsAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['allowed_extensions'] = json_encode(array_values($value));
        } elseif (is_string($value)) {
            // Try to decode if it's already JSON, otherwise treat as comma-separated
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                $this->attributes['allowed_extensions'] = $value;
            } else {
                // Treat as comma-separated string
                $extensions = array_map('trim', explode(',', $value));
                $this->attributes['allowed_extensions'] = json_encode(array_values($extensions));
            }
        } else {
            $this->attributes['allowed_extensions'] = json_encode([]);
        }
    }

    public function getMaxFileSizeFormatted(): string
    {
        if (!$this->max_file_size) {
            return 'بدون محدودیت';
        }

        $bytes = $this->max_file_size * 1024; // Convert KB to bytes
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }
    /**
     * Check if extension is allowed
     */
    public function isExtensionAllowed(string $extension): bool
    {
        if (empty($this->allowed_extensions)) {
            return true; // No restrictions
        }

        $allowedExtensions = is_array($this->allowed_extensions)
            ? $this->allowed_extensions
            : explode(',', $this->allowed_extensions);

        return in_array(strtolower($extension), array_map('strtolower', $allowedExtensions));
    }
    /**
     * Get formatted string of allowed extensions
     */
    public function getAllowedExtensionsString(): string
    {
        if (empty($this->allowed_extensions)) {
            return 'همه فرمت‌ها';
        }

        if (is_array($this->allowed_extensions)) {
            return implode(', ', $this->allowed_extensions);
        }

        if (is_string($this->allowed_extensions)) {
            // If stored as comma-separated string
            return $this->allowed_extensions;
        }

        return 'نامشخص';
    }
}

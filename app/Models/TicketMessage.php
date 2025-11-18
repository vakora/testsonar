<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class TicketMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'message',
        'attachments',
        'is_internal',
        'message_type',
        'read_at',
    ];

    protected $casts = [
        'attachments' => 'array',
        'is_internal' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::created(function ($message) {
            // Update ticket's last_message_at timestamp
            $message->ticket->update([
                'last_message_at' => $message->created_at,
                $message->message_type === 'admin' ? 'last_admin_reply_at' : 'last_user_reply_at' => $message->created_at,
            ]);
        });
    }

    // Relationships
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Accessors
    public function getFormattedAttachmentsAttribute(): array
    {
        if (empty($this->attachments)) {
            return [];
        }

        return collect($this->attachments)->map(function ($attachment) {
            $filePath = is_string($attachment) ? $attachment : ($attachment['path'] ?? $attachment);

            return [
                'name' => is_array($attachment) ? ($attachment['name'] ?? basename($filePath)) : basename($filePath),
                'url' => asset('storage/' . $filePath),
                'path' => $filePath,
                'size' => is_array($attachment) ? ($attachment['size'] ?? 0) : 0,
                'type' => is_array($attachment) ? ($attachment['type'] ?? 'unknown') : 'unknown',
                'formatted_size' => $this->formatFileSize(is_array($attachment) ? ($attachment['size'] ?? 0) : 0),
            ];
        })->toArray();
    }

    // Helper methods
    protected function formatFileSize(int $bytes): string
    {
        if ($bytes === 0) return '0 B';

        $units = ['B', 'KB', 'MB', 'GB'];
        $factor = floor(log($bytes, 1024));

        return round($bytes / pow(1024, $factor), 2) . ' ' . $units[$factor];
    }

    public function isInternal(): bool
    {
        return $this->is_internal;
    }

    public function isPublic(): bool
    {
        return !$this->is_internal;
    }

    public function isFromAdmin(): bool
    {
        return $this->message_type === 'admin';
    }

    public function isFromUser(): bool
    {
        return $this->message_type === 'user';
    }

    public function isFromSystem(): bool
    {
        return $this->message_type === 'system';
    }

    public function isRead(): bool
    {
        return !is_null($this->read_at);
    }

    public function markAsRead(): void
    {
        if (is_null($this->read_at)) {
            $this->update(['read_at' => now()]);
        }
    }

    // Scopes
    public function scopePublic($query)
    {
        return $query->where('is_internal', false);
    }

    public function scopeInternal($query)
    {
        return $query->where('is_internal', true);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('message_type', $type);
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EnquiryActivity extends Model
{
    protected $fillable = ['enquiry_id', 'user_id', 'type', 'body', 'meta'];

    protected function casts(): array
    {
        return ['meta' => 'array'];
    }

    public function enquiry(): BelongsTo
    {
        return $this->belongsTo(Enquiry::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function title(): string
    {
        return match ($this->type) {
            'created' => 'Enquiry received',
            'status' => 'Status changed',
            'note' => 'Internal note',
            'reply' => 'Reply emailed to customer',
            'assigned' => 'Assignment changed',
            default => ucfirst($this->type),
        };
    }
}

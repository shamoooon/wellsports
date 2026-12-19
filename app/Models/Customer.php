<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = ['name', 'email', 'company', 'phone', 'country', 'website', 'address', 'notes', 'last_inquiry_at'];

    protected function casts(): array
    {
        return ['last_inquiry_at' => 'datetime'];
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class)->latest();
    }

    /**
     * Find or create the customer behind a website enquiry and refresh
     * their contact details with the latest submission.
     */
    public static function fromSubmission(array $data): self
    {
        $customer = static::firstOrNew(['email' => strtolower(trim($data['email']))]);
        $customer->name = $data['name'];
        if (filled($data['company'] ?? null)) {
            $customer->company = $data['company'];
        }
        if (filled($data['phone'] ?? null)) {
            $customer->phone = $data['phone'];
        }
        $customer->last_inquiry_at = now();
        $customer->save();

        return $customer;
    }
}

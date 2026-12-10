<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enquiry extends Model
{
    /**
     * Mass-assignable attributes for custom kit sample enquiries and RFQs.
     *
     * @var list<string>
     */
    protected $fillable = [
        'type',
        'status',
        'customer_id',
        'product_id',
        'assigned_to',
        'name',
        'email',
        'phone',
        'club',
        'sport',
        'quantity',
        'shipping_option',
        'shipping_regular_price',
        'shipping_sale_price',
        'details',
        'artwork_path',
        'consent_accepted',
        'admin_notes',
        'read_at',
    ];

    /**
     * Attribute type casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'shipping_regular_price' => 'integer',
            'shipping_sale_price' => 'integer',
            'consent_accepted' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Enquiry $enquiry) {
            $enquiry->activities()->create([
                'type' => 'created',
                'body' => 'Enquiry submitted from the website.',
            ]);
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(EnquiryActivity::class)->latest('id');
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function statusLabel(): string
    {
        return config("admin.inquiry_statuses.{$this->status}.label", ucfirst((string) $this->status));
    }

    public function statusTone(): string
    {
        return config("admin.inquiry_statuses.{$this->status}.tone", 'gray');
    }

    public function typeLabel(): string
    {
        return config("admin.inquiry_types.{$this->type}", ucfirst((string) $this->type));
    }

    public function reference(): string
    {
        return 'ENQ-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function shippingLabel(): ?string
    {
        return config("wellsports.shipping_options.{$this->shipping_option}.label");
    }

    public function artworkName(): ?string
    {
        return $this->artwork_path ? basename($this->artwork_path) : null;
    }

    public function artworkIsImage(): bool
    {
        return $this->artwork_path && preg_match('/\.(jpe?g|png|webp|gif|svg)$/i', $this->artwork_path);
    }

    public function artworkUrl(): ?string
    {
        return Media::url($this->artwork_path);
    }
}

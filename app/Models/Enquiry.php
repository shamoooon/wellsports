<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    /**
     * Mass-assignable attributes for custom kit sample enquiries.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'club',
        'sport',
        'quantity',
        'shipping_option',
        'shipping_regular_price',
        'shipping_sale_price',
        'details',
        'artwork_path',
        'consent_accepted',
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
        ];
    }
}

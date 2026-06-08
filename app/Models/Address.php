<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// probably the address
class Address extends Model
{
    protected $fillable = [
        'user_id', 'label', 'first_name', 'last_name',
        'address_line1', 'address_line2', 'city', 'state',
        'postal_code', 'country', 'phone', 'is_default',
    ];

    protected $casts = ['is_default' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function toShippingArray(): array
    {
        return $this->only([
            'first_name', 'last_name', 'address_line1', 'address_line2',
            'city', 'state', 'postal_code', 'country', 'phone',
        ]);
    }
}

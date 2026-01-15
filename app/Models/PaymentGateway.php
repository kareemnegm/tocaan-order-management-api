<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentGateway extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'class_name',
        'is_active',
        'config',
        'description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'config' => 'encrypted:array', // Encrypt sensitive data (API keys, secrets)
    ];

    /**
     * Get the payments for the payment gateway.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Scope a query to only include active gateways.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the gateway class instance.
     *
     * @return string|null
     */
    public function getGatewayClass(): ?string
    {
        return $this->class_name;
    }

    /**
     * Get the gateway configuration.
     *
     * @return array
     */
    public function getConfig(): array
    {
        return $this->config ?? [];
    }
}

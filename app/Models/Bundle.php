<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bundle extends Model
{
    use HasFactory;

    protected $fillable = [
        'network_id',
        'name',
        'size_mb',
        'validity_days',
        'retail_price',
        'agent_price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'size_mb' => 'integer',
            'validity_days' => 'integer',
            'retail_price' => 'decimal:2',
            'agent_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function network(): BelongsTo
    {
        return $this->belongsTo(Network::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}

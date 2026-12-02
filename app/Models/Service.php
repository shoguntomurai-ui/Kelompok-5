<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'device_type',
        'estimated_price_min',
        'estimated_price_max',
        'estimated_duration',
        'warranty_period',
        'is_featured',
        'is_active',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'estimated_price_min' => 'decimal:2',
            'estimated_price_max' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi Many-to-One: Layanan milik satu kategori layanan.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    /**
     * Relasi One-to-Many: Satu layanan dapat ditampilkan pada beberapa portofolio.
     */
    public function portfolioItems(): HasMany
    {
        return $this->hasMany(PortfolioItem::class, 'service_id');
    }

    /**
     * Relasi One-to-Many: Satu layanan dapat memiliki banyak permintaan servis.
     */
    public function serviceRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class, 'service_id');
    }

    /**
     * Format rentang estimasi harga dalam Rupiah.
     */
    public function getFormattedPriceAttribute(): string
    {
        $min = 'Rp ' . number_format((float) $this->estimated_price_min, 0, ',', '.');

        if ($this->estimated_price_max && (float) $this->estimated_price_max > (float) $this->estimated_price_min) {
            $max = 'Rp ' . number_format((float) $this->estimated_price_max, 0, ',', '.');
            return "{$min} – {$max}";
        }

        return "Mulai {$min}";
    }
}


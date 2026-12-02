<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'title',
        'slug',
        'device_name',
        'device_type',
        'problem_summary',
        'solution_summary',
        'technician_note',
        'completion_duration',
        'completed_at',
        'image_path',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Relasi Many-to-One: Portofolio merujuk pada satu layanan servis.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}


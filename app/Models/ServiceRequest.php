<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ServiceRequest extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'Pending';
    public const STATUS_CONFIRMED = 'Confirmed';
    public const STATUS_IN_PROGRESS = 'In Progress';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_CANCELLED = 'Cancelled';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_CONFIRMED,
        self::STATUS_IN_PROGRESS,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
    ];

    protected $fillable = [
        'booking_code',
        'service_id',
        'customer_name',
        'customer_whatsapp',
        'customer_email',
        'device_type',
        'device_brand',
        'device_model',
        'problem_description',
        'preferred_date',
        'status',
        'admin_notes',
        'estimated_cost',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'estimated_cost' => 'decimal:2',
        ];
    }

    /**
     * Relasi Many-to-One: Permintaan servis merujuk pada satu layanan.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    /**
     * Relasi One-to-Many: Satu permintaan servis memiliki banyak riwayat status.
     */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(ServiceRequestStatusHistory::class, 'service_request_id')
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    /**
     * Menghasilkan kode booking unik dengan format TC-YYYYMMDD-XXXX.
     */
    public static function generateUniqueBookingCode(): string
    {
        $datePart = now()->format('Ymd');

        do {
            $randomPart = Str::upper(Str::random(4));
            $code = "TC-{$datePart}-{$randomPart}";
        } while (self::where('booking_code', $code)->exists());

        return $code;
    }

    /**
     * Label Bahasa Indonesia untuk status permintaan servis.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu Konfirmasi (Pending)',
            self::STATUS_CONFIRMED => 'Terkonfirmasi (Confirmed)',
            self::STATUS_IN_PROGRESS => 'Sedang Dikerjakan (In Progress)',
            self::STATUS_COMPLETED => 'Selesai (Completed)',
            self::STATUS_CANCELLED => 'Dibatalkan (Cancelled)',
            default => $this->status,
        };
    }

    /**
     * Kelas CSS untuk badge status.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'badge-pending',
            self::STATUS_CONFIRMED => 'badge-confirmed',
            self::STATUS_IN_PROGRESS => 'badge-progress',
            self::STATUS_COMPLETED => 'badge-completed',
            self::STATUS_CANCELLED => 'badge-cancelled',
            default => 'badge-pending',
        };
    }
}


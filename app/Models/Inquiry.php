<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_REVIEWED = 'reviewed';

    public const STATUS_CONTACTED = 'contacted';

    public const STATUS_COMPLETED = 'completed';

    public static array $statuses = [
        self::STATUS_PENDING => [
            'label' => 'Menunggu Review',
            'badge' => 'badge-warning',
            'color' => 'warning',
        ],
        self::STATUS_REVIEWED => [
            'label' => 'Sedang Ditinjau',
            'badge' => 'badge-info',
            'color' => 'info',
        ],
        self::STATUS_CONTACTED => [
            'label' => 'Sudah Dihubungi',
            'badge' => 'badge-primary',
            'color' => 'primary',
        ],
        self::STATUS_COMPLETED => [
            'label' => 'Selesai / Deal',
            'badge' => 'badge-success',
            'color' => 'success',
        ],
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company_name',
        'order_category',
        'message',
        'status',
    ];

    /**
     * Get the badge CSS class for the status.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return self::$statuses[$this->status]['badge'] ?? 'badge-secondary';
    }

    /**
     * Get the human readable label for the status.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::$statuses[$this->status]['label'] ?? ucfirst($this->status);
    }
}

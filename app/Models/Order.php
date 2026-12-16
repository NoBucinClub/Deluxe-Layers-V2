<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const TYPE_LABELS = [
        'delivery' => 'Antar ke alamat',
        'pickup' => 'Ambil sendiri',
        'dine_in' => 'Makan di tempat',
    ];

    public const STATUS_LABELS = [
        'pending' => 'Menunggu konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'preparing' => 'Sedang disiapkan',
        'ready' => 'Siap',
        'on_delivery' => 'Sedang diantar',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function typeLabel(): string
    {
        return self::TYPE_LABELS[$this->order_type] ?? $this->order_type;
    }

    // Order dibuat lewat service backend (bukan dari input form langsung),
    // jadi kolom uang dan status boleh diisi dari kode server.
    protected $fillable = [
        'order_number', 'user_id', 'user_address_id', 'promotion_id',
        'order_type', 'status', 'recipient_name', 'recipient_phone',
        'delivery_address', 'subtotal', 'discount_amount', 'delivery_fee',
        'tax_amount', 'total_amount', 'notes', 'scheduled_at',
        'completed_at', 'cancelled_at', 'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'scheduled_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(UserAddress::class, 'user_address_id');
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function promotionUsages(): HasMany
    {
        return $this->hasMany(PromotionUsage::class);
    }
}

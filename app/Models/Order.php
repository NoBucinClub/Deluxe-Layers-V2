<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    // Order dibuat lewat service backend (bukan dari input form langsung),
    // jadi kolom uang dan status boleh diisi dari kode server.
    public const LABELS = [
        'pending' => 'Menunggu konfirmasi', 'confirmed' => 'Dikonfirmasi', 'preparing' => 'Sedang dimasak',
        'ready' => 'Siap', 'on_delivery' => 'Sedang diantar', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan',
    ];

    public const METHODS = ['cash' => 'Tunai / COD', 'bank_transfer' => 'Transfer bank', 'qris' => 'QRIS'];

    public const PAY = ['pending' => 'Belum lunas', 'paid' => 'Lunas', 'failed' => 'Gagal', 'refunded' => 'Dikembalikan', 'expired' => 'Kedaluwarsa'];

    public function color(): string
    {
        return match ($this->status) { 'completed' => '#6ee7a0', 'cancelled' => '#ff9d94', 'pending' => '#ffd166', default => '#8ecbff' };
    }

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

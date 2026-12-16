<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const METHOD_LABELS = [
        'cash' => 'Tunai (bayar saat terima/ambil)',
        'bank_transfer' => 'Transfer bank',
        'qris' => 'QRIS',
    ];

    public const STATUS_LABELS = [
        'pending' => 'Menunggu pembayaran',
        'paid' => 'Lunas',
        'failed' => 'Gagal',
        'refunded' => 'Dikembalikan',
        'expired' => 'Kedaluwarsa',
    ];

    public function methodLabel(): string
    {
        return self::METHOD_LABELS[$this->method] ?? $this->method;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    protected $fillable = [
        'order_id', 'method', 'status', 'amount', 'transaction_id',
        'proof_image', 'gateway_payload', 'paid_at', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'gateway_payload' => 'array',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

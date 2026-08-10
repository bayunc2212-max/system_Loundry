<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'invoice_no',
    'customer_id',
    'user_id',
    'entry_date',
    'estimated_date',
    'status',
    'payment_status',
    'total',
])]
class Transaction extends Model
{
    protected function casts(): array
    {
        return [
            'entry_date' => 'date:Y-m-d',
            'estimated_date' => 'date:Y-m-d',
            'total' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'diterima' => 'Diterima',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'diambil' => 'Diambil',
            default => $this->status,
        };
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'diterima' => 'text-bg-secondary',
            'diproses' => 'text-bg-primary',
            'selesai' => 'text-bg-success',
            'diambil' => 'text-bg-dark',
            default => 'text-bg-secondary',
        };
    }

    public function paymentLabel(): string
    {
        return $this->payment_status === 'lunas' ? 'Lunas' : 'Belum Lunas';
    }

    public function paymentBadge(): string
    {
        return $this->payment_status === 'lunas' ? 'text-bg-success' : 'text-bg-warning';
    }
}

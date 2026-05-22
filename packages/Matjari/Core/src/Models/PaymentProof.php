<?php

namespace Matjari\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PaymentProof extends Model
{
    protected $table = 'matjari_payment_proofs';

    protected $fillable = [
        'order_id', 'store_id', 'customer_id',
        'payment_method', 'amount', 'currency',
        'image_path', 'transaction_reference',
        'transfer_date', 'transfer_time',
        'customer_note', 'status',
        'reviewed_by', 'reviewed_at', 'admin_note',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transfer_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image_path) return null;
        return Storage::url($this->image_path);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}

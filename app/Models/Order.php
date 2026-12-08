<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];
    protected $casts = ['paid_at' => 'datetime'];
    const STAGES = ['pending' => 0, 'processing' => 1, 'ready' => 2, 'done' => 3];

    public function items() { return $this->hasMany(OrderItem::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function stage(): int { return self::STAGES[$this->status] ?? 0; }
    public function isPaid(): bool { return $this->paid_at !== null; }

    /** Terapkan status transaksi dari Midtrans (webhook maupun pengecekan manual). */
    public function applyGateway(string $status, ?string $fraud = null): void
    {
        if ($status === 'settlement' || ($status === 'capture' && $fraud !== 'challenge')) {
            $this->paid_at ??= now();
            if ($this->status === 'pending') $this->status = 'processing';
        } elseif (in_array($status, ['deny', 'cancel', 'expire', 'failure']) && $this->status === 'pending') {
            $this->status = 'cancelled';
            $this->snap_token = null;
        }
        $this->save();
    }
}

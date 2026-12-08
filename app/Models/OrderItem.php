<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $guarded = [];
    protected $casts = ['color' => 'boolean', 'lam' => 'boolean', 'configured' => 'boolean'];

    public function order() { return $this->belongsTo(Order::class); }

    public function calc(): int
    {
        $c = config('printify');
        $rate = $this->color ? $c['price']['color'] : $c['price']['bw'];
        $base = $this->pages * $rate * $c['size_mult'][$this->size] + $c['bind'][$this->bind] + ($this->lam ? $c['lam'] : 0);
        return (int) ($base * $this->copies);
    }
    public function specText(): string { return $this->size.' • '.($this->color ? 'Warna' : 'Hitam Putih').' • '.$this->sides.' Sisi'; }
    public function finText(): string { return config('printify.bind_label')[$this->bind].($this->lam ? ' + Laminating' : ''); }
}

<?php
namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    public function notify(Request $r)
    {
        $p = $r->all();
        $sig = hash('sha512', ($p['order_id'] ?? '').($p['status_code'] ?? '').($p['gross_amount'] ?? '').config('midtrans.server_key'));
        abort_unless(hash_equals($sig, (string) ($p['signature_key'] ?? '')), 403);
        $o = Order::where('payment_ref', $p['order_id'])->first();
        if ($o) $o->applyGateway($p['transaction_status'] ?? '', $p['fraud_status'] ?? null);
        return response()->json(['ok' => true]);
    }
}

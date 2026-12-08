<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    private function mid(): void
    {
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }
    private function own(Order $o): void { abort_unless($o->user_id === auth()->id(), 404); }

    public function index()
    {
        return view('orders.index', ['orders' => Order::where('user_id', auth()->id())->latest()->get()]);
    }

    public function show(Order $order)
    {
        $this->own($order);
        return view('orders.show', ['order' => $order->load('items')]);
    }

    public function pay(Order $order)
    {
        $this->own($order);
        if ($order->status !== 'pending') return response()->json(['message' => 'Pesanan ini tidak menunggu pembayaran.'], 422);
        try {
            if (!$order->snap_token) {
                $this->mid();
                $items = $order->items->map(fn ($i) => [
                    'id' => 'ITEM'.$i->id, 'price' => (int) $i->price, 'quantity' => 1, 'name' => Str::limit($i->original_name, 45, ''),
                ])->values()->all();
                if ($order->delivery_fee) $items[] = ['id' => 'ONGKIR', 'price' => (int) $order->delivery_fee, 'quantity' => 1, 'name' => 'Ongkos kirim'];
                $order->snap_token = \Midtrans\Snap::getSnapToken([
                    'transaction_details' => ['order_id' => $order->payment_ref, 'gross_amount' => (int) $order->total],
                    'item_details' => $items,
                    'customer_details' => ['first_name' => $order->user->name, 'email' => $order->user->email],
                ]);
                $order->save();
            }
            return response()->json(['token' => $order->snap_token]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Gagal membuat pembayaran. Periksa kunci Midtrans di .env.'], 500);
        }
    }

    /** Dipanggil JS tiap beberapa detik. Menyinkronkan status ke Midtrans agar jalan juga di localhost (tanpa webhook). */
    public function status(Order $order)
    {
        $this->own($order);
        if ($order->status === 'pending' && $order->snap_token) {
            try {
                $this->mid();
                $s = (array) \Midtrans\Transaction::status($order->payment_ref);
                $order->applyGateway($s['transaction_status'] ?? '', $s['fraud_status'] ?? null);
            } catch (\Throwable $e) {}
        }
        return response()->json(['status' => $order->status, 'stage' => $order->stage(), 'paid' => $order->isPaid()]);
    }

    /** Hanya untuk uji coba lokal: menandai pesanan lunas tanpa melewati Midtrans. */
    public function simulate(Order $order)
    {
        $this->own($order);
        abort_unless(app()->environment('local') && !config('midtrans.is_production'), 404);
        if ($order->status === 'pending') $order->applyGateway('settlement');
        return redirect()->route('orders.show', $order)->with('ok', 'Pembayaran disimulasikan (khusus uji coba).');
    }

    public function download(OrderItem $item)
    {
        abort_unless(auth()->user()->is_admin || $item->user_id === auth()->id(), 403);
        return Storage::download($item->path, $item->original_name);
    }
}

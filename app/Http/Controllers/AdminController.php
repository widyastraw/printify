<?php
namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', ['orders' => Order::with('user', 'items')->latest()->simplePaginate(20)]);
    }
    public function update(Request $r, Order $order)
    {
        $d = $r->validate(['status' => 'required|in:processing,ready,done']);
        abort_unless($order->isPaid(), 422, 'Pesanan belum dibayar.');
        $order->update($d);
        return back()->with('ok', 'Status '.$order->order_no.' diperbarui.');
    }
}

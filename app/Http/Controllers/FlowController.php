<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FlowController extends Controller
{
    private function mine(OrderItem $i): void { abort_unless($i->user_id === auth()->id() && !$i->order_id, 404); }
    private function cart() { return OrderItem::where('user_id', auth()->id())->whereNull('order_id')->orderBy('id'); }
    private function nextUrl(): string
    {
        $u = $this->cart()->where('configured', false)->first();
        return $u ? route('flow.spec', $u) : route('flow.summary');
    }

    public function upload()
    {
        $items = $this->cart()->get();
        return view('flow.upload', ['items' => $items, 'next' => $items->isEmpty() ? null : $this->nextUrl()]);
    }

    public function store(Request $r)
    {
        $r->validate(
            ['file' => 'required|file|mimes:pdf,doc,docx|max:'.(config('printify.max_mb') * 1024)],
            ['file.mimes' => 'Format harus PDF, DOC, atau DOCX.', 'file.max' => 'Ukuran file maksimal 50 MB.',
             'file.uploaded' => 'Gagal mengunggah. Naikkan upload_max_filesize & post_max_size di php.ini.']
        );
        $f = $r->file('file');
        $item = OrderItem::create([
            'user_id' => auth()->id(),
            'original_name' => $f->getClientOriginalName(),
            'path' => $f->store('uploads/'.auth()->id()),
            'pages' => $this->countPages($f, strtolower($f->getClientOriginalExtension())),
        ]);
        return response()->json(['redirect' => route('flow.spec', $item)]);
    }

    private function countPages($file, string $ext): int
    {
        try {
            if ($ext === 'pdf') {
                return max(1, count((new \Smalot\PdfParser\Parser())->parseFile($file->getRealPath())->getPages()));
            }
            if ($ext === 'docx') {
                $z = new \ZipArchive;
                if ($z->open($file->getRealPath()) === true) {
                    $x = $z->getFromName('docProps/app.xml');
                    $z->close();
                    if ($x && preg_match('/<Pages>(\d+)<\/Pages>/', $x, $m)) return max(1, (int) $m[1]);
                }
            }
        } catch (\Throwable $e) {}
        return max(1, (int) round($file->getSize() / 40000)); // estimasi; pengguna bisa mengoreksi di langkah berikutnya
    }

    public function spec(OrderItem $item) { $this->mine($item); return view('flow.spec', compact('item')); }

    public function saveSpec(Request $r, OrderItem $item)
    {
        $this->mine($item);
        $d = $r->validate([
            'pages' => 'required|integer|min:1|max:5000',
            'size' => 'required|in:A4,F4,A3',
            'sides' => 'required|in:1,2',
            'copies' => 'required|integer|min:1|max:500',
            'bind' => 'required|in:none,lem,spiral',
        ]);
        $item->fill($d + ['color' => $r->boolean('color'), 'lam' => $r->boolean('lam'), 'configured' => true]);
        $item->price = $item->calc();
        $item->save();
        return redirect($this->nextUrl());
    }

    public function destroy(OrderItem $item)
    {
        $this->mine($item);
        Storage::delete($item->path);
        $item->delete();
        return back();
    }

    public function summary()
    {
        $items = $this->cart()->where('configured', true)->get();
        if ($items->isEmpty()) return redirect()->route('flow.upload');
        return view('flow.summary', ['items' => $items, 'fee' => config('printify.delivery_fee')]);
    }

    public function checkout(Request $r)
    {
        $d = $r->validate(['method' => 'required|in:pickup,delivery', 'address' => 'required_if:method,delivery|nullable|string|max:500']);
        $items = $this->cart()->where('configured', true)->get();
        abort_if($items->isEmpty(), 404);

        $order = DB::transaction(function () use ($d, $items) {
            $sub = (int) $items->sum('price');
            $fee = $d['method'] === 'delivery' ? config('printify.delivery_fee') : 0;
            $o = Order::create([
                'user_id' => auth()->id(), 'order_no' => 'TMP'.Str::random(10), 'method' => $d['method'],
                'address' => $d['method'] === 'delivery' ? $d['address'] : null,
                'subtotal' => $sub, 'delivery_fee' => $fee, 'total' => $sub + $fee,
            ]);
            $no = 'PRT'.str_pad($o->id, 5, '0', STR_PAD_LEFT);
            $o->update(['order_no' => $no, 'payment_ref' => $no.'-'.Str::upper(Str::random(5))]);
            OrderItem::whereIn('id', $items->pluck('id'))->update(['order_id' => $o->id]);
            return $o;
        });
        return redirect()->route('orders.show', $order);
    }
}

<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Support\Pricing;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Menu: Beranda
    public function dashboard(Request $r)
    {
        $me = $r->user();
        $done = $me->doneCount();
        return view('customer.dashboard', [
            'tier' => User::tierFor($done),
            'done' => $done,
            'active' => $me->orders()->with('courier')->whereIn('status', ['pending', 'accepted'])->latest()->get(),
            'hematDone' => $me->orders()->where('status', 'delivered')->where('option', 'hemat')->count(),
            'total' => $me->orders()->count(),
        ]);
    }

    // Menu: Pesan antar
    public function order()
    {
        $slot = Pricing::nextSlot();
        return view('customer.order', ['slot' => $slot, 'window' => Pricing::window($slot)]);
    }

    // Menu: Riwayat
    public function history(Request $r)
    {
        return view('customer.history', ['orders' => $r->user()->orders()->with('courier')->latest()->get()]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'item' => 'required|string|max:120',
            'pickup' => 'required|string|max:200',
            'destination' => 'required|string|max:200',
            'option' => 'required|in:instan,hemat',
        ]);
        $tier = User::tierFor($r->user()->doneCount());
        $r->user()->orders()->create($data + [
            'fee' => Pricing::fee($data['option']),
            'priority' => $tier['level'],
            'pickup_slot' => $data['option'] === 'hemat' ? Pricing::nextSlot() : null,
        ]);
        return redirect()->route('customer.history')->with('ok', 'Pesanan dibuat. Pantau statusnya di sini.');
    }

    public function rate(Request $r, Order $order)
    {
        abort_unless($order->customer_id === $r->user()->id && $order->status === 'delivered' && !$order->rating, 403);
        $order->update(['rating' => $r->validate(['rating' => 'required|integer|between:1,5'])['rating']]);
        return back()->with('ok', 'Terima kasih, penilaianmu tersimpan.');
    }
}

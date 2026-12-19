<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    // Rekap 7 hari: pendapatan - biaya energi = bersih, plus penanda ramai/sepi
    private function recap(User $me)
    {
        $deliveredBy = fn ($day) => $me->deliveries()->where('status', 'delivered')->whereDate('delivered_at', $day);
        return collect(range(0, 6))->map(function ($i) use ($me, $deliveredBy) {
            $d = today()->subDays($i);
            $n = $deliveredBy($d)->count();
            $income = (int) $deliveredBy($d)->sum('fee');
            $cost = (int) $me->expenses()->whereDate('spent_on', $d)->sum('amount');
            return ['date' => $d, 'count' => $n, 'income' => $income, 'cost' => $cost, 'net' => $income - $cost, 'busy' => $n >= 5];
        });
    }

    private function needsReminder(User $me, array $todayRow): bool
    {
        return now()->hour >= $me->reminder_hour && $todayRow['cost'] === 0;
    }

    private function board()
    {
        $monthDone = fn ($q) => $q->where('status', 'delivered')
            ->whereMonth('delivered_at', now()->month)->whereYear('delivered_at', now()->year);
        return User::where('role', 'courier')
            ->withCount(['deliveries as done' => $monthDone])
            ->withAvg(['deliveries as rating_avg' => fn ($q) => $q->where('status', 'delivered')], 'rating')
            ->orderByDesc('done')->orderBy('name')->get();
    }

    private function batches()
    {
        return Order::where('status', 'pending')->where('option', 'hemat')
            ->orderBy('pickup_slot')->get()->groupBy(fn ($o) => $o->pickup_slot->format('Y-m-d H:i'));
    }

    private function instan()
    {
        // prioritas tier tertinggi dulu, lalu yang paling lama menunggu
        return Order::with('customer')->where('status', 'pending')->where('option', 'instan')
            ->orderByDesc('priority')->orderBy('created_at')->get();
    }

    // Menu: Beranda
    public function dashboard(Request $r)
    {
        $me = $r->user();
        $todayRow = $this->recap($me)->first();
        $board = $this->board();
        return view('courier.dashboard', [
            'todayRow' => $todayRow,
            'needsReminder' => $this->needsReminder($me, $todayRow),
            'active' => $me->deliveries()->with('customer')->where('status', 'accepted')->get(),
            'instanCount' => $this->instan()->count(),
            'batchCount' => $this->batches()->count(),
            'board' => $board->take(10),
            'rank' => $board->search(fn ($k) => $k->id === $me->id) + 1,
            'riders' => $board->count(),
        ]);
    }

    // Menu: Tugas
    public function tasks()
    {
        return view('courier.tasks', ['instan' => $this->instan(), 'batches' => $this->batches()]);
    }

    // Menu: Catat biaya
    public function expenses(Request $r)
    {
        $me = $r->user();
        $todayRow = $this->recap($me)->first();
        return view('courier.expenses', [
            'needsReminder' => $this->needsReminder($me, $todayRow),
            'today' => $todayRow['cost'],
            'month' => (int) $me->expenses()->whereMonth('spent_on', now()->month)->whereYear('spent_on', now()->year)->sum('amount'),
            'expenses' => $me->expenses()->latest('spent_on')->latest('id')->take(15)->get(),
        ]);
    }

    // Menu: Rekap
    public function recapPage(Request $r)
    {
        return view('courier.recap', ['recap' => $this->recap($r->user())]);
    }

    public function settingsUpdate(Request $r)
    {
        $r->user()->update($r->validate([
            'vehicle_type' => 'required|in:bensin,listrik',
            'kwh_rate' => 'required|integer|min:0|max:100000',
            'reminder_hour' => 'required|integer|between:0,23',
        ]));
        return back()->with('ok', 'Pengaturan disimpan.');
    }

    public function accept(Request $r, Order $order)
    {
        $ok = Order::where('id', $order->id)->where('status', 'pending')
            ->update(['status' => 'accepted', 'courier_id' => $r->user()->id]);
        return back()->with($ok ? 'ok' : 'err', $ok ? 'Pesanan diambil. Lihat di Beranda.' : 'Pesanan sudah diambil kurir lain.');
    }

    public function acceptBatch(Request $r)
    {
        $slot = $r->validate(['slot' => 'required|date_format:Y-m-d H:i'])['slot'];
        $n = Order::where('status', 'pending')->where('option', 'hemat')->where('pickup_slot', $slot . ':00')
            ->update(['status' => 'accepted', 'courier_id' => $r->user()->id]);
        return back()->with($n ? 'ok' : 'err', $n ? "$n paket gabungan diambil. Lihat di Beranda." : 'Tugas gabungan ini sudah diambil kurir lain.');
    }

    public function deliver(Request $r, Order $order)
    {
        abort_unless($order->courier_id === $r->user()->id && $order->status === 'accepted', 403);
        $order->update(['status' => 'delivered', 'delivered_at' => now()]);
        return back()->with('ok', 'Pesanan selesai diantar.');
    }

    public function storeExpense(Request $r)
    {
        $r->validate([
            'spent_on' => 'nullable|date',
            'category' => 'required|in:BBM,Charging,Servis,Lainnya',
            'amount' => 'required_without:kwh|nullable|integer|min:1',
            'kwh' => 'nullable|numeric|min:0.1',
            'via' => 'nullable|in:cepat,manual,foto,kwh',
            'note' => 'nullable|string|max:120',
            'receipt' => 'nullable|image|max:4096',
        ]);
        $me = $r->user();
        $amount = $r->filled('kwh') ? (int) round($r->kwh * $me->kwh_rate) : (int) $r->amount; // kWh -> rupiah
        $via = $r->filled('kwh') ? 'kwh' : ($r->hasFile('receipt') ? 'foto' : ($r->input('via') ?: 'manual'));
        $me->expenses()->create([
            'spent_on' => $r->input('spent_on') ?: today(),
            'category' => $r->filled('kwh') ? 'Charging' : $r->category,
            'amount' => $amount, 'kwh' => $r->kwh, 'via' => $via, 'note' => $r->note,
            'receipt_path' => $r->file('receipt')?->store('receipts', 'public'),
        ]);
        return back()->with('ok', 'Biaya tercatat dan tersimpan.');
    }
}

<?php
namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $hemat = Order::where('status', 'delivered')->where('option', 'hemat');
        return view('admin.dashboard', [
            'stats' => [
                'Customer' => User::where('role', 'customer')->count(),
                'Kurir' => User::where('role', 'courier')->count(),
                'Pesanan menunggu' => Order::where('status', 'pending')->count(),
                'Pesanan selesai' => Order::where('status', 'delivered')->count(),
            ],
            'hematCount' => (clone $hemat)->count(),
            'hematSaved' => (clone $hemat)->count() * \App\Support\Pricing::HEMAT_DISCOUNT,
            'energyCost' => (int) Expense::whereMonth('spent_on', now()->month)->whereYear('spent_on', now()->year)->sum('amount'),
            'slots' => Order::where('status', 'pending')->where('option', 'hemat')->orderBy('pickup_slot')->get()
                ->groupBy(fn ($o) => $o->pickup_slot->format('Y-m-d H:i')),
            'instanPending' => Order::where('status', 'pending')->where('option', 'instan')->count(),
            'orders' => Order::with(['customer', 'courier'])->latest()->take(30)->get(),
            'users' => User::where('role', '!=', 'admin')->orderBy('role')->orderBy('name')->get(),
        ]);
    }

    public function cancel(Order $order)
    {
        if (in_array($order->status, ['pending', 'accepted'])) $order->update(['status' => 'cancelled']);
        return back()->with('ok', 'Pesanan dibatalkan.');
    }

    public function destroyUser(User $user)
    {
        abort_if($user->role === 'admin', 403);
        $user->delete();
        return back()->with('ok', 'Akun dihapus.');
    }
}

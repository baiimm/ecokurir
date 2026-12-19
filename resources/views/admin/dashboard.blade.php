@extends('layout')
@section('content')
@use('App\Support\Pricing')
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
  @foreach($stats as $label => $n)
    <div class="bg-white border border-line rounded-lg p-4"><p class="font-display font-extrabold text-3xl">{{ $n }}</p><p class="text-sm text-ink/70">{{ $label }}</p></div>
  @endforeach
</div>
<div class="grid md:grid-cols-2 gap-4 mb-6">
  <div class="bg-leaf text-white rounded-lg p-4"><p class="text-sm text-white/80">Dampak pengiriman Hemat</p>
    <p class="font-display font-extrabold text-3xl">{{ $hematCount }} paket · {{ Pricing::rp($hematSaved) }}</p><p class="text-sm text-white/80">total potongan ongkir yang diterima pembeli</p></div>
  <div class="bg-white border border-line rounded-lg p-4"><p class="text-sm text-ink/70">Biaya energi kurir bulan ini</p>
    <p class="font-display font-extrabold text-3xl">{{ Pricing::rp($energyCost) }}</p><p class="text-sm text-ink/70">{{ $instanPending }} pesanan Instan menunggu kurir</p></div>
</div>

<section class="bg-white border border-line rounded-lg p-5 mb-6 overflow-x-auto">
  <h2 class="font-display font-extrabold text-xl mb-3">Slot jemput gabungan</h2>
  <table class="w-full text-sm"><thead class="text-left text-ink/60"><tr><th class="py-1">Jemput</th><th>Batas masuk</th><th>Paket menunggu</th></tr></thead><tbody>
  @forelse($slots as $key => $g) @php $s = \Illuminate\Support\Carbon::parse($key); @endphp
    <tr class="border-t border-line"><td class="py-2">{{ $s->translatedFormat('D d M') }} {{ $s->format('H.i') }}</td><td>{{ Pricing::cutoff($s)->format('H.i') }}</td><td class="font-semibold">{{ $g->count() }} paket</td></tr>
  @empty<tr><td colspan="3" class="py-2 text-ink/70">Tidak ada paket Hemat yang menunggu.</td></tr>@endforelse
  </tbody></table>
</section>

<div class="grid lg:grid-cols-2 gap-6">
  <section class="bg-white border border-line rounded-lg p-5 overflow-x-auto">
    <h2 class="font-display font-extrabold text-xl mb-3">Pesanan terbaru</h2>
    <table class="w-full text-sm"><thead class="text-left text-ink/60"><tr><th class="py-1">Barang</th><th>Customer</th><th>Kurir</th><th>Jenis</th><th>Status</th><th></th></tr></thead><tbody>
    @foreach($orders as $o)
      <tr class="border-t border-line"><td class="py-2">{{ $o->item }}</td><td>{{ $o->customer->name }}</td><td>{{ $o->courier->name ?? '-' }}</td><td>{{ ucfirst($o->option) }}</td><td>{{ $o->status }}</td>
        <td>@if(in_array($o->status, ['pending','accepted']))
          <form method="POST" action="{{ route('admin.cancel', $o) }}" onsubmit="return confirm('Batalkan pesanan ini?')">@csrf<button class="text-red-700 font-semibold">Batalkan</button></form>@endif</td></tr>
    @endforeach</tbody></table>
  </section>
  <section class="bg-white border border-line rounded-lg p-5 overflow-x-auto">
    <h2 class="font-display font-extrabold text-xl mb-3">Akun pengguna</h2>
    <table class="w-full text-sm"><thead class="text-left text-ink/60"><tr><th class="py-1">Nama</th><th>Email</th><th>Role</th><th></th></tr></thead><tbody>
    @foreach($users as $u)
      <tr class="border-t border-line"><td class="py-2"><span class="flex items-center gap-2">@include('partials.avatar', ['u' => $u, 'size' => 'h-7 w-7 text-xs']){{ $u->name }}</span></td><td>{{ $u->email }}</td><td>{{ $u->role === 'courier' ? 'Kurir' : 'Customer' }}</td>
        <td><form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus akun ini?')">@csrf @method('DELETE')<button class="text-red-700 font-semibold">Hapus</button></form></td></tr>
    @endforeach</tbody></table>
  </section>
</div>
@endsection

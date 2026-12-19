@extends('layout')
@section('content')
@use('App\Support\Pricing')
<div class="grid lg:grid-cols-5 gap-6">
  <section class="lg:col-span-2 space-y-6">
    <div class="bg-harbor text-white rounded-lg p-5">
      <div class="flex items-center gap-3 mb-4">@include('partials.avatar', ['u' => auth()->user(), 'size' => 'h-12 w-12 text-lg'])<div><p class="font-semibold">{{ auth()->user()->name }}</p><p class="text-xs text-white/70">Customer</p></div></div>
      <p class="text-sm text-white/70">Prioritas antar kamu</p>
      <p class="font-display font-extrabold text-4xl text-signal mt-1">{{ $tier['name'] }}</p>
      <p class="text-sm mt-2">{{ $done }} pesanan selesai.
        @if($tier['next']) {{ $tier['next'] - $done }} pesanan lagi untuk naik tier. @else Kamu di tier tertinggi. @endif</p>
      @if($tier['next'])<div class="h-2 bg-white/20 rounded mt-3"><div class="h-2 bg-signal rounded" style="width: {{ min(100, $done / $tier['next'] * 100) }}%"></div></div>@endif
      <p class="text-xs text-white/60 mt-3">Pesanan Instan dari tier lebih tinggi dilihat kurir lebih dulu. Bronze mulai 0, Silver 5, Gold 15 pesanan selesai.</p>
    </div>
    <div class="grid grid-cols-2 gap-4">
      <div class="bg-white border border-line rounded-lg p-4"><p class="font-display font-extrabold text-3xl">{{ $total }}</p><p class="text-sm text-ink/70">Total pesanan</p></div>
      <div class="bg-white border border-line rounded-lg p-4"><p class="font-display font-extrabold text-3xl text-leaf">{{ Pricing::rp($hematDone * Pricing::HEMAT_DISCOUNT) }}</p><p class="text-sm text-ink/70">Hemat dari {{ $hematDone }} pengiriman Hemat</p></div>
    </div>
    <a href="{{ route('customer.order') }}" class="block text-center rounded bg-signal text-ink font-bold py-3">Pesan antar sekarang</a>
  </section>

  <section class="lg:col-span-3 bg-white border border-line rounded-lg p-5">
    <div class="flex items-baseline justify-between mb-2"><h2 class="font-display font-extrabold text-xl">Pesanan yang sedang berjalan</h2>
      <a href="{{ route('customer.history') }}" class="text-sm underline">Semua riwayat</a></div>
    @forelse($active as $o)
      <div class="border-t border-line py-4">
        <p class="font-semibold">{{ $o->item }}
          <span class="ml-1 text-xs font-semibold rounded px-2 py-0.5 {{ $o->option==='hemat' ? 'bg-leaf/15 text-leaf' : 'bg-signal/25 text-amber-900' }}">{{ $o->option === 'hemat' ? 'Hemat' : 'Instan' }}</span></p>
        <p class="text-sm text-ink/70">{{ $o->pickup }} ke {{ $o->destination }}</p>
        @include('partials.timeline', ['o' => $o])
      </div>
    @empty
      <p class="text-sm text-ink/70">Tidak ada pesanan berjalan. Buka menu Pesan antar untuk membuat pesanan baru.</p>
    @endforelse
  </section>
</div>
@endsection

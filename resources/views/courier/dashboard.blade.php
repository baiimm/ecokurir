@extends('layout')
@section('content')
@use('App\Support\Pricing')
@if($needsReminder)
  <div class="mb-4 rounded border border-signal bg-signal/15 px-4 py-2 text-sm">Belum ada biaya tercatat hari ini. <a class="underline font-semibold" href="{{ route('courier.expenses') }}">Catat sekarang</a> supaya rekap bersihmu akurat.</div>
@endif
<section class="bg-harbor text-white rounded-lg p-6 mb-6 grid md:grid-cols-3 gap-4 items-end">
  <div class="md:col-span-2">
    <p class="text-sm text-white/70">Penghasilan bersih hari ini</p>
    <p class="font-display font-extrabold text-5xl md:text-6xl text-signal">{{ Pricing::rp($todayRow['net']) }}</p>
    <p class="text-sm mt-1">{{ Pricing::rp($todayRow['income']) }} pendapatan antar, dikurangi {{ Pricing::rp($todayRow['cost']) }} biaya energi. {{ $todayRow['count'] }} paket selesai.</p>
  </div>
  <p class="text-xs text-white/60">Catatan biaya tersimpan di akunmu dan hanya dipakai untuk rekapmu sendiri, bukan untuk mengawasi.</p>
</section>

<div class="grid sm:grid-cols-3 gap-4 mb-6">
  <a href="{{ route('courier.tasks') }}" class="bg-white border border-line rounded-lg p-4 hover:border-harbor"><p class="font-display font-extrabold text-3xl">{{ $instanCount }}</p><p class="text-sm text-ink/70">Antrean Instan menunggu</p></a>
  <a href="{{ route('courier.tasks') }}" class="bg-white border border-line rounded-lg p-4 hover:border-harbor"><p class="font-display font-extrabold text-3xl">{{ $batchCount }}</p><p class="text-sm text-ink/70">Tugas gabungan tersedia</p></a>
  <a href="#peringkat" class="bg-white border border-line rounded-lg p-4 hover:border-harbor"><p class="font-display font-extrabold text-3xl">#{{ $rank }} <span class="text-base font-normal text-ink/60">dari {{ $riders }}</span></p><p class="text-sm text-ink/70">Peringkat bulan ini</p></a>
</div>

<section class="bg-white border border-line rounded-lg p-5">
  <h2 class="font-display font-extrabold text-xl mb-1">Sedang kamu antar</h2>
  @forelse($active as $o)
    <div class="border-t border-line py-3 flex justify-between gap-3 items-center">
      <div><p class="font-semibold">{{ $o->item }} <span class="text-sm font-normal text-ink/60">untuk {{ $o->customer->name }}</span></p>
        <p class="text-sm text-ink/70">{{ $o->pickup }} ke {{ $o->destination }} · {{ Pricing::rp($o->fee) }}</p></div>
      <form method="POST" action="{{ route('courier.deliver', $o) }}">@csrf<button class="rounded bg-leaf text-white font-semibold px-4 py-2">Selesai</button></form>
    </div>
  @empty<p class="text-sm text-ink/70 mt-2">Tidak ada pesanan aktif. Ambil tugas lewat menu Tugas.</p>@endforelse
</section>

<section id="peringkat" class="mt-6 bg-harbor text-white rounded-lg p-6">
  <h2 class="font-display font-extrabold text-xl mb-1">Peringkat kurir bulan ini</h2>
  <p class="text-sm text-white/70 mb-4">Berdasarkan jumlah pesanan selesai bulan {{ now()->translatedFormat('F Y') }}.</p>
  <ol class="space-y-2">
    @foreach($board as $i => $k)
      <li class="flex items-center justify-between gap-3 rounded px-3 py-2 {{ $k->id === auth()->id() ? 'bg-signal text-ink font-bold' : 'bg-white/10' }}">
        <span class="flex items-center gap-3"><span class="w-5 text-right">{{ $i + 1 }}</span>@include('partials.avatar', ['u' => $k, 'size' => 'h-9 w-9 text-sm']) {{ $k->name }}</span>
        <span>{{ $k->done }} antar{{ $k->rating_avg ? ' · ★ ' . number_format($k->rating_avg, 1) : '' }}</span></li>
    @endforeach
  </ol>
</section>
@endsection

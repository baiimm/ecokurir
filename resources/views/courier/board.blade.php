@extends('layout')
@section('content')
<section class="max-w-xl mx-auto bg-harbor text-white rounded-lg p-6">
  <h1 class="font-display font-extrabold text-2xl mb-1">Peringkat kurir bulan ini</h1>
  <p class="text-sm text-white/70 mb-4">Berdasarkan jumlah pesanan selesai bulan {{ now()->translatedFormat('F Y') }}.</p>
  <ol class="space-y-2">
    @foreach($board as $i => $k)
      <li class="flex items-center justify-between rounded px-3 py-2.5 {{ $k->id === auth()->id() ? 'bg-signal text-ink font-bold' : 'bg-white/10' }}">
        <span>{{ $i + 1 }}. {{ $k->name }}</span>
        <span>{{ $k->done }} antar{{ $k->rating_avg ? ' · ★ ' . number_format($k->rating_avg, 1) : '' }}</span></li>
    @endforeach
  </ol>
</section>
@endsection

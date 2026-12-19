@extends('layout')
@section('content')
@use('App\Support\Pricing')
@php $tierName = [1=>'Bronze',2=>'Silver',3=>'Gold']; $tierCls = [1=>'border-amber-700',2=>'border-slate-400',3=>'border-signal']; @endphp
<div class="grid lg:grid-cols-2 gap-6">
  <div class="bg-white border border-line rounded-lg p-5">
    <h2 class="font-display font-extrabold text-xl mb-1">Tugas gabungan (Hemat)</h2>
    <p class="text-xs text-ink/60 mb-2">Satu jemputan, banyak titik antar. Cek estimasi bersih sebelum menerima.</p>
    @forelse($batches as $key => $group)
      @php $slot = \Illuminate\Support\Carbon::parse($key); $n = $group->count(); $pay = $group->sum('fee'); $fuel = Pricing::estFuel($n); @endphp
      <div class="border border-line rounded-lg p-4 mb-3 flex justify-between items-start gap-3">
        <div><p class="font-semibold">Jemput {{ $slot->translatedFormat('D d M') }} {{ $slot->format('H.i') }} · {{ $n }} paket</p>
          <p class="text-sm text-ink/70">Jemput + antar ke {{ $n }} titik · batas masuk {{ Pricing::cutoff($slot)->format('H.i') }}</p>
          <p class="text-sm mt-1">{{ Pricing::rp($pay) }} − est. BBM {{ Pricing::rp($fuel) }} = <strong>{{ Pricing::rp($pay - $fuel) }}</strong> bersih</p></div>
        <form method="POST" action="{{ route('courier.batch.accept') }}">@csrf<input type="hidden" name="slot" value="{{ $key }}">
          <button class="rounded bg-leaf text-white font-semibold px-4 py-2">Terima</button></form>
      </div>
    @empty<p class="text-sm text-ink/70">Belum ada tugas gabungan.</p>@endforelse
  </div>
  <div class="bg-white border border-line rounded-lg p-5">
    <h2 class="font-display font-extrabold text-xl mb-1">Antrean Instan</h2>
    <p class="text-xs text-ink/60 mb-2">Urut dari prioritas customer tertinggi, lalu yang paling lama menunggu.</p>
    @forelse($instan as $o)
      <div class="border-t border-line py-3 pl-3 border-l-4 {{ $tierCls[$o->priority] }} flex justify-between gap-3 items-center">
        <div><p class="font-semibold">{{ $o->item }} <span class="text-xs font-semibold rounded bg-mist px-2 py-0.5">{{ $tierName[$o->priority] }}</span></p>
          <p class="text-sm text-ink/70">{{ $o->pickup }} ke {{ $o->destination }} · {{ Pricing::rp($o->fee) }}</p></div>
        <form method="POST" action="{{ route('courier.accept', $o) }}">@csrf<button class="rounded bg-harbor text-white font-semibold px-4 py-2">Ambil</button></form>
      </div>
    @empty<p class="text-sm text-ink/70 mt-2">Antrean kosong. Cek lagi sebentar.</p>@endforelse
  </div>
</div>
@endsection

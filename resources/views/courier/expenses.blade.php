@extends('layout')
@section('content')
@use('App\Support\Pricing')
@php $me = auth()->user(); @endphp
@if($needsReminder)
  <div class="mb-4 rounded border border-signal bg-signal/15 px-4 py-2 text-sm">Belum ada biaya tercatat hari ini. Catat dulu supaya rekap bersihmu akurat.</div>
@endif
<div class="grid lg:grid-cols-2 gap-6">
  <div class="bg-white border border-line rounded-lg p-5">
    <h1 class="font-display font-extrabold text-2xl mb-3">Catat biaya</h1>
    <p class="text-xs text-ink/60 mb-1">Nominal cepat</p>
    <div class="grid grid-cols-4 gap-2 mb-5">
      @foreach([['+10rb','BBM',10000],['+20rb','BBM',20000],['+30rb','BBM',30000],['+Cas','Charging',15000]] as [$l,$c,$a])
        <form method="POST" action="{{ route('courier.expenses.store') }}">@csrf
          <input type="hidden" name="category" value="{{ $c }}"><input type="hidden" name="amount" value="{{ $a }}"><input type="hidden" name="via" value="cepat">
          <button class="w-full rounded bg-signal text-ink font-bold py-4 text-lg">{{ $l }}</button></form>
      @endforeach
    </div>
    <form method="POST" action="{{ route('courier.expenses.store') }}" enctype="multipart/form-data" class="space-y-2" x-data="{ mode: '{{ $me->vehicle_type === 'listrik' ? 'kwh' : 'nominal' }}' }">@csrf
      <div class="flex gap-1 text-sm">
        <button type="button" @click="mode='nominal'" :class="mode==='nominal' ? 'bg-harbor text-white' : 'bg-mist'" class="rounded px-3 py-1.5">Ketik nominal</button>
        <button type="button" @click="mode='kwh'" :class="mode==='kwh' ? 'bg-harbor text-white' : 'bg-mist'" class="rounded px-3 py-1.5">Isi daya (kWh)</button>
      </div>
      <div x-show="mode==='nominal'" class="space-y-2">
        <select name="category" class="w-full rounded border border-line px-3 py-2 text-sm"><option>BBM</option><option>Charging</option><option>Servis</option><option>Lainnya</option></select>
        <input type="number" name="amount" min="1" placeholder="Nominal (Rp)" class="w-full rounded border border-line px-3 py-2 text-sm">
      </div>
      <div x-show="mode==='kwh'" x-cloak><input type="number" step="0.1" min="0.1" name="kwh" placeholder="kWh (tarif {{ Pricing::rp($me->kwh_rate) }}/kWh)" class="w-full rounded border border-line px-3 py-2 text-sm" :disabled="mode!=='kwh'"></div>
      <label class="block text-sm">Foto struk (opsional)<input type="file" name="receipt" accept="image/*" capture="environment" class="mt-1 block w-full text-sm"></label>
      <input name="note" placeholder="Catatan (opsional)" class="w-full rounded border border-line px-3 py-2 text-sm">
      <button class="w-full rounded bg-harbor text-white font-semibold py-2.5">Simpan biaya</button>
    </form>
  </div>
  <div class="bg-white border border-line rounded-lg p-5">
    <div class="grid grid-cols-2 gap-4 mb-4">
      <div class="bg-mist rounded p-3"><p class="font-display font-extrabold text-2xl">{{ Pricing::rp($today) }}</p><p class="text-sm text-ink/70">Hari ini</p></div>
      <div class="bg-mist rounded p-3"><p class="font-display font-extrabold text-2xl">{{ Pricing::rp($month) }}</p><p class="text-sm text-ink/70">Bulan ini</p></div>
    </div>
    <h2 class="font-display font-extrabold text-xl mb-1">Catatan terakhir</h2>
    <ul class="text-sm divide-y divide-line">
      @forelse($expenses as $e)<li class="py-2 flex justify-between"><span>{{ $e->spent_on->format('d M') }} {{ $e->category }}@if($e->kwh) ({{ $e->kwh }} kWh)@endif
        @if($e->receipt_path)<a class="underline text-xs" target="_blank" href="{{ asset('storage/'.$e->receipt_path) }}">struk</a>@endif</span><span>{{ Pricing::rp($e->amount) }}</span></li>
      @empty<li class="py-2 text-ink/70">Belum ada catatan biaya.</li>@endforelse
    </ul>
  </div>
</div>
<form method="POST" action="{{ route('courier.settings.update') }}" class="mt-6 bg-white border border-line rounded-lg p-5 grid md:grid-cols-4 gap-3 items-end">@csrf
  <h2 class="font-display font-extrabold text-xl md:col-span-4">Pengaturan biaya</h2>
  <label class="block text-sm font-medium">Kendaraan
    <select name="vehicle_type" class="mt-1 w-full rounded border border-line px-3 py-2"><option value="bensin" @selected($me->vehicle_type==='bensin')>Bensin</option><option value="listrik" @selected($me->vehicle_type==='listrik')>Listrik</option></select></label>
  <label class="block text-sm font-medium">Tarif per kWh (Rp)<input type="number" name="kwh_rate" value="{{ $me->kwh_rate }}" class="mt-1 w-full rounded border border-line px-3 py-2"></label>
  <label class="block text-sm font-medium">Jam pengingat malam (0-23)<input type="number" name="reminder_hour" min="0" max="23" value="{{ $me->reminder_hour }}" class="mt-1 w-full rounded border border-line px-3 py-2"></label>
  <button class="rounded bg-mist font-semibold py-2.5 hover:bg-line">Simpan</button>
</form>
@endsection

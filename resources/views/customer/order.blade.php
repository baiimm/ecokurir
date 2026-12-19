@extends('layout')
@section('content')
@use('App\Support\Pricing')
<form method="POST" action="{{ route('customer.orders.store') }}" x-data="{ opt: 'hemat' }" class="max-w-2xl mx-auto bg-white border border-line rounded-lg overflow-hidden">@csrf
  <div class="p-6 space-y-4">
    <h1 class="font-display font-extrabold text-2xl">Pesan antar</h1>
    <label class="block text-sm font-medium">Barang<input name="item" value="{{ old('item') }}" required class="mt-1 w-full rounded border border-line px-3 py-2"></label>
    <div class="grid sm:grid-cols-2 gap-4">
      <label class="block text-sm font-medium">Alamat jemput<input name="pickup" value="{{ old('pickup') }}" required class="mt-1 w-full rounded border border-line px-3 py-2"></label>
      <label class="block text-sm font-medium">Alamat tujuan<input name="destination" value="{{ old('destination') }}" required class="mt-1 w-full rounded border border-line px-3 py-2"></label>
    </div>
    <fieldset class="space-y-2 pt-1"><legend class="text-sm font-medium mb-1">Pilih pengiriman</legend>
      <label class="block cursor-pointer rounded border-2 p-3" :class="opt==='instan' ? 'border-harbor bg-mist' : 'border-line'">
        <input type="radio" name="option" value="instan" x-model="opt" class="sr-only">
        <span class="flex justify-between font-semibold"><span>Instan</span><span>{{ Pricing::rp(Pricing::fee('instan')) }}</span></span>
        <span class="text-xs text-ink/65">Dijemput langsung oleh kurir terdekat.</span></label>
      <label class="block cursor-pointer rounded border-2 p-3" :class="opt==='hemat' ? 'border-leaf bg-leaf/5' : 'border-line'">
        <input type="radio" name="option" value="hemat" x-model="opt" class="sr-only">
        <span class="flex justify-between font-semibold"><span>Hemat</span><span>{{ Pricing::rp(Pricing::fee('hemat')) }} <span class="text-leaf text-sm">(potongan {{ Pricing::rp(Pricing::HEMAT_DISCOUNT) }})</span></span></span>
        <span class="block text-sm">Tiba {{ $slot->translatedFormat('l') }} {{ $window }}</span>
        <span class="block text-xs text-ink/65">± 1 perjalanan kurir lebih sedikit (perkiraan). Lebih murah karena dijemput bersama pesanan searah. Batas masuk {{ Pricing::cutoff($slot)->format('H.i') }} untuk jemput {{ $slot->format('H.i') }}.</span></label>
    </fieldset>
  </div>
  <div class="sticky bottom-0 border-t border-line bg-white px-6 py-3 flex items-center justify-between gap-3">
    <p class="text-sm" x-show="opt==='hemat'">Tiba {{ $slot->translatedFormat('l') }} {{ $window }} · hemat {{ Pricing::rp(Pricing::HEMAT_DISCOUNT) }}</p>
    <p class="text-sm" x-show="opt==='instan'" x-cloak>Dijemput langsung · {{ Pricing::rp(Pricing::fee('instan')) }}</p>
    <button class="rounded bg-signal text-ink font-bold px-6 py-2.5 shrink-0">Pesan</button>
  </div>
</form>
@endsection

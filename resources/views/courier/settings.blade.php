@extends('layout')
@section('content')
@php $me = auth()->user(); @endphp
<form method="POST" action="{{ route('courier.settings.update') }}" class="max-w-md mx-auto bg-white border border-line rounded-lg p-6 space-y-3">@csrf
  <h1 class="font-display font-extrabold text-2xl">Pengaturan awal</h1>
  <p class="text-sm text-ink/70">Cukup diisi sekali. Layar Catat biaya jadi lebih ringkas.</p>
  <label class="block text-sm font-medium">Kendaraan
    <select name="vehicle_type" class="mt-1 w-full rounded border border-line px-3 py-2"><option value="bensin" @selected($me->vehicle_type==='bensin')>Bensin</option><option value="listrik" @selected($me->vehicle_type==='listrik')>Listrik</option></select></label>
  <label class="block text-sm font-medium">Tarif listrik per kWh (Rp)<input type="number" name="kwh_rate" value="{{ $me->kwh_rate }}" class="mt-1 w-full rounded border border-line px-3 py-2"></label>
  <label class="block text-sm font-medium">Jam pengingat malam (0-23)<input type="number" name="reminder_hour" min="0" max="23" value="{{ $me->reminder_hour }}" class="mt-1 w-full rounded border border-line px-3 py-2"></label>
  <button class="w-full rounded bg-harbor text-white font-semibold py-2.5">Simpan pengaturan</button>
</form>
@endsection

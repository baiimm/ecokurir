@extends('layout')
@section('content')
@use('App\Support\Pricing')
<section class="max-w-3xl mx-auto bg-white border border-line rounded-lg p-5">
  <h1 class="font-display font-extrabold text-2xl mb-2">Riwayat pesanan</h1>
  @forelse($orders as $o)
    <div class="border-t border-line py-4">
      <div class="flex justify-between gap-3">
        <div><p class="font-semibold">{{ $o->item }}
            <span class="ml-1 text-xs font-semibold rounded px-2 py-0.5 {{ $o->option==='hemat' ? 'bg-leaf/15 text-leaf' : 'bg-signal/25 text-amber-900' }}">{{ $o->option === 'hemat' ? 'Hemat' : 'Instan' }}</span></p>
          <p class="text-sm text-ink/70">{{ $o->pickup }} ke {{ $o->destination }}</p></div>
        <p class="font-semibold text-sm whitespace-nowrap">{{ Pricing::rp($o->fee) }}</p>
      </div>
      @include('partials.timeline', ['o' => $o])
      @if($o->status === 'delivered')
        @if($o->rating)<p class="text-sm mt-2">Penilaianmu: {{ str_repeat('★', $o->rating) }}{{ str_repeat('☆', 5 - $o->rating) }}</p>
        @else
          <form method="POST" action="{{ route('customer.orders.rate', $o) }}" class="mt-2 flex items-center gap-2 text-sm">@csrf
            <label for="r{{ $o->id }}">Nilai kurir</label>
            <select id="r{{ $o->id }}" name="rating" class="rounded border border-line px-2 py-1">@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }} bintang</option>@endfor</select>
            <button class="rounded bg-harbor text-white px-3 py-1">Kirim</button></form>
        @endif
      @endif
    </div>
  @empty
    <p class="text-sm text-ink/70">Belum ada pesanan. Buka menu Pesan antar untuk mulai.</p>
  @endforelse
</section>
@endsection

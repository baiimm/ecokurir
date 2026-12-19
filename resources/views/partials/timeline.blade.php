@php
  $steps = [
    ['Pesanan dibuat', $o->created_at->format('d M H.i'), true],
    [$o->option === 'hemat' ? 'Jemput gabungan sudah diambil kurir' : 'Diambil kurir', $o->courier?->name, in_array($o->status, ['accepted', 'delivered'])],
    ['Selesai diantar', $o->delivered_at?->format('d M H.i'), $o->status === 'delivered'],
  ];
@endphp
@if($o->status === 'cancelled')
  <p class="text-sm text-ink/60 mt-2">Pesanan dibatalkan.</p>
@else
<ol class="mt-3 flex flex-col sm:flex-row gap-2 sm:gap-0">
  @foreach($steps as $i => [$label, $sub, $on])
    <li class="flex-1 flex sm:block items-start gap-2">
      <div class="flex items-center sm:mb-1">
        <span class="h-3 w-3 rounded-full shrink-0 {{ $on ? 'bg-leaf' : 'bg-line' }}"></span>
        @if($i < 2)<span class="hidden sm:block h-0.5 flex-1 {{ $steps[$i+1][2] ? 'bg-leaf' : 'bg-line' }}"></span>@endif
      </div>
      <div><p class="text-sm {{ $on ? 'font-semibold' : 'text-ink/50' }}">{{ $label }}</p>@if($on && $sub)<p class="text-xs text-ink/60">{{ $sub }}</p>@endif</div>
    </li>
  @endforeach
</ol>
@if($o->option === 'hemat' && $o->status !== 'delivered')
  <p class="text-xs text-ink/60 mt-2">Perkiraan tiba {{ $o->pickup_slot->translatedFormat('l') }} {{ \App\Support\Pricing::window($o->pickup_slot) }}.</p>
@endif
@endif

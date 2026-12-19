@php $size = $size ?? 'h-9 w-9 text-sm'; @endphp
@if($u->avatar)
  <img src="{{ asset('storage/' . $u->avatar) }}" alt="Foto {{ $u->name }}" class="{{ $size }} rounded-full object-cover bg-line shrink-0 ring-2 ring-white/40">
@else
  <span aria-hidden="true" class="{{ $size }} rounded-full bg-signal text-ink font-bold inline-flex items-center justify-center shrink-0 ring-2 ring-white/40">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>
@endif

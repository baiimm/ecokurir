@extends('layout')
@section('content')
@use('App\Support\Pricing')
<section class="max-w-3xl mx-auto bg-white border border-line rounded-lg p-5 overflow-x-auto">
  <h1 class="font-display font-extrabold text-2xl mb-1">Rekap 7 hari</h1>
  <p class="text-sm text-ink/70 mb-3">Hari dengan 5 paket atau lebih ditandai Ramai.</p>
  <table class="w-full text-sm"><thead class="text-left text-ink/60"><tr><th class="py-1">Hari</th><th>Paket</th><th class="text-right">Pendapatan</th><th class="text-right">Biaya energi</th><th class="text-right">Bersih</th></tr></thead><tbody>
  @foreach($recap as $d)
    <tr class="border-t border-line"><td class="py-2">{{ $d['date']->translatedFormat('D d M') }}
      <span class="text-xs rounded px-1.5 py-0.5 {{ $d['busy'] ? 'bg-signal/25' : 'bg-mist' }}">{{ $d['busy'] ? 'Ramai' : 'Sepi' }}</span></td>
      <td>{{ $d['count'] }}</td><td class="text-right">{{ Pricing::rp($d['income']) }}</td><td class="text-right">{{ Pricing::rp($d['cost']) }}</td><td class="text-right font-semibold">{{ Pricing::rp($d['net']) }}</td></tr>
  @endforeach</tbody></table>
</section>
@endsection

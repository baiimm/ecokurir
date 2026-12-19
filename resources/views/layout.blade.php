<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>EcoKurir</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { theme: { extend: {
  fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'], display: ['"Bricolage Grotesque"', 'system-ui', 'sans-serif'] },
  colors: { harbor: '#0E3B43', signal: '#F5A623', mist: '#EEF3F4', ink: '#13262B', line: '#D3DEE0', leaf: '#1F8A5B' }
}}}
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
<style>[x-cloak]{display:none!important} :focus-visible{outline:2px solid #F5A623;outline-offset:2px}</style>
</head>
<body class="bg-mist text-ink font-sans min-h-screen flex flex-col">
<header class="bg-harbor text-white sticky top-0 z-20">
  <div class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between">
    <a href="/" class="font-display font-extrabold text-xl tracking-tight">Eco<span class="text-signal">Kurir</span></a>
    @auth
      <div class="flex items-center gap-3 text-sm">
        <a href="{{ route('account.edit') }}" class="flex items-center gap-2 rounded hover:bg-white/10 pr-2">@include('partials.avatar', ['u' => auth()->user(), 'size' => 'h-8 w-8 text-sm'])<span class="hidden sm:inline">{{ auth()->user()->name }}</span></a>
        <span class="rounded-full bg-white/15 px-2.5 py-0.5 text-xs font-semibold">{{ ['customer'=>'Customer','courier'=>'Kurir','admin'=>'Admin'][auth()->user()->role] }}</span>
        <form method="POST" action="{{ route('logout') }}">@csrf
          <button class="rounded bg-white/15 hover:bg-white/25 px-3 py-1.5">Keluar</button></form>
      </div>
    @else
      <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('login') }}" class="px-3 py-1.5 rounded hover:bg-white/10">Masuk</a>
        <a href="{{ route('register') }}" class="px-3 py-1.5 rounded bg-signal text-ink font-semibold">Daftar</a>
      </div>
    @endauth
  </div>
</header>
@auth
@php
  $menus = [
    'customer' => [['customer.dashboard','Beranda'],['customer.order','Pesan antar'],['customer.history','Riwayat'],['account.edit','Akun']],
    'courier' => [['courier.dashboard','Beranda'],['courier.tasks','Tugas'],['courier.expenses','Catat biaya'],['courier.recap','Rekap'],['account.edit','Akun']],
    'admin' => [['admin.dashboard','Dasbor'],['account.edit','Akun']],
  ][auth()->user()->role];
@endphp
@if($menus)
<nav class="bg-white border-b border-line sticky top-14 z-10" aria-label="Menu utama">
  <div class="max-w-6xl mx-auto px-4 flex gap-1 overflow-x-auto">
    @foreach($menus as [$route, $label])
      <a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif
         @class(['px-3 py-3 text-sm whitespace-nowrap border-b-2', 'border-signal font-bold text-harbor' => request()->routeIs($route), 'border-transparent text-ink/70 hover:text-ink' => !request()->routeIs($route)])>{{ $label }}</a>
    @endforeach
  </div>
</nav>
@endif
@endauth
<main class="flex-1 w-full max-w-6xl mx-auto px-4 py-6">
  @if(session('ok'))<div class="mb-4 rounded border border-leaf/30 bg-leaf/10 text-leaf px-4 py-2 text-sm">{{ session('ok') }}</div>@endif
  @if(session('err'))<div class="mb-4 rounded border border-red-300 bg-red-50 text-red-700 px-4 py-2 text-sm">{{ session('err') }}</div>@endif
  @if($errors->any())<div class="mb-4 rounded border border-red-300 bg-red-50 text-red-700 px-4 py-2 text-sm">{{ $errors->first() }}</div>@endif
  @yield('content')
</main>
<footer class="border-t border-line text-xs text-ink/60 py-4 text-center">EcoKurir, tugas besar Pengalaman Pengguna Kelompok 3 Tim Hore. Data di aplikasi ini hanya contoh.</footer>
</body>
</html>

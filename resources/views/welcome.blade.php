@extends('layout')
@section('content')
<section class="py-10 md:py-16 grid md:grid-cols-5 gap-10 items-center">
  <div class="md:col-span-3">
    <h1 class="font-display font-extrabold text-4xl md:text-6xl leading-[1.05] tracking-tight">Antar paket lebih hemat energi, tanpa mengorbankan pilihan cepat.</h1>
    <p class="mt-5 text-lg text-ink/75 max-w-xl">Pembeli bisa memilih pengiriman Hemat saat tidak terburu-buru. Kurir melihat penghasilan bersih setelah biaya bensin atau cas. Semua dibuat untuk kota seperti Surabaya.</p>
    <div class="mt-7 flex gap-3">
      <a href="{{ route('register') }}" class="rounded bg-signal text-ink font-bold px-5 py-3">Buat akun</a>
      <a href="{{ route('login') }}" class="rounded border border-harbor text-harbor font-semibold px-5 py-3 hover:bg-harbor hover:text-white">Masuk</a>
    </div>
  </div>
  <div class="md:col-span-2 bg-harbor text-white rounded-lg p-6">
    <p class="text-sm text-white/70">Contoh rekap kurir hari ini</p>
    <p class="font-display font-extrabold text-5xl text-signal mt-1">Rp910.000</p>
    <p class="text-sm mt-1">penghasilan bersih</p>
    <dl class="mt-5 text-sm space-y-1.5 border-t border-white/20 pt-4">
      <div class="flex justify-between"><dt>Pendapatan antar</dt><dd>Rp965.000</dd></div>
      <div class="flex justify-between"><dt>Biaya bensin dan cas</dt><dd>-Rp55.000</dd></div>
    </dl>
  </div>
</section>
<section class="grid md:grid-cols-3 gap-5 pb-10">
  <div class="bg-white border border-line rounded-lg p-5"><h2 class="font-display font-extrabold text-xl mb-2">Customer</h2>
    <p class="text-sm text-ink/75">Pilih Instan atau Hemat dengan harga dan rentang jam tiba yang jelas. Pantau status di linimasa. Makin sering memakai jasa, prioritas antar naik dari Bronze ke Gold.</p></div>
  <div class="bg-white border border-line rounded-lg p-5"><h2 class="font-display font-extrabold text-xl mb-2">Kurir</h2>
    <p class="text-sm text-ink/75">Catat biaya dengan tombol nominal, foto struk, atau kWh. Ambil tugas gabungan dengan estimasi bersih. Bandingkan posisi di papan peringkat.</p></div>
  <div class="bg-white border border-line rounded-lg p-5"><h2 class="font-display font-extrabold text-xl mb-2">Admin</h2>
    <p class="text-sm text-ink/75">Lihat slot jemput gabungan, jumlah paket Hemat dan Instan, dampak penghematan, serta kelola pesanan dan akun.</p></div>
</section>
@endsection

@extends('layout')
@section('content')
<div class="max-w-md mx-auto mt-10 bg-white rounded-lg border border-line p-6">
  <h1 class="text-2xl font-extrabold mb-1">Masuk</h1>
  <p class="text-sm text-ink/70 mb-5">Antar paket lebih hemat energi di Surabaya.</p>
  <form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
    <label class="block text-sm font-medium">Email
      <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded border border-line px-3 py-2"></label>
    <label class="block text-sm font-medium">Password
      <input type="password" name="password" required class="mt-1 w-full rounded border border-line px-3 py-2"></label>
    <button class="w-full rounded bg-harbor text-white font-semibold py-2.5 hover:bg-harbor/90">Masuk</button>
  </form>
  <p class="text-sm mt-4">Belum punya akun? <a class="font-semibold underline" href="{{ route('register') }}">Daftar</a></p>
</div>
@endsection

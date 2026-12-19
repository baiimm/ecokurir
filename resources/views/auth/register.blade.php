@extends('layout')
@section('content')
<div class="max-w-md mx-auto mt-10 bg-white rounded-lg border border-line p-6">
  <h1 class="text-2xl font-extrabold mb-5">Buat akun</h1>
  <form method="POST" action="{{ route('register') }}" class="space-y-4">@csrf
    <label class="block text-sm font-medium">Daftar sebagai
      <select name="role" class="mt-1 w-full rounded border border-line px-3 py-2">
        <option value="customer" @selected(old('role')==='customer')>Customer</option>
        <option value="courier" @selected(old('role')==='courier')>Kurir</option>
      </select></label>
    <label class="block text-sm font-medium">Nama
      <input name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded border border-line px-3 py-2"></label>
    <label class="block text-sm font-medium">Email
      <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded border border-line px-3 py-2"></label>
    <label class="block text-sm font-medium">No. HP
      <input name="phone" value="{{ old('phone') }}" class="mt-1 w-full rounded border border-line px-3 py-2"></label>
    <label class="block text-sm font-medium">Password
      <input type="password" name="password" required class="mt-1 w-full rounded border border-line px-3 py-2"></label>
    <label class="block text-sm font-medium">Ulangi password
      <input type="password" name="password_confirmation" required class="mt-1 w-full rounded border border-line px-3 py-2"></label>
    <button class="w-full rounded bg-harbor text-white font-semibold py-2.5 hover:bg-harbor/90">Daftar</button>
  </form>
  <p class="text-sm mt-4">Sudah punya akun? <a class="font-semibold underline" href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection

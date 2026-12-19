@extends('layout')
@section('content')
@php $me = auth()->user(); $roleLabel = ['customer'=>'Customer','courier'=>'Kurir','admin'=>'Admin'][$me->role]; @endphp
<div class="max-w-2xl mx-auto space-y-6">
  <form method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data" class="bg-white border border-line rounded-lg p-6 space-y-4">@csrf
    <h1 class="font-display font-extrabold text-2xl">Akun</h1>
    <div class="flex items-center gap-4">
      <div class="bg-harbor rounded-full p-1">@include('partials.avatar', ['u' => $me, 'size' => 'h-20 w-20 text-3xl'])</div>
      <div class="text-sm">
        <label class="block font-medium">Foto profil
          <input type="file" name="avatar" accept="image/*" class="mt-1 block text-sm"></label>
        @if($me->avatar)<label class="flex items-center gap-2 mt-2"><input type="checkbox" name="remove_avatar" value="1"> Hapus foto</label>@endif
        <p class="text-xs text-ink/60 mt-1">JPG atau PNG, maksimal 2 MB.</p>
      </div>
    </div>
    <label class="block text-sm font-medium">Nama<input name="name" value="{{ old('name', $me->name) }}" required class="mt-1 w-full rounded border border-line px-3 py-2"></label>
    <div class="grid sm:grid-cols-2 gap-4">
      <label class="block text-sm font-medium">Email<input value="{{ $me->email }}" disabled class="mt-1 w-full rounded border border-line bg-mist px-3 py-2"></label>
      <label class="block text-sm font-medium">Role<input value="{{ $roleLabel }}" disabled class="mt-1 w-full rounded border border-line bg-mist px-3 py-2"></label>
    </div>
    <label class="block text-sm font-medium">No. HP<input name="phone" value="{{ old('phone', $me->phone) }}" class="mt-1 w-full rounded border border-line px-3 py-2"></label>
    <button class="rounded bg-harbor text-white font-semibold px-5 py-2.5">Simpan akun</button>
  </form>

  <form method="POST" action="{{ route('account.password') }}" class="bg-white border border-line rounded-lg p-6 space-y-3">@csrf
    <h2 class="font-display font-extrabold text-xl">Ganti password</h2>
    <label class="block text-sm font-medium">Password lama<input type="password" name="current_password" required class="mt-1 w-full rounded border border-line px-3 py-2"></label>
    <div class="grid sm:grid-cols-2 gap-4">
      <label class="block text-sm font-medium">Password baru<input type="password" name="password" required class="mt-1 w-full rounded border border-line px-3 py-2"></label>
      <label class="block text-sm font-medium">Ulangi password baru<input type="password" name="password_confirmation" required class="mt-1 w-full rounded border border-line px-3 py-2"></label>
    </div>
    <button class="rounded bg-mist font-semibold px-5 py-2.5 hover:bg-line">Ganti password</button>
  </form>
</div>
@endsection

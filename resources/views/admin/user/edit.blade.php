@extends('admin.partials.layout')

@section('content')
<div class="max-w-lg mt-8 mx-auto">
  <h2 class="text-xl font-semibold mb-4 text-center">Edit User</h2>
  <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4 bg-white p-4 border rounded">
    @csrf @method('PUT')
    <div>
      <label class="block text-sm mb-1">Nama</label>
      <input name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded px-3 py-2">
      @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
      <label class="block text-sm mb-1">Email</label>
      <input name="email" type="email" value="{{ old('email', $user->email) }}" class="w-full border rounded px-3 py-2">
      @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
    <div class="text-sm text-gray-600 text-center">Kosongkan password jika tidak diganti.</div>
    <div>
      <label class="block text-sm mb-1">Password Baru</label>
      <input name="password" type="password" class="w-full border rounded px-3 py-2">
      @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
      <label class="block text-sm mb-1">Konfirmasi Password</label>
      <input name="password_confirmation" type="password" class="w-full border rounded px-3 py-2">
    </div>
    <div class="flex justify-center items-center">
      <button class="bg-black text-white rounded px-4 py-2">Simpan</button>
      <a href="{{ route('admin.users.index') }}" class="ml-3 underline">Batal</a>
    </div>
  </form>
</div>
@endsection
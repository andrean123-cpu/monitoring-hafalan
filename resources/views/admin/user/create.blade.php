@extends('admin.partials.layout')

@section('content')
<div class="flex justify-center mt-24"> 
  <div class="w-full max-w-2xl"> 
    <h2 class="text-2xl font-semibold mb-6 mt-12">Tambah Guru</h2>
    <form method="POST" action="{{ route('admin.users.store') }}" 
          class="space-y-4 bg-white p-6 border rounded shadow">
      @csrf
      <div>
        <label class="block text-sm mb-1">Nama</label>
        <input name="name" value="{{ old('name') }}" 
               class="w-full border rounded px-3 py-2">
        @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
      </div>
      <div>
        <label class="block text-sm mb-1">Email</label>
        <input name="email" type="email" value="{{ old('email') }}" 
               class="w-full border rounded px-3 py-2">
        @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
      </div>
      <div>
        <label class="block text-sm mb-1">Password</label>
        <input name="password" type="password" 
               class="w-full border rounded px-3 py-2">
        @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
      </div>
      <div>
        <label class="block text-sm mb-1">Konfirmasi Password</label>
        <input name="password_confirmation" type="password" 
               class="w-full border rounded px-3 py-2">
      </div>
      <div class="flex items-center">
        <button class="bg-black text-white rounded px-4 py-2">Simpan</button>
        <a href="{{ route('admin.users.index') }}" class="ml-3 underline">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
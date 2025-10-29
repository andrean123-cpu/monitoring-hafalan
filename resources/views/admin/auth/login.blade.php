@extends('admin.partials.layout')

@section('content')
<div class="max-w-sm mx-auto mt-10">
  <h1 class="text-2xl font-semibold mb-4">Login Admin</h1>
  <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
    @csrf
    <div>
      <label class="block text-sm mb-1">Email</label>
      <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2">
      @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
      <label class="block text-sm mb-1">Password</label>
      <input type="password" name="password" required class="w-full border rounded px-3 py-2">
      @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
    <label class="inline-flex items-center">
      <input type="checkbox" name="remember" class="mr-2"> Remember me
    </label>
    <button class="w-full bg-black text-white rounded py-2">Masuk</button>
  </form>
</div>
@endsection

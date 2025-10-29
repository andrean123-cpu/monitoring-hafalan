@extends('admin.partials.layout')

@section('content')
<div class="mt-8 space-y-6">
  <h1 class="text-2xl font-semibold">Dashboard Admin</h1>
  <div class="grid md:grid-cols-3 gap-4">
    <a href="{{ route('admin.users.index') }}" class="block p-4 bg-white rounded border">
      <div class="font-medium">Kelola User</div>
      <div class="text-sm text-gray-500">Tambah, ubah, hapus akun User</div>
    </a>
    {{-- Tambahkan kartu lain: rekap siswa, hafalan, pelanggaran, dst --}}
  </div>
</div>
@endsection
    
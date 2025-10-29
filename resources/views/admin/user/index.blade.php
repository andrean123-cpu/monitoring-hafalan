@extends('admin.partials.layout')

@section('content')
<div class="mt-8">
  <div class="flex justify-between items-center mb-4">
  <h2 class="text-xl font-semibold">Daftar Guru</h2>
  <a href="{{ route('admin.users.create') }}" class="px-3 py-2 bg-black text-white rounded">Tambah Guru</a>
  </div>

  @if(session('success'))
    <div class="p-3 bg-green-100 border rounded mb-3">{{ session('success') }}</div>
  @endif

  <div class="bg-white border rounded">
    <table class="w-full text-left">
      <thead class="border-b">
        <tr>
          <th class="p-3">Nama</th>
          <th class="p-3">Email</th>
          <th class="p-3">Dibuat</th>
          <th class="p-3">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users as $u)
        <tr class="border-b">
          <td class="p-3">{{ $u->name }}</td>
          <td class="p-3">{{ $u->email }}</td>
          <td class="p-3">{{ $u->created_at->format('Y-m-d') }}</td>
          <td class="p-3 space-x-2">
            <a class="underline" href="{{ route('admin.users.edit', $u) }}">Edit</a>
            <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline"
                  onsubmit="return confirm('Yakin hapus?')">
              @csrf @method('DELETE')
              <button class="underline text-red-600">Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td class="p-3" colspan="4">Belum ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $users->links() }}</div>
</div>
@endsection

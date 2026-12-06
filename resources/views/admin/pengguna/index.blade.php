@extends('layout.admin')

@section('content')
  @include('admin._alert')

  <h4>Data Pengguna</h4>
  <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary mb-3">+ Tambah Pengguna</a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($pengguna as $user)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>{{ $user->status ?? 'aktif' }}</td>
          <td>
            <a href="{{ route('admin.pengguna.show', $user) }}" class="btn btn-info btn-sm">Detail</a>
            <a href="{{ route('admin.pengguna.edit', $user) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('admin.pengguna.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5" class="text-center">Belum ada data pengguna.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
@endsection
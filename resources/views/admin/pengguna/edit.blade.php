@extends('layout.admin')

@section('content')
  @include('admin._alert')

  <h4>Edit Pengguna</h4>

  <form action="{{ route('admin.pengguna.update', $pengguna) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
      <label for="name" class="form-label">Nama</label>
      <input type="text" name="name" id="name" value="{{ old('name', $pengguna->name) }}" class="form-control">
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" name="email" id="email" value="{{ old('email', $pengguna->email) }}" class="form-control">
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password (Kosongkan jika tidak diubah)</label>
      <input type="password" name="password" id="password" class="form-control">
    </div>

    <div class="mb-3">
      <label for="status" class="form-label">Status</label>
      <select name="status" id="status" class="form-select">
        <option value="aktif" {{ old('status', $pengguna->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="nonaktif" {{ old('status', $pengguna->status ?? 'aktif') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
@endsection
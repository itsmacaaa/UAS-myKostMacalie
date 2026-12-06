@extends('layout.admin')

@section('content')
  @include('admin._alert')

  <h4>Edit Profil Admin</h4>

  <form action="{{ route('admin.profil.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label for="name" class="form-label">Nama</label>
      <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $admin->name) }}">
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $admin->email) }}">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.profil.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
@endsection
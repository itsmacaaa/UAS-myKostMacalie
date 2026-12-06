@extends('layout.user')

@section('content')
  @include('admin._alert')

  <h4>Edit Profil</h4>

  <form action="{{ route('user.profile.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div>
      <label>Nama</label>
      <input type="text" name="name" value="{{ old('name', $user->name) }}">
    </div>

    <div>
      <label>Email</label>
      <input type="email" name="email" value="{{ old('email', $user->email) }}">
    </div>

    <button type="submit">Simpan Perubahan</button>
    <a href="{{ route('user.profil') }}">Kembali</a>
  </form>
@endsection
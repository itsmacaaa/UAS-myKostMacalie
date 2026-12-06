@extends('layout.user')

@section('content')
  @include('admin._alert')

  <h4>Daftar Akun</h4>

  <form action="{{ route('user.auth.prosesRegister') }}" method="POST">
    @csrf

    <div>
      <label>Nama</label>
      <input type="text" name="name" value="{{ old('name') }}">
    </div>

    <div>
      <label>Email</label>
      <input type="email" name="email" value="{{ old('email') }}">
    </div>

    <div>
      <label>Password</label>
      <input type="password" name="password">
    </div>

    <button type="submit">Daftar</button>
    <a href="{{ route('user.auth.login') }}">Sudah punya akun? Login</a>
  </form>
@endsection
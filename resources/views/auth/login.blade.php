@extends('layout.user')

@section('content')
  @include('admin._alert')

  <h4>Login</h4>

  <form action="{{ route('user.auth.prosesLogin') }}" method="POST">
    @csrf

    <div>
      <label>Email</label>
      <input type="email" name="email" value="{{ old('email') }}">
    </div>

    <div>
      <label>Password</label>
      <input type="password" name="password">
    </div>

    <button type="submit">Masuk</button>
    <a href="{{ route('user.auth.register') }}">Belum punya akun? Daftar</a>
  </form>
@endsection
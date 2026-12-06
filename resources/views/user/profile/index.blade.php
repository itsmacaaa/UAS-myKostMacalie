@extends('layout.user')

@section('content')
  @include('admin._alert')

  <h4>Profil Saya</h4>

  <p>Nama: {{ $user->name }}</p>
  <p>Email: {{ $user->email }}</p>

  <a href="{{ route('user.profile.edit') }}">Edit Profil</a>
@endsection
@extends('layout.admin')

@section('content')
  @include('admin._alert')

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Profil Admin</h4>
    <a href="{{ route('admin.profil.edit') }}" class="btn btn-primary">Edit Profil</a>
  </div>

  <div class="d-flex align-items-center gap-3 mb-4">
    <div>{{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}</div>
    <div>
      <h5>{{ $admin->name }}</h5>
      <div>{{ $admin->role }}</div>
      <div>{{ $admin->email }}</div>
    </div>
  </div>

  <table class="table table-bordered">
    <tbody>
      <tr>
        <th width="200">Nama</th>
        <td>{{ $admin->name }}</td>
      </tr>
      <tr>
        <th>Email</th>
        <td>{{ $admin->email }}</td>
      </tr>
      <tr>
        <th>Role</th>
        <td>{{ $admin->role }}</td>
      </tr>
    </tbody>
  </table>
@endsection
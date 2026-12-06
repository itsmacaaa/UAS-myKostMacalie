@extends('layout.admin')

@section('title', 'Tambah Kamar')
@section('subtitle', 'Isi formulir berikut untuk menambah kamar baru')

@section('content')
  <div class="text-start">
    <form action="{{ route('admin.kamar.store') }}" method="POST">
      @csrf

      @include('admin.kamar._form')

      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
        <a href="{{ route('admin.kamar.index') }}" class="btn-custom btn-custom-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection
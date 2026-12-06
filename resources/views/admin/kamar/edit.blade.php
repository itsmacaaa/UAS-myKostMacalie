@extends('layout.admin')

@section('title', 'Ubah Kamar')
@section('subtitle', 'Perbarui data kamar yang dipilih')

@section('content')
  <div class="text-start">
    <form action="{{ route('admin.kamar.update', $kamar) }}" method="POST">
      @csrf
      @method('PUT')

      @include('admin.kamar._form')

      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Perbarui
        </button>
        <a href="{{ route('admin.kamar.index') }}" class="btn-custom btn-custom-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsectionV
@extends('layout.user')

@section('title', 'Check-In - MACALIE')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1" style="color: #801b44;">Check-In Kamar</h2>
    <p class="mb-0" style="color: #7c6773;">Konfirmasi check-in pemesanan kamarmu</p>
</div>

<div class="card-macalie p-4">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Kode Booking</th>
                <th>Tanggal Mulai</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pemesanan as $item)
                <tr>
                    <td><strong>{{ $item->kode_booking }}</strong></td>
                    <td>{{ $item->tanggal_mulai }}</td>
                    <td><span class="badge-macalie">{{ $item->status }}</span></td>
                    <td>
                        <a href="{{ route('user.checkin.detail', $item->id) }}" class="btn btn-sm btn-macalie">Check-In</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
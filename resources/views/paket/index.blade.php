@extends('layouts.main')

@section('content')
<h2>Daftar Paket Wisata</h2>

<a href="{{ route('paket.create') }}" class="btn btn-primary mb-3">Tambah Paket</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>Nama</th>
        <th>Harga</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>

@foreach($paket as $p)
<tr>
    <td>{{ $p->nama }}</td>
    <td>Rp {{ number_format($p->harga) }}</td>
    <td>
        @if($p->foto)
        <img src="{{ asset('storage/'.$p->foto) }}" width="80">
        @endif
    </td>
    <td>
        <a href="{{ route('paket.show', $p->id) }}" class="btn btn-info btn-sm">Detail</a>
        <a href="{{ route('paket.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>

        <form action="{{ route('paket.destroy', $p->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Hapus</button>
        </form>
    </td>
</tr>
@endforeach

</table>
@endsection

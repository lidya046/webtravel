@extends('layouts.main')

@section('content')
<h2>Edit Paket Wisata</h2>

<form action="{{ route('paket.update', $paket->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Nama Paket</label>
    <input type="text" name="nama" class="form-control" value="{{ $paket->nama }}" required>
</div>

<div class="mb-3">
    <label>Harga</label>
    <input type="number" name="harga" class="form-control" value="{{ $paket->harga }}" required>
</div>

<div class="mb-3">
    <label>Deskripsi</label>
    <textarea name="deskripsi" class="form-control" required>{{ $paket->deskripsi }}</textarea>
</div>

<div class="mb-3">
    <label>Itinerary</label>
    <textarea name="itinerary" class="form-control" required>{{ $paket->itinerary }}</textarea>
</div>

<div class="mb-3">
    <label>Foto Baru (opsional)</label>
    <input type="file" name="foto" class="form-control">
</div>

@if($paket->foto)
<p>Foto Lama:</p>
<img src="{{ asset('storage/'.$paket->foto) }}" width="120">
@endif

<button class="btn btn-primary mt-2">Update</button>

</form>
@endsection

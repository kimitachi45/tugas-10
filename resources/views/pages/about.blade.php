@extends('layouts.master')

@section('content')
<h1>About</h1>
<hr>

<div class="card">
    <div class="card-body">
        <p><b>Nama :</b> {{ $nama }}</p>
        <p><b>Kelas :</b> {{ $kelas }}</p>
        <p><b>NIM :</b> {{ $nim }}</p>
    </div>
</div>
@endsection

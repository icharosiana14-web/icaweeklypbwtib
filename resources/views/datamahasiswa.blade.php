@extends('layouts.backend')

@section('content')

<div class="container text-center mt-4">

    <h3>Data Mahasiswa</h3>

    <br>

    <a href="/mahasiswa/create">Tambah Mahasiswa</a>

    <br><br>

    <table class="table">
        <tr>
            <th>No</th>
            <th>Nama</th>
        </tr>

        <tr>
            <td>1</td>
            <td>Contoh Mahasiswa</td>
        </tr>
    </table>

</div>

@endsection
@extends('template/master')

@section('tittle', 'home')

@section('content')


    <h1 style="text-align: center;">Daftar Nilai</h1>
    <div class="container-fluid main-content">
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Niali</th>
            <th>Mata Pelajaran</th>
            <th></th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <th>1</th>
            <th>mAQI</th>
            <th>XI RPL 4</th>
            <th>10</th>
            <th>Bahasa indonesia</th>
            <td>
                <a href=""class="btn btn-warning">Update</a>

                <a href=""name="hapus" class="btn btn-danger">Hapus</a>
            </td>
        </tr>

        
    </tbody>


  </table>
     @endsection
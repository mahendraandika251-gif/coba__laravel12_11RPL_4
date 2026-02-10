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

    
        @php($i = 1)
        @foreach ($nilais as $nilai)
        <tr>
            <td>{{ $i++ }}</td>
            <td>{{ $nilai->nama_siswa }}</td>
            <td>{{ $nilai->kelas_siswa }}</td>
            <td>{{ $nilai->nilai }}</td>
            <td>{{ $nilai->mapel }}</td>
            <td></td>
        </tr>

        @endforeach
        
    </tbody>


  </table>
     @endsection
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NilaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    
        $nilais = DB::table('nilai')
        ->join('siswa', 'nilai.id_siswa', '=', 'siswa.id_siswa')
        ->select(
            'nilai.id_nilai',
            'siswa.nama_siswa',
            'siswa.kelas_siswa',
            'nilai.nilai',
            'nilai.mapel'
        )
        ->orderBy('siswa.nama_siswa', 'asc')            
        ->get();




        return view('nilai', compact('nilais'));
        
     //mengembalikan tampilan nilai yang ada dalam folder view
         return view ('nilai');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $jadwal = DB::table('jadwal')->get();
    $tugas = DB::table('tugas')->whereNotNull('deadline')->get();
    $materi = DB::table('materi')->get();

    return view('dashboard', compact('jadwal','tugas','materi'));
}
}

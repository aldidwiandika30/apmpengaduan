<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 

class LaporanMasukController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.admin.laporanmasuk.index', [
            'title' => ' APM | Laporan Masuk',
            'header'      => 'Laporan Masuk',
            'breadcrumb1' => 'Laporan Masuk',
            'breadcrumb2' => 'Index',
        ]);
    }

    public function detail(Request $request)
    {
        return view('pages.admin.laporanmasuk.detail', [
            'title' => ' APM | Laporan Masuk',
            'header'      => 'Laporan Masuk',
            'breadcrumb1' => 'Laporan Masuk',
            'breadcrumb2' => 'Detail',
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\JadwalPsikolog;
use App\Models\Konsultasi;
use App\Models\Pembayaran;
use App\Models\Psikolog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Exports\KonsultasiExport;
use Maatwebsite\Excel\Facades\Excel;

class KonsultasiController extends Controller
{
    public function exportExcel()
    {
        return Excel::download(
            new KonsultasiExport,
            'laporan-konsultasi-' . now()->format('Ymd') . '.xlsx'
        );
    }
}
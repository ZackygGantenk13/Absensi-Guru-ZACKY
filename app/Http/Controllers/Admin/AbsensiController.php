<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Exports\AdminAbsensiExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Absensi::with(['user.guru'])->orderByDesc('tanggal');

        if ($request->filled('from')) {
            $query->whereDate('tanggal', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('tanggal', '<=', $request->input('to'));
        }

        $absensis = $query->paginate(20)->withQueryString();

        return view('admin.absensi.index', [
            'absensis' => $absensis,
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ]);
    }

    public function exportExcel(Request $request)
    {
        $query = Absensi::with(['user.guru'])->orderByDesc('tanggal');

        if ($request->filled('from')) {
            $query->whereDate('tanggal', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('tanggal', '<=', $request->input('to'));
        }

        $rows = $query->get();

        return Excel::download(new AdminAbsensiExport($rows), 'riwayat-absensi-guru.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = Absensi::with(['user.guru'])->orderByDesc('tanggal');

        if ($request->filled('from')) {
            $query->whereDate('tanggal', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('tanggal', '<=', $request->input('to'));
        }

        $rows = $query->get();

        $pdf = Pdf::loadView('admin.absensi.pdf', [
            'absensis' => $rows,
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ]);

        return $pdf->download('riwayat-absensi-guru.pdf');
    }
}

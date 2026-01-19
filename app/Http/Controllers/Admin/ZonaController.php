<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ZonaAbsensi;
use Illuminate\Http\Request;

class ZonaController extends Controller
{
    public function index()
    {
        $zona = ZonaAbsensi::first();
        return view('admin.zona.index', compact('zona'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'radius' => ['required', 'integer', 'min:1'],
            'jam_masuk_mulai' => ['required'],
            'jam_masuk_selesai' => ['required'],
            'jam_pulang_mulai' => ['required'],
            'jam_pulang_selesai' => ['required'],
        ]);

        $zona = ZonaAbsensi::first();
        if ($zona) {
            $zona->update($data);
        } else {
            $zona = ZonaAbsensi::create($data);
        }

        return redirect()->route('admin.zona.index')->with('success', 'Zona absensi diperbarui');
    }
}


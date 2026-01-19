<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AdminAbsensiExport implements FromCollection, WithHeadings
{
    protected Collection $rows;

    public function __construct(Collection $rows)
    {
        $this->rows = $rows;
    }

    public function collection(): Collection
    {
        return $this->rows->map(function ($a) {
            return [
                'tanggal' => $a->tanggal instanceof \DateTimeInterface ? $a->tanggal->format('Y-m-d') : $a->tanggal,
                'nama' => $a->user ? $a->user->name : null,
                'nip' => $a->user && $a->user->guru ? $a->user->guru->nip : null,
                'jam_masuk' => $a->jam_masuk,
                'jam_pulang' => $a->jam_pulang,
                'status' => $a->status_masuk,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Nama',
            'NIP',
            'Jam Masuk',
            'Jam Pulang',
            'Status',
        ];
    }
}


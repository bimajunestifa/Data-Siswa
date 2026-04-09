<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SiswaExport implements FromCollection, WithHeadings
{
    public function __construct(protected int $userId)
    {
    }

    public function collection()
    {
        return Siswa::with('jurusan')
            ->where('user_id', $this->userId)
            ->get()
            ->map(function ($siswa) {
            return [
                $siswa->nama,
                $siswa->nis,
                $siswa->jurusan->nama_jurusan ?? '-',
                $siswa->created_at->format('d-m-Y'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama',
            'NIS',
            'Jurusan',
            'Tanggal Daftar',
        ];
    }
}

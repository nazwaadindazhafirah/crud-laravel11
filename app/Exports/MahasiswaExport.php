<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MahasiswaExport implements FromCollection, WithHeadings
{
    // Ambil data mahasiswa dari database
    public function collection()
    {
        return Mahasiswa::select('nama', 'nim', 'email', 'created_at')->get();
    }

    // Tambahkan judul kolom
    public function headings(): array
    {
        return ['Nama', 'NIM', 'Email', 'Tanggal Dibuat'];
    }
}

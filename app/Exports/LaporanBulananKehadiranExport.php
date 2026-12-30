<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class LaporanBulananKehadiranExport implements FromCollection, WithHeadings
{
    protected $data;

    // Menerima data dari Controller
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        // Mengembalikan data sebagai collection agar bisa di-render oleh Excel
        return new Collection($this->data);
    }

    // Mengatur judul header pada baris pertama Excel
    public function headings(): array
    {
        return [
            'Nama Karyawan',
            'Unit / Departemen',
            'Total Ontime',
            'Total Telat',
            'Total Libur',
            'Total Cuti',
            'Total Sakit',
        ];
    }
}
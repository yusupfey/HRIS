<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Collection;

class LaporanKehadiranExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return new Collection($this->data);
    }

    // Memetakan data dari query ke baris Excel
    public function map($row): array
    {
        return [
            $row->name,
            $row->unit,
            $row->tanggal,
            $row->shift,
            $row->checkin_time,
            $row->checkout_time,
            $row->in_date_masuk,
            $row->in_date_pulang,
            $row->remark_masuk,
            $row->remark_pulang,
            $row->latlong_masuk,
            $row->latlong_pulang,
        ];
    }

    // Header untuk file Excel
    public function headings(): array
    {
        return [
            'Nama Karyawan',
            'Unit / Departemen',
            'Tanggal',
            'Shift',
            'Jam Masuk Shift',
            'Jam Pulang Shift',
            'Waktu Absen Masuk',
            'Waktu Absen Pulang',
            'Status Masuk',
            'Status Pulang',
            'Latlong Masuk',
            'Latlong Pulang',
        ];
    }
}
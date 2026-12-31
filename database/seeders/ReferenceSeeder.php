<?php

namespace Database\Seeders;

use App\Models\Reference;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferenceSeeder extends Seeder
{
    public function run(): void
    {
        $cuti = Reference::create(['reference' => 'Jenis Cuti']);
        DB::table('d_references')->insert([
            ['reference_id' => $cuti->id, 'val_name' => 'Tahunan',   'val' => 1],
            ['reference_id' => $cuti->id, 'val_name' => 'Khusus',    'val' => 2],
            ['reference_id' => $cuti->id, 'val_name' => 'Melahirkan', 'val' => 3],
        ]);

        $permohonan = Reference::create(['reference' => 'Jenis Permohonan']);
        DB::table('d_references')->insert([
            ['reference_id' => $permohonan->id, 'val_name' => 'Cuti', 'val' => 1],
            ['reference_id' => $permohonan->id, 'val_name' => 'Izin', 'val' => 2],
        ]);
    }
}

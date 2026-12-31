<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $today = $now->format('Y-m-d');
        $yesterday = $now->copy()->subDay()->format('Y-m-d');

        $employees = Employee::pluck('uuid', 'id')->all(); // id -> uuid
        $employeeUnits = Employee::pluck('id_unit', 'id')->all(); // id -> unit id
        $employeeIds = array_keys($employees);

        $units = Unit::pluck('kepala_unit', 'id')->all(); // id -> kepala uuid

        // ---- d_units (penanggung jawab unit) ----
        foreach ($units as $idUnit => $uuidPj) {
            DB::table('d_units')->updateOrInsert(
                ['id_unit' => $idUnit],
                ['uuid_pj' => $uuidPj, 'created_at' => $now, 'updated_at' => $now]
            );
        }

        // ---- worksheadules + absen (hari ini, tiap karyawan) ----
        $shiftIds = [1, 3]; // Pagi (08:00-15:00), Sore (14:00-21:00)
        foreach ($employeeIds as $i => $empId) {
            $shiftId = $shiftIds[$i % 2];
            $whId = DB::table('worksheadules')->insertGetId([
                'uuid_employees' => $employees[$empId],
                'shift_id' => $shiftId,
                'tanggal' => $today,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $shift = DB::table('shifts')->where('id', $shiftId)->first();

            DB::table('absen')->insert([
                'uuid_karyawan' => $employees[$empId],
                'type' => 1,
                'in_date' => "{$today} {$shift->checkin_time}",
                'schd_id' => $whId,
                'latlong' => '-6.2088,106.8456',
                'remark' => 'Ontime',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('absen')->insert([
                'uuid_karyawan' => $employees[$empId],
                'type' => 2,
                'in_date' => "{$today} {$shift->checkout_time}",
                'schd_id' => $whId,
                'latlong' => '-6.2088,106.8456',
                'remark' => '',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // ---- cuti + d_cuti + approve (jenis 1) ----
        $cutiIds = [];
        $cutiData = [
            [
                'uuid_karyawan' => $employees[1],
                'jenis_cuti' => 1,
                'jumlah' => 1,
                'tanggal' => $today,
                'karyawan_pengganti' => $employees[2],
                'keterangan' => 'Cuti tahunan',
                'status' => 0,
            ],
            [
                'uuid_karyawan' => $employees[3],
                'jenis_cuti' => 2,
                'jumlah' => 1,
                'tanggal' => $yesterday,
                'karyawan_pengganti' => $employees[1],
                'keterangan' => 'Cuti khusus',
                'status' => 1,
            ],
        ];
        foreach ($cutiData as $data) {
            $cutiIds[] = DB::table('cuti')->insertGetId(array_merge($data, [
                'approved_pengganti' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
        DB::table('d_cuti')->insert([
            'id_cuti' => $cutiIds[0],
            'tanggal_cuti' => $today,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('d_cuti')->insert([
            'id_cuti' => $cutiIds[1],
            'tanggal_cuti' => $yesterday,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('approve')->insert([
            'id_permohonan' => $cutiIds[0],
            'jenis_permohonan' => 1,
            'uuid_atasan' => $units[2] ?? $employees[1],
            'approve' => null,
            'approve_date' => null,
            'keterangan' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('approve')->insert([
            'id_permohonan' => $cutiIds[1],
            'jenis_permohonan' => 1,
            'uuid_atasan' => $units[2] ?? $employees[1],
            'approve' => 1,
            'approve_date' => $now,
            'keterangan' => 'Disetujui',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // ---- izin + approve (jenis 3) ----
        $izinId = DB::table('izin')->insertGetId([
            'uuid_karyawan' => $employees[4],
            'start_time' => '10:00',
            'end_time' => '11:00',
            'alasan' => 'Keperluan pribadi',
            'alamat' => '',
            'notelpon' => '081234567890',
            'status' => 0,
            'inactive_date' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('izin')->insert([
            'uuid_karyawan' => $employees[5],
            'start_time' => '13:00',
            'end_time' => '14:00',
            'alasan' => 'Periksa dokter',
            'alamat' => '',
            'notelpon' => '',
            'status' => 1,
            'inactive_date' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('approve')->insert([
            'id_permohonan' => $izinId,
            'jenis_permohonan' => 3,
            'uuid_atasan' => $units[4] ?? $employees[4],
            'approve' => null,
            'approve_date' => null,
            'keterangan' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // ---- sakit + approve (jenis 4) ----
        $sakitId = DB::table('sakit')->insertGetId([
            'tanggal' => $today,
            'path' => 'uploads/sakit/sample.jpg',
            'keterangan' => 'Sakit flu',
            'days' => 1,
            'uuid_karyawan' => $employees[1],
            'status' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('sakit')->insert([
            'tanggal' => $yesterday,
            'path' => 'uploads/sakit/sample2.jpg',
            'keterangan' => 'Demam tinggi',
            'days' => 2,
            'uuid_karyawan' => $employees[3],
            'status' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('approve')->insert([
            'id_permohonan' => $sakitId,
            'jenis_permohonan' => 4,
            'uuid_atasan' => $units[2] ?? $employees[1],
            'approve' => null,
            'approve_date' => null,
            'keterangan' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // ---- ubahjadwal + approve (jenis 2) ----
        $ubahId = DB::table('ubahjadwal')->insertGetId([
            'uuid_pemohon' => $employees[2],
            'uuid_pengganti' => $employees[1],
            'tanggal_perubahan' => "{$today} 00:00:00",
            'shift_awal' => 'Middle Jam 10 (Poli)',
            'shift_pengganti' => 'Pagi (Poli)',
            'keterangan' => 'Tukar shift dengan rekan',
            'status' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('approve')->insert([
            'id_permohonan' => $ubahId,
            'jenis_permohonan' => 2,
            'uuid_atasan' => $units[4] ?? $employees[2],
            'approve' => null,
            'approve_date' => null,
            'keterangan' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // ---- m_periods + payrolls ----
        $periodId = DB::table('m_periods')->insertGetId([
            'name' => 'Desember 2026',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
            'description' => 'Periode gaji Desember 2026',
            'status' => 'open',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $adminUuid = Employee::where('id', 1)->value('uuid');
        foreach ($employeeIds as $empId) {
            DB::table('payrolls')->insert([
                'uuid' => Str::uuid(),
                'period_id' => $periodId,
                'unit_id' => $employeeUnits[$empId],
                'employee_id' => $employees[$empId],
                'path_slip' => 'uploads/slip/sample.pdf',
                'uploaded_by' => $adminUuid,
                'status' => 'draft',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}

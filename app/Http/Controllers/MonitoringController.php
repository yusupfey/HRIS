<?php

namespace App\Http\Controllers;

use App\Models\cuti;
use App\Models\Employee;
use App\Models\WorkSchedule; // Pastikan nama model sesuai
use App\Models\Shift; // Pastikan nama model sesuai
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Exports\LaporanBulananKehadiranExport;
use App\Exports\LaporanKehadiranExport;
use Maatwebsite\Excel\Facades\Excel;

class MonitoringController extends Controller
{
    public function index(){
        return view('monitoring.index');
    }
    public function cuti(){
        return view('monitoring.cuti');
    }
    public function MonitoringCuti(Request $request){
        if($request->divisi){
            $data =  cuti::with(['DetailCuti','employee','employee.unit'])
            ->whereYear('tanggal', $request->year)
            ->whereMonth('tanggal', $request->month)
            ->whereHas('employee.unit', function ($q) use ($request) {
                $q->where('id_unit', $request->divisi);
            })
            ->get();
            
        }else{
            $data =  cuti::with(['DetailCuti','employee','employee.unit'])
            ->whereYear('tanggal', $request->year)
            ->whereMonth('tanggal', $request->month)
            ->get();
        }
        return $data;
    }
    public function kehadiran(){
        $unit = Unit::get();
        return view('report.laporan_kehadiran', compact('unit'));
    }
    public function bulanan(){
        $unit = Unit::get();
        return view('report.laporan_bulanan',  compact('unit'));
    }

    public function sisacuti(){
        $unit = Unit::get();
        return view('report.laporan_cuti',compact('unit'));
    }
    public function list_sisacuti(Request $request)
    {
        $year = $request->input('year', now()->year);

        $query = DB::table('employees as e')
            ->leftJoin('cuti as c', function ($join) use ($year) {
                $join->on('c.uuid_karyawan', '=', 'e.uuid')
                    ->whereYear('c.tanggal', $year)
                    ->where('c.status', '<>', 9);
            })
            ->leftJoin('units as u', 'u.id', '=', 'e.id_unit')
            ->select(
                'e.uuid',
                'e.name as nama',
                'u.name as unit',
                'e.jatah_cuti',

                DB::raw('
                    COALESCE(SUM(c.jumlah), 0) as digunakan
                '),

                DB::raw('
                    e.jatah_cuti - COALESCE(SUM(c.jumlah), 0)
                    as sisa_cuti
                '),

                DB::raw('
                    (
                        SELECT COALESCE(
                            JSON_ARRAYAGG(
                                JSON_OBJECT(
                                    "id", dc.id,
                                    "id_cuti", dc.id_cuti,
                                    "tanggal_cuti", dc.tanggal_cuti
                                )
                            ),
                            JSON_ARRAY()
                        )
                        FROM d_cuti dc
                        INNER JOIN cuti c2
                            ON c2.id = dc.id_cuti
                        WHERE c2.uuid_karyawan = e.uuid
                        AND YEAR(c2.tanggal) = ' . (int) $year . '
                        AND c2.status <> 9
                    ) as cuti
                ')
            );

        /*
        |--------------------------------------------------------------------------
        | Filter Nama
        |--------------------------------------------------------------------------
        */
        if ($request->filled('name')) {
            $query->where(
                'e.name',
                'LIKE',
                '%' . $request->input('name') . '%'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Unit
        |--------------------------------------------------------------------------
        */
        if ($request->filled('unit')) {
            $query->where(
                'e.id_unit',
                $request->input('unit')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Grouping
        |--------------------------------------------------------------------------
        */
        $data = $query
            ->groupBy(
                'e.uuid',
                'e.name',
                'u.name',
                'e.jatah_cuti'
            )
            ->orderBy('e.name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Decode JSON
        |--------------------------------------------------------------------------
        */
        $data->transform(function ($item) {
            $item->cuti = json_decode($item->cuti, true) ?? [];

            return $item;
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function monitoringData(Request $request){
        $date =$request->tanggal;
        $data = DB::select("
        SELECT 
            e.uuid,
            e.name,
            s.name AS shift,
            s.checkin_time,
            s.checkout_time,

            MAX(CASE 
                WHEN a.type = 1 THEN a.in_date 
            END) AS in_date_masuk,

            MAX(CASE 
                WHEN a.type = 2 THEN a.in_date 
            END) AS in_date_pulang,

            MAX(CASE 
                WHEN a.type = 1 THEN a.remark 
            END) AS remark_masuk,

            MAX(CASE 
                WHEN a.type = 2 THEN a.remark 
            END) AS remark_pulang,

            MAX(CASE 
                WHEN a.type = 1 THEN a.latlong 
            END) AS latlong_masuk,

            MAX(CASE 
                WHEN a.type = 2 THEN a.latlong 
            END) AS latlong_pulang

        FROM absen a

        INNER JOIN employees e 
            ON a.uuid_karyawan = e.uuid

        INNER JOIN worksheadules w 
            ON a.schd_id = w.id

        INNER JOIN shifts s 
            ON s.id = w.shift_id

        WHERE DATE(a.in_date) = '$date'

        GROUP BY 
            e.uuid,
            e.name,
            s.name,
            s.checkin_time,
            s.checkout_time

        ORDER BY e.name ASC
    ");
        return $data;
    }
    function filterGenerate($filter, $prompt){
        if($filter != null){
            $where = ' AND '.$prompt;
        }else{
            $where = $prompt;
        }
        return $filter.$where;
    }
    public function kehadiran_data(Request $request){
        $startdate = $request->start_date;
        $enddate   = $request->end_date;
        $unit      = $request->unit;
        $type      = $request->type;

        $filter = null;

        if ($enddate != null || $startdate != null) {
            if ($enddate != null && $startdate != null) {
                $filter = "w.tanggal BETWEEN '$startdate' AND '$enddate'";
            } else {
                $date = $enddate ?? $startdate;
                $filter = "w.tanggal = '$date'";
            }
        }

        $filter = $unit
            ? $this->filterGenerate($filter, "u.id=$unit")
            : $filter;

        /*
        |--------------------------------------------------------------------------
        | Filter type
        |--------------------------------------------------------------------------
        | type = 1 : hanya karyawan yang memiliki absensi masuk
        | type = 2 : hanya karyawan yang memiliki absensi pulang
        |
        | Jangan langsung menggunakan:
        | a.type = $type
        |
        | karena itu akan menyebabkan pasangan masuk/pulang terpisah.
        */
        if ($type) {
            if ($type == 1) {
                $filter = $this->filterGenerate(
                    $filter,
                    "EXISTS (
                        SELECT 1
                        FROM absen ax
                        WHERE ax.schd_id = w.id
                        AND ax.uuid_karyawan = e.uuid
                        AND ax.type = 1
                    )"
                );
            } elseif ($type == 2) {
                $filter = $this->filterGenerate(
                    $filter,
                    "EXISTS (
                        SELECT 1
                        FROM absen ax
                        WHERE ax.schd_id = w.id
                        AND ax.uuid_karyawan = e.uuid
                        AND ax.type = 2
                    )"
                );
            }
        }

        $data = DB::select("
            SELECT
                e.uuid,
                e.name,
                u.name AS unit,
                u.id AS id_unit,
                w.tanggal,

                s.name AS shift,
                s.checkin_time,
                s.checkout_time,

                MAX(CASE
                    WHEN a.type = 1 THEN a.in_date
                END) AS in_date_masuk,

                MAX(CASE
                    WHEN a.type = 2 THEN a.in_date
                END) AS in_date_pulang,

                MAX(CASE
                    WHEN a.type = 1 THEN a.remark
                END) AS remark_masuk,

                MAX(CASE
                    WHEN a.type = 2 THEN a.remark
                END) AS remark_pulang,

                MAX(CASE
                    WHEN a.type = 1 THEN a.latlong
                END) AS latlong_masuk,

                MAX(CASE
                    WHEN a.type = 2 THEN a.latlong
                END) AS latlong_pulang

            FROM absen a

            INNER JOIN employees e
                ON a.uuid_karyawan = e.uuid

            INNER JOIN worksheadules w
                ON a.schd_id = w.id

            INNER JOIN shifts s
                ON s.id = w.shift_id

            INNER JOIN units u
                ON u.id = e.id_unit

            WHERE $filter

            GROUP BY
                e.uuid,
                e.name,
                u.name,
                u.id,
                w.tanggal,
                s.name,
                s.checkin_time,
                s.checkout_time

            ORDER BY
                w.tanggal ASC,
                e.name ASC
        ");

        return $data;
    }
    public function kehadiran_data_export(Request $request)
    {
        $startdate = $request->start_date;
        $enddate   = $request->end_date;
        $unit      = $request->unit;
        $type      = $request->type;

        $query = DB::table('absen as a')
            ->selectRaw("
                e.uuid,
                e.name,
                u.name AS unit,
                u.id AS id_unit,
                w.tanggal,
                s.name AS shift,
                s.checkin_time,
                s.checkout_time,
                MAX(CASE WHEN a.type = 1 THEN a.in_date END) AS in_date_masuk,
                MAX(CASE WHEN a.type = 2 THEN a.in_date END) AS in_date_pulang,
                MAX(CASE WHEN a.type = 1 THEN a.remark END) AS remark_masuk,
                MAX(CASE WHEN a.type = 2 THEN a.remark END) AS remark_pulang,
                MAX(CASE WHEN a.type = 1 THEN a.latlong END) AS latlong_masuk,
                MAX(CASE WHEN a.type = 2 THEN a.latlong END) AS latlong_pulang
            ")
            ->join('employees as e', 'a.uuid_karyawan', '=', 'e.uuid')
            ->join('worksheadules as w', 'a.schd_id', '=', 'w.id')
            ->join('shifts as s', 's.id', '=', 'w.shift_id')
            ->join('units as u', 'u.id', '=', 'e.id_unit');

        // Filter Tanggal
        if ($startdate != null && $enddate != null) {
            $query->whereBetween('w.tanggal', [$startdate, $enddate]);
        } elseif ($startdate != null || $enddate != null) {
            $date = $startdate ?? $enddate;
            $query->whereDate('w.tanggal', $date);
        }

        // Filter Unit
        if ($unit) {
            $query->where('u.id', $unit);
        }

        // Filter Type (Menggunakan whereExists bawaan Query Builder)
        if ($type) {
            if ($type == 1) {
                $query->whereExists(function ($q) {
                    $q->select(DB::raw(1))
                    ->from('absen as ax')
                    ->whereColumn('ax.schd_id', 'w.id')
                    ->whereColumn('ax.uuid_karyawan', 'e.uuid')
                    ->where('ax.type', 1);
                });
            } elseif ($type == 2) {
                $query->whereExists(function ($q) {
                    $q->select(DB::raw(1))
                    ->from('absen as ax')
                    ->whereColumn('ax.schd_id', 'w.id')
                    ->whereColumn('ax.uuid_karyawan', 'e.uuid')
                    ->where('ax.type', 2);
                });
            }
        }

        // Grouping & Ordering
        $data = $query->groupBy(
                'e.uuid',
                'e.name',
                'u.name',
                'u.id',
                'w.tanggal',
                's.name',
                's.checkin_time',
                's.checkout_time'
            )
            ->orderBy('w.tanggal', 'ASC')
            ->orderBy('e.name', 'ASC')
            ->get();

        $fileName = 'Laporan_Kehadiran_Harian_' . date('Ymd_His') . '.xlsx';
        
        return Excel::download(new LaporanKehadiranExport($data), $fileName);
    }
    
    public function bulanan_data(Request $request){
        $startdate =$request->start_date;
        $enddate =$request->end_date;
        $unit =$request->unit;
        $type =$request->type;
        
        $filter = null;
        if($enddate != null || $startdate != null){
            if($enddate != null && $startdate != null){
                $filter = "w.tanggal BETWEEN '$startdate' AND '$enddate'";
            }else{
                $date = $enddate ?? $startdate;
                $filter = "w.tanggal = '$date'";
            }
        }

        // $filter = "w.tanggal BETWEEN $startdate AND $enddate";
        

        $filter = $unit ? $this->filterGenerate($filter, "u.id=$unit"):$filter;
        // $filter = $type ? $this->filterGenerate($filter, "a.type=$type"):$filter;
        // dd($filter);
        $data = DB::select("SELECT      
            -- DATE_FORMAT(w.tanggal, '%Y-%m') AS bulan,
            e.name,
            u.name as unit,
            SUM(CASE WHEN a.remark = 'Ontime' THEN 1 ELSE 0 END) AS total_ontime,
            SUM(CASE WHEN a.remark = 'Telat' THEN 1 ELSE 0 END) AS total_telat,
            SUM(CASE WHEN w.shift_id  = 4 THEN 1 ELSE 0 END) AS total_libur,
            SUM(CASE WHEN w.shift_id  = 7 THEN 1 ELSE 0 END) AS total_cuti,
            SUM(CASE WHEN w.shift_id  = 8 THEN 1 ELSE 0 END) AS total_sakit

        
        FROM employees e
        left  JOIN worksheadules w ON e.uuid  = w.uuid_employees 
        left JOIN absen a   ON a.schd_id = w.id 
        INNER JOIN  units u ON e.id_unit = u.id
        WHERE $filter
        GROUP BY  e.name, unit -- ,  DATE_FORMAT(w.tanggal, '%Y-%m')
        ORDER BY unit, e.name; 
        ");
        return $data;
    }
    public function bulanan_data_export(Request $request)
    {
        $startdate = $request->start_date;
        $enddate   = $request->end_date;
        $unit      = $request->unit;
        $type      = $request->type; // Jika nantinya digunakan

        // Menggunakan Laravel Query Builder agar aman dari SQL Injection
        $query = DB::table('employees as e')
            ->selectRaw("
                e.name,
                u.name as unit,
                SUM(CASE WHEN a.remark = 'Ontime' THEN 1 ELSE 0 END) AS total_ontime,
                SUM(CASE WHEN a.remark = 'Telat' THEN 1 ELSE 0 END) AS total_telat,
                SUM(CASE WHEN w.shift_id = 4 THEN 1 ELSE 0 END) AS total_libur,
                SUM(CASE WHEN w.shift_id = 7 THEN 1 ELSE 0 END) AS total_cuti,
                SUM(CASE WHEN w.shift_id = 8 THEN 1 ELSE 0 END) AS total_sakit
            ")
            ->leftJoin('worksheadules as w', 'e.uuid', '=', 'w.uuid_employees')
            ->leftJoin('absen as a', 'a.schd_id', '=', 'w.id')
            ->join('units as u', 'e.id_unit', '=', 'u.id');

        // Filter Tanggal
        if ($startdate != null && $enddate != null) {
            $query->whereBetween('w.tanggal', [$startdate, $enddate]);
        } elseif ($startdate != null || $enddate != null) {
            $date = $startdate ?? $enddate;
            $query->whereDate('w.tanggal', $date);
        }

        // Filter Unit
        if ($unit) {
            $query->where('u.id', $unit);
        }

        // Grouping & Ordering
        $data = $query->groupBy('e.name', 'u.name')
                    ->orderBy('u.name')
                    ->orderBy('e.name')
                    ->get();

        // Export data ke Excel menggunakan class LaporanBulananExport
        $fileName = 'Laporan_Bulanan_Kehadiran_' . date('Ymd_His') . '.xlsx';
        
        return Excel::download(new LaporanBulananKehadiranExport($data), $fileName);
    }
    public function chart(Request $req){
        $uuid =  Session::get('uuid');
        $chartSchedule = DB::select("select s.name as name, COUNT(s.name) as value  from worksheadules w 
        INNER JOIN shifts s ON w.shift_id = s.id
        where uuid_employees = '$uuid'
        AND MONTH(w.tanggal) = $req->month
        AND YEAR (w.tanggal) = $req->year
        group by s.name");

        return $chartSchedule;
    }
    public function ChartKedatangan(){
        $uuid =  Session::get('uuid');
        $cartKedatangan = DB::select("WITH bulan_terakhir AS (
        SELECT DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL n MONTH), '%Y-%m') AS bulan
        FROM (
            SELECT 0 AS n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 
            UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL 
            SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9 UNION ALL SELECT 10 
            UNION ALL SELECT 11
        ) AS numbers
        ),
        rekap_absen AS (
        SELECT 
            DATE_FORMAT(in_date, '%Y-%m') AS bulan,
            SUM(CASE WHEN remark = 'Ontime' THEN 1 ELSE 0 END) AS total_ontime,
            SUM(CASE WHEN remark = 'Telat' THEN 1 ELSE 0 END) AS total_telat
        FROM absen
        WHERE in_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
            AND uuid_karyawan = '$uuid'
        GROUP BY DATE_FORMAT(in_date, '%Y-%m')
        )
        SELECT 
        bt.bulan,
        COALESCE(ra.total_ontime, 0) AS total_ontime,
        COALESCE(ra.total_telat, 0) AS total_telat
        FROM bulan_terakhir bt
        LEFT JOIN rekap_absen ra ON bt.bulan = ra.bulan
        ORDER BY bt.bulan ASC");

        return $cartKedatangan;
    }

    
}
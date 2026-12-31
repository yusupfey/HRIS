<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\employees;
use App\Models\jadwalkerja;
use App\Models\shift;
use App\Models\Shift as ModelsShift;
use App\Models\workscheadules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class jadwalkerjaController extends Controller
{
    public function index()
    {
        $user= Auth::user()->name;//ambil data yang login//
        $data = Employee::where('uuid', Session::get('uuid'))->first();
        $uuid= Session::get('uuid');
        // dd($uuid);
        if($data->id_unit==2){
            $worksheadules = DB::select("SELECT employees.*, units.name as Unit
            FROM employees
            INNER JOIN units ON units.id = employees.id_unit
            WHERE
            employees.inactive_date is null 
            ");
        }else{
            $worksheadules = DB::select("SELECT 
            e.uuid,
            e.name,
            u.name as Unit
        FROM employees e
        JOIN units u ON e.id_unit  = u.id
        WHERE 
            e.inactive_date IS NULL
            AND (
                u.id_head_unit IN (
                    SELECT id FROM units WHERE kepala_unit = '$uuid'
                )
                OR
                u.id IN (
                    SELECT id FROM units WHERE kepala_unit = '$uuid'
                )
            )
            ");
                
        }
        // dd($worksheadules);
        return view('pages.shift.jadwalkerja', compact('worksheadules'));

    }

    public function getAllSchedule($period){
        $unit = Employee::where('uuid', Session::get('uuid'))->first();
        $date = explode('-',$period);
        $month = $date[1];
        $year = $date[0];
        $uuid= Session::get('uuid');

        if($unit->id_unit==2){
            $data = Employee::with([
                'unit'
                ,'workSchedule' => function($q) use ($month,$year){
                    $q->with('EmployesSchedule','shift_schedule')
                    ->whereMonth('tanggal',"$month")
                    ->whereYear('tanggal',"$year")
                    ->get();
                }
            ])
            ->whereNull('inactive_date')
            ->get();
        }else{
            // $data = Employee::with([
            //     'unit'
            //     ,'workSchedule' => function($q) use ($month,$year){
            //         $q->with('EmployesSchedule','shift_schedule')
            //         ->whereMonth('tanggal',"$month")
            //         ->whereYear('tanggal',"$year")
            //         ->get();
            //     }
            // ])
            // ->where('id_unit',$unit->id_unit)
            // ->get();
            $data = Employee::with([
                'unit',
                'workSchedule' => function ($q) use ($month, $year) {
                    $q->with(['EmployesSchedule', 'shift_schedule'])
                    ->whereMonth('tanggal', $month)
                    ->whereYear('tanggal', $year);
                }
            ])
            ->whereIn('id_unit', function ($query) use ($uuid) {
                $query->select('id')
                    ->from('units')
                    ->where('kepala_unit', $uuid) // unit yang dikepalai
                    ->orWhereIn('id_head_unit', function ($sub) use ($uuid) {
                        // sub-unit di bawah kepala unit tsb
                        $sub->select('id')
                            ->from('units')
                            ->where('kepala_unit', $uuid);
                    });
            })
            ->whereNull('inactive_date')
            ->get();
        }
        // $worksheadules = workscheadules::with('EmployesSchedule')->whereMonth('tanggal',"01")->whereYear('tanggal',"2025")->get();
        return response()->json($data);
    }

    public function getjamkerja(Request $request){
        // 1. Tarik Data Jadwal Kerja
        $schedule = DB::select("SELECT * FROM worksheadules WHERE uuid_employees = ? AND YEAR(tanggal) = ? AND MONTH(tanggal) = ?", 
            [$request->uuid, $request->year, $request->month]
        );

        // 2. Tarik Data Cuti dengan JOIN (Master & Detail)
        // Asumsi: 
        // - Kolom ID di tabel cuti bernama 'id'
        // - Kolom tanggal di tabel d_cuti bernama 'tanggal' (silakan ganti jika namanya 'tanggal_cuti')
        $cuti = DB::select("
            SELECT d.tanggal_cuti
            FROM cuti c
            JOIN d_cuti d ON c.id = d.id_cuti
            WHERE 
                c.uuid_karyawan = ?
                AND c.status = 1
                AND YEAR(d.tanggal_cuti) = ?
                AND MONTH(d.tanggal_cuti) = ?
        ", [$request->uuid, (int)$request->year, (int)$request->month]);
        
        return response()->json([
            'schedule' => $schedule,
            'cuti' => $cuti
        ]);
    }

    public function pilihjamkerja()
    {
        $unit = Employee::where('uuid', Session::get('uuid'))->first();
        $shift = ModelsShift::where('id_unit', $unit->id_unit)->count();
        if($shift > 0){
            $shift = ModelsShift::where('id_unit', $unit->id_unit)->orWhere('id_unit', null)->orderby('id_unit','desc')->get();
        }else{
            $shift = ModelsShift::where('id_unit', null)->orderby('checkin_time','desc')->get();
        }
        
        $tahun = date('Y');
        $bulan = date('m');
        
        $calculate_date = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun,);
        // dd($calculate_date);

        return view('pages.shift.pilihjamkerja', compact('shift','calculate_date','bulan', 'tahun'));
    }
    public function input(Request $Request)
    {
        abort_unless($this->bolehUbahJadwal($Request->uuid), 403, 'Anda tidak berhak mengubah jadwal karyawan ini.');

        $data = DB::select("select * from worksheadules where uuid_employees=? and YEAR(tanggal)=? and MONTH(tanggal)=?",
            [$Request->uuid, $Request->year, $Request->month]
        );
        // dd($data);
       if (count($data)>0){
        // dd($data);
            foreach($data as $i=>$item){
                if($item->tanggal == $Request->tanggal[$i] && $Request->shift[$i] !==$item->shift_id){
                    $id =$item->id;
                    $workshedules['shift_id'] =$Request->shift[$i];
                    workscheadules::where('id', $id)->update($workshedules);
                    // dd($workshedules);
                }
            }
       }else{
           for ($i=0; $i < count($Request->tanggal); $i++) {
               $workshedules['tanggal'] =$Request->tanggal[$i];
               $workshedules['shift_id'] =$Request->shift[$i];
               $workshedules['uuid_employees'] =$Request->uuid;
               workscheadules::insert($workshedules);
           }
       }
       
        return redirect('/jadwalkerja')->with('success','Update Success');
    }

    // Aturannya sama dengan daftar karyawan di index(): unit 2 boleh semua karyawan aktif,
    // selain itu hanya karyawan di unit yang dikepalai beserta sub-unitnya.
    private function bolehUbahJadwal($uuidKaryawan): bool
    {
        $uuid = Session::get('uuid');
        $pengirim = Employee::where('uuid', $uuid)->first();
        if (!$pengirim || !$uuidKaryawan) {
            return false;
        }

        $target = Employee::where('uuid', $uuidKaryawan)->whereNull('inactive_date');

        if ($pengirim->id_unit != 2) {
            $target->whereIn('id_unit', function ($query) use ($uuid) {
                $query->select('id')
                    ->from('units')
                    ->where('kepala_unit', $uuid)
                    ->orWhereIn('id_head_unit', function ($sub) use ($uuid) {
                        $sub->select('id')
                            ->from('units')
                            ->where('kepala_unit', $uuid);
                    });
            });
        }

        return $target->exists();
    }

 }
     

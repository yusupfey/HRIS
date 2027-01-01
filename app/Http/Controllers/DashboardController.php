<?php

namespace App\Http\Controllers;

use App\Models\absen as Absen;
use App\Models\Approve;
use App\Models\Employee;
use App\Models\workscheadules;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index(){
        $data = DB::table('worksheadules')
            ->join('shifts', 'shifts.id', '=', 'worksheadules.shift_id')
            ->select('worksheadules.id', 'worksheadules.tanggal', 'shifts.id as shift_id', 'shifts.name', 'shifts.checkin_time', 'shifts.checkout_time')
            ->where('worksheadules.tanggal', date('Y-m-d'))
            ->where('worksheadules.uuid_employees', Session::get('uuid'))
            ->first();
        
        $in_date = date('H:i:s');
        $masuk = DB::table('absen')
            ->select('in_date', 'type')
            ->where('schd_id', $data->id ?? null)
            ->get();
    
        $absen = $masuk->firstWhere('type', 1);
        $pulang = $masuk->firstWhere('type', 2);
    
        date_default_timezone_set('Asia/Jakarta');
        $realtime = date('H:i:s');
        // dd($realtime);
    
        $checkin_time = date('H:i:s', strtotime($data->checkin_time ?? null) - 3600);//satuan detik dalam 1jm
        $checkin = $realtime >= $checkin_time && is_null($absen);
    
        $checkout_time = date('H:i:s', strtotime($data->checkout_time ?? null) - 600);//satuan detik 10mnit
        $checkout = $realtime >= $checkout_time && is_null($pulang);
        $uuid = Session::get('uuid');
        // shift yang tidak memerlukan  tombol
        $noabsen = in_array($data->shift_id ?? null, [4, 7, 8]);

        $user = Employee::where('uuid',Session::get('uuid'))->first();

        // Jatah & sisa cuti tahunan (pemakai role karyawan/kepala_unit/sdm/admin)
        $jatahCuti = 0;
        $sisaCuti = 0;
        if ($user) {
            $cutiData = \App\Http\Controllers\cutiController::sisaCutiTahunan($uuid);
            $jatahCuti = $cutiData['jatah'] ?? 0;
            $sisaCuti = $cutiData['sisa'] ?? 0;
        }

        // Pending approval count for approver roles
        $role = strtolower(trim((string) ($user->role ?? Auth::user()->role ?? '')));
        $pendingApprovals = 0;
        if (in_array($role, ['kepala_unit'], true)) {
            $pendingApprovals = Approve::whereNull('approve')
                ->where('uuid_atasan', $uuid)
                ->where(function($q){ $q->where('approval_step', 1)->orWhereNull('approval_step'); })
                ->count();
        } elseif (in_array($role, ['sdm', 'direktur', 'admin'], true)) {
            $pendingApprovals = Approve::whereNull('approve')
                ->where(function($q) use ($uuid) {
                    $q->whereNull('uuid_atasan')->where('approval_step', 2)
                      ->orWhere('uuid_atasan', $uuid);
                })
                ->count();
        }
    
        return view('dashboard2', compact('data', 'masuk', 'absen', 'pulang', 'checkin', 'checkout', 'noabsen','uuid', 'user', 'pendingApprovals', 'role', 'jatahCuti', 'sisaCuti'));
    }

    
    public function TodaySchd(Request $request)
    {
        $uuid = $request->user()->uuid;        // cek dulu data di hari kemarin
        // $date =  date('Y-m-d');
        //     $cek_jadwal_kemarin = DB::select("select 
        //     worksheadules.id, 
        //     worksheadules.tanggal, 
        //     shifts.id as shift_id, 
        //     shifts.name, shifts.checkin_time, 
        //     shifts.checkout_time, 
        //     absen.in_date from 
        //     worksheadules inner join shifts on worksheadules.shift_id=shifts.id 
        //     left join absen on worksheadules.id=absen.schd_id and absen.type=2
        //     WHERE worksheadules.tanggal = DATE_SUB('$date', INTERVAL 1 DAY) 
        //     and shifts.checkin_time > shifts.checkout_time
        //     and worksheadules.uuid_employees ='$uuid'");
        //     if( count($cek_jadwal_kemarin) > 0){
        //         //return $cek_jadwal_kemarin[0]->in_date;
        //         if($cek_jadwal_kemarin[0]->in_date == null){
        //         $check_shift_malam =true;
        //         }else{
        //         $check_shift_malam =false;
        //         }


        //     }else{
        //         $check_shift_malam =false;
        //     }
        
        // // $jadwal = DB::table('worksheadules')
        // // ->join('shifts', 'shifts.id', '=', 'worksheadules.shift_id')
        // // ->where('worksheadules.tanggal', date('Y-m-d'))
        // // ->where('worksheadules.uuid_employees', $uuid)->first();
        
        // if($check_shift_malam){
        //     // jadwal lintas hari
        //     $data = DB::select("select worksheadules.id, worksheadules.tanggal, shifts.id as shift_id, shifts.name, shifts.checkin_time, shifts.checkout_time from 
        //     worksheadules inner join shifts on worksheadules.shift_id=shifts.id WHERE worksheadules.tanggal = DATE_SUB('$date', INTERVAL 1 DAY) 
        //     and shifts.checkin_time > shifts.checkout_time
        //     and worksheadules.uuid_employees ='$uuid'");
        //     $data = $data[0];
        // }else{
        //     $data = DB::table('worksheadules')
        //         ->join('shifts', 'shifts.id', '=', 'worksheadules.shift_id')
        //         ->select('worksheadules.id', 'worksheadules.tanggal', 'shifts.id as shift_id', 'shifts.name', 'shifts.checkin_time', 'shifts.checkout_time')
        //         ->where('worksheadules.tanggal', date('Y-m-d'))
        //         ->where('worksheadules.uuid_employees', $uuid)
        //         ->first();
        // }
        // // return $data;
        // $in_date = date('H:i:s');
        // $masuk = DB::table('absen')
        //     ->select('in_date', 'type')
        //     ->where('schd_id', $data->id ?? null)
        //     ->get();
    
        // $absen = $masuk->firstWhere('type', 1);
        // $pulang = $masuk->firstWhere('type', 2);
    
        // $realtime = date('H:i:s');
        // // dd($realtime);
    
        // $checkin_time = date('H:i:s', strtotime($data->checkin_time ?? null) - 3600);//satuan detik dalam 1jm
        // $checkin = $realtime >= $checkin_time && is_null($absen);
    
        // $checkout_time = date('H:i:s', strtotime($data->checkout_time ?? null) - 600);//satuan detik 10mnit
        // $checkout = $realtime >= $checkout_time && is_null($pulang);
    
        // // shift yang tidak memerlukan  tombol
        // $noabsen = in_array($data->shift_id ?? null, [4, 7, 8]);
        // $result =[
        //     "message"=>"Berhasil",
        //     "data"=>[
        //         "schd"=>$data,
        //         "masuk" => $absen,
        //         "pulang" => $pulang,
        //         "tanggal" => date('Y-m-d H:m:s'),
        //         "buttonCriteria" => $noabsen 
        //     ]
        // ];
        // return response()->json($result,200);
        // return view('dashboard2', compact('data', 'masuk', 'absen', 'pulang', 'checkin', 'checkout', 'noabsen'));

        $date = date('Y-m-d');

        // --- PERBAIKAN 1: Query Cek Jadwal Kemarin (Lebih Aman & Efisien) ---
        // Kita cek apakah ada jadwal kemarin yang shift malam (checkin > checkout)
        // DAN user belum melakukan checkout (absen type 2 masih null/kosong)
        $cek_jadwal_kemarin = DB::select("
            SELECT 
                worksheadules.id, 
                worksheadules.tanggal, 
                shifts.id as shift_id, 
                shifts.name, 
                shifts.checkin_time, 
                shifts.checkout_time, 
                absen.in_date 
            FROM worksheadules 
            INNER JOIN shifts ON worksheadules.shift_id = shifts.id 
            LEFT JOIN absen ON worksheadules.id = absen.schd_id AND absen.type = 2
            WHERE 
                worksheadules.tanggal = DATE_SUB(?, INTERVAL 1 DAY) 
                AND shifts.checkin_time > shifts.checkout_time
                AND worksheadules.uuid_employees = ?
            LIMIT 1
        ", [$date, $uuid]);

        $data = null;

        // --- PERBAIKAN 2: Logic Penentuan Jadwal Aktif ---
        if (!empty($cek_jadwal_kemarin) && $cek_jadwal_kemarin[0]->in_date == null) {
            // KONDISI: Masuk Shift Malam Kemarin & Belum Checkout
            // Maka sistem akan "memegang" jadwal kemarin agar user bisa checkout dulu
            $data = $cek_jadwal_kemarin[0];
        } else {
            // KONDISI: Tidak ada tanggungan shift malam, ambil jadwal HARI INI
            $data = DB::table('worksheadules')
                ->join('shifts', 'shifts.id', '=', 'worksheadules.shift_id')
                ->select('worksheadules.id', 'worksheadules.tanggal', 'shifts.id as shift_id', 'shifts.name', 'shifts.checkin_time', 'shifts.checkout_time')
                ->where('worksheadules.tanggal', $date)
                ->where('worksheadules.uuid_employees', $uuid)
                ->first();
        }

        // --- Ambil Data Absen dari Jadwal yang Terpilih ($data) ---
        $masuk_db = collect([]); // Default collection kosong untuk mencegah error
        if ($data) {
            $masuk_db = DB::table('absen')
                ->select('in_date', 'type')
                ->where('schd_id', $data->id)
                ->get();
        }

        $absen = $masuk_db->firstWhere('type', 1);
        $pulang = $masuk_db->firstWhere('type', 2);

        // --- Cek Kriteria Tombol (Shift tanpa absen) ---
        $shift_id = $data ? $data->shift_id : null; 
        $noabsen = in_array($shift_id, [4, 7, 8]) || is_null($shift_id);

        // --- RETURN JSON (Format TETAP SAMA) ---
        $result = [
            "message" => "Berhasil",
            "data" => [
                "schd" => $data,
                "masuk" => $absen,
                "pulang" => $pulang,
                // PERBAIKAN KECIL: H:m (Month) diganti H:i (Minutes) agar jam server akurat
                "tanggal" => date('Y-m-d H:i:s'), 
                "buttonCriteria" => $noabsen 
            ]
        ];

        return response()->json($result, 200);
    }
    // public function absen(Request $request){
            
    //         $schedules = DB::table('worksheadules')
    //         ->join('shifts','shifts.id','=','worksheadules.shift_id')
    //         ->select('shifts.checkin_time','shifts.checkout_time')
    //         ->where('worksheadules.id', $request->schd_id)
    //         ->first();
            
            
    //     $chekcin = new DateTime($schedules->checkin_time);
    //     $checkout = new DateTime($schedules->checkout_time);

    //     switch ($request->mode) {
    //         case 'checkin':
    //             $type = 1;
    //             $remark = date('Y-m-d H:i:s') > $schedules->checkin_time ? 'Telat':'Ontime';
    //             break;
    //         case 'checkout':
    //             $type = 2;
    //             $remark='';
    //             if(date('H:i:s') < $schedules->checkout_time){
    //                 $code = 400;
    //                 $message = 'Anda Tidak bisa absense pulang, waktu pulang pukul'. $schedules->checkout_time;
    //                 return response()->json([
    //                     'response'=> [
    //                         'metadata'=> [
    //                             'code'=>$code,
    //                             'message'=>"gagal"
    //                         ],
    //                         "data"=>$message
    //                     ]
    //                 ]);
    //             }
                
    //             break;
    //         default:
    //             # code.
    //             break;
    //     }
    //     date_default_timezone_set('Asia/Jakarta');
    //     $checkExist = Absen::where('schd_id', $request->schd_id)->where('type', $type)->first();
    //     $checkExistAbsenMasuk = Absen::where('schd_id', $request->schd_id)->where('type', 1)->first();
    //     if(isset($checkExist)){
    //         $code = 400;
    //         $message = 'Gagal';
    //         $resdata = 'Data tidak dapat di proses, Anda telah melakukan absen pukul'.$checkExist->in_date;
    //     }elseif($type == 2 && !isset($checkExistAbsenMasuk)){
    //         $code = 400;
    //         $message = 'Gagal';
    //         $resdata = 'Anda Belum Melakukan Absen Masuk !';
    //     }else{
    //         $indate = date('Y-m-d H:i:s');
    //         $data['uuid_karyawan'] = Session::get('uuid');
    //         $data['type'] = $type; 
    //         $data['in_date'] = $indate; 
    //         $data['schd_id'] = $request->schd_id; 
    //         $data['latlong'] = $request->input('latlong'); 
    //         $data['remark'] = $remark; 
    //         Absen::create($data);

    //         $code = 200;
    //         $message = 'Berhasil';
    //         $resdata = $indate;    
    //     }
    //     return response()->json([
    //         'response'=> [
    //             'metadata'=> [
    //                 'code'=>$code,
    //                 'message'=>$message
    //             ],
    //             'data'=> $resdata 
    //         ]
    //     ], $code);
    // }
    public function absen(Request $request){
            
        date_default_timezone_set('Asia/Jakarta');
        $indate = date('Y-m-d H:i:s');

        $schedules = DB::table('worksheadules')
        ->join('shifts','shifts.id','=','worksheadules.shift_id')
        ->select('shifts.checkin_time','shifts.checkout_time','worksheadules.tanggal')
        ->where('worksheadules.id', $request->schd_id)
        ->where('worksheadules.uuid_employees', $request->user()->uuid)
        ->first();

        if (!$schedules) {
            return response()->json([
                'response' => [
                    'metadata' => ['code' => 404, 'message' => 'Jadwal tidak ditemukan'],
                    'data' => 'Jadwal tidak ditemukan'
                ]
            ], 404);
        }
        
        $CI = date('H:i', strtotime($schedules->checkin_time ?? null) );
        $CO = date('H:i', strtotime($schedules->checkout_time ?? null) );
        $startTime = Carbon::createFromFormat('H:i', $CI);
        $endTime = Carbon::createFromFormat('H:i', $CO);
        $date = date('H:i');

        // Hitung selisih waktu
        $diffInHours = $startTime->diffInHours($endTime);
        $selisihSaatIni = $startTime->diffInHours($date);


        // // pulang condiiton
        $pulang = $selisihSaatIni > $diffInHours ? true:false;
            

        switch ($request->mode) {
            case 'checkin':
                // $checkin_time = date('H:i:s', strtotime($schedules->checkin_time ?? null) - 3600);//satuan detik dalam 1jm
                // if(date('Y-m-d H:i:s') <= $checkin_time){
                //     $code = 400;
                //     $message = 'Anda tidak bisa check-in, Check-in dimulai pukul '. $checkin_time;
                //     return response()->json([
                //         'response'=> [
                //             'metadata'=> [
                //                 'code'=>$code,
                //                 'message'=>"gagal"
                //             ],
                //             "data"=>$message
                //         ]
                //     ],$code);
                // }
                $type = 1;
                // $remark = date('Y-m-d H:i:s') > date("$schedules->tanggal $schedules->checkin_time") ? 'Telat':'Ontime';
                // 1. Ambil Waktu Sekarang (Lengkap Tgl + Jam)
                $waktu_absen_aktual = $indate; 

                // 2. Gabungkan Tanggal Jadwal + Jam Masuk Jadwal
                // Hasil: "2026-02-01 20:00:00"
                $jadwal_masuk_lengkap = "$schedules->tanggal $schedules->checkin_time"; 

                // 3. Bandingkan dalam format Detik (Timestamp)
                if (strtotime($waktu_absen_aktual) > strtotime($jadwal_masuk_lengkap)) {
                    $remark = 'Telat';
                } else {
                    $remark = 'Ontime';
                }
                break;
            case 'checkout':
                $checkout_time = $schedules->checkout_time;//satuan detik dalam 1jm
                if(!$pulang){
                    $code = 400;
                    $message = 'Anda tidak bisa check-out, checkout dimulai pukul '. $checkout_time;
                    return response()->json([
                        'response'=> [
                            'metadata'=> [
                                'code'=>$code,
                                'message'=>"gagal"
                            ],
                            "data"=>$message
                        ]
                    ],$code);
                }
                
                if($CI > $CO){
                    if($schedules->tanggal == date('Y-m-d')){
                        $code = 400;
                        $message = 'Anda tidak bisa check-out, checkout dimulai besok pukul '. $checkout_time;
                        return response()->json([
                            'response'=> [
                                'metadata'=> [
                                    'code'=>$code,
                                    'message'=>"gagal"
                                ],
                                "data"=>$message
                            ]
                        ],$code);
                    }
                }
                $type = 2;
                $remark='';
                
                break;
            default:
                # code.
                break;
        }
        $checkExist = Absen::where('schd_id', $request->schd_id)->where('type', $type)->first();
        $checkExistAbsenMasuk = Absen::where('schd_id', $request->schd_id)->where('type', 1)->first();
        if(isset($checkExist)){
            $code = 400;
            $message = 'Gagal';
            $resdata = 'Data tidak dapat di proses, Anda telah melakukan absen pukul '.$checkExist->in_date;
        }elseif($type == 2 && !isset($checkExistAbsenMasuk)){
            $code = 400;
            $message = 'Gagal';
            $resdata = 'Anda Belum Melakukan Absen Masuk !';
        }else{
            $data['uuid_karyawan'] = Session::get('uuid');
            $data['type'] = $type; 
            $data['in_date'] = $indate; 
            $data['schd_id'] = $request->schd_id; 
            $data['latlong'] = $request->input('latlong'); 
            $data['remark'] = $remark; 
            Absen::create($data);

            $code = 200;
            $message = 'Berhasil';
            $resdata = $indate;    
        }
        return response()->json([
            'response'=> [
                'metadata'=> [
                    'code'=>$code,
                    'message'=>$message
                ],
                'data'=> $resdata 
            ]
        ], $code);
    }
    public function absenMobile(Request $request){
            
        date_default_timezone_set('Asia/Jakarta');
        $indate = date('Y-m-d H:i:s');

        // paksa uuid dari user yang terautentikasi, bukan dari request
        $request->merge(['uuid' => $request->user()->uuid]);

        $schedules = DB::table('worksheadules')
        ->join('shifts','shifts.id','=','worksheadules.shift_id')
        ->select('shifts.checkin_time','shifts.checkout_time','worksheadules.tanggal')
        ->where('worksheadules.id', $request->schd_id)
        ->where('worksheadules.uuid_employees', $request->user()->uuid)
        ->first();

        if (!$schedules) {
            return response()->json([
                'response' => [
                    'metadata' => ['code' => 404, 'message' => 'Jadwal tidak ditemukan'],
                    'data' => 'Jadwal tidak ditemukan'
                ]
            ], 404);
        }
        
        $CI = date('H:i', strtotime($schedules->checkin_time ?? null) );
        $CO = date('H:i', strtotime($schedules->checkout_time ?? null) );
        $startTime = Carbon::createFromFormat('H:i', $CI);
        $endTime = Carbon::createFromFormat('H:i', $CO);
        $date = date('H:i');

        // Hitung selisih waktu
        $diffInHours = $startTime->diffInHours($endTime);
        $selisihSaatIni = $startTime->diffInHours($date);


        // // pulang condiiton
        $pulang = $selisihSaatIni > $diffInHours ? true:false;
            

        switch ($request->mode) {
            case 'checkin':
                // $checkin_time = date('H:i:s', strtotime($schedules->checkin_time ?? null) - 3600);//satuan detik dalam 1jm
                // if(date('Y-m-d H:i:s') <= $checkin_time){
                //     $code = 400;
                //     $message = 'Anda tidak bisa check-in, Check-in dimulai pukul '. $checkin_time;
                //     return response()->json([
                //         'response'=> [
                //             'metadata'=> [
                //                 'code'=>$code,
                //                 'message'=>"gagal"
                //             ],
                //             "data"=>$message
                //         ]
                //     ],$code);
                // }
                $type = 1;
                // $remark = date('Y-m-d H:i:s') > date("$schedules->tanggal $schedules->checkin_time") ? 'Telat':'Ontime';
                // 1. Ambil Waktu Sekarang (Lengkap Tgl + Jam)
                $waktu_absen_aktual = $indate; 

                // 2. Gabungkan Tanggal Jadwal + Jam Masuk Jadwal
                // Hasil: "2026-02-01 20:00:00"
                $jadwal_masuk_lengkap = "$schedules->tanggal $schedules->checkin_time"; 

                // 3. Bandingkan dalam format Detik (Timestamp)
                if (strtotime($waktu_absen_aktual) > strtotime($jadwal_masuk_lengkap)) {
                    $remark = 'Telat';
                } else {
                    $remark = 'Ontime';
                }
                break;
            case 'checkout':
                $checkout_time = $schedules->checkout_time;//satuan detik dalam 1jm
                if(!$pulang){
                    $code = 400;
                    $message = 'Anda tidak bisa check-out, checkout dimulai pukul '. $checkout_time;
                    return response()->json([
                        'response'=> [
                            'metadata'=> [
                                'code'=>$code,
                                'message'=>"gagal"
                            ],
                            "data"=>$message
                        ]
                    ],$code);
                }
                
                if($CI > $CO){
                    if($schedules->tanggal == date('Y-m-d')){
                        $code = 400;
                        $message = 'Anda tidak bisa check-out, checkout dimulai besok pukul '. $checkout_time;
                        return response()->json([
                            'response'=> [
                                'metadata'=> [
                                    'code'=>$code,
                                    'message'=>"gagal"
                                ],
                                "data"=>$message
                            ]
                        ],$code);
                    }
                }
                $type = 2;
                $remark='';
                
                break;
            default:
                # code.
                break;
        }
        $checkExist = Absen::where('schd_id', $request->schd_id)->where('type', $type)->first();
        $checkExistAbsenMasuk = Absen::where('schd_id', $request->schd_id)->where('type', 1)->first();
        if(isset($checkExist)){
            $code = 400;
            $message = 'Gagal';
            $resdata = 'Data tidak dapat di proses, Anda telah melakukan absen pukul '.$checkExist->in_date;
        }elseif($type == 2 && !isset($checkExistAbsenMasuk)){
            $code = 400;
            $message = 'Gagal';
            $resdata = 'Anda Belum Melakukan Absen Masuk !';
        }else{
            $data['uuid_karyawan'] = $request->uuid;
            $data['type'] = $type; 
            $data['in_date'] = $indate; 
            $data['schd_id'] = $request->schd_id; 
            $data['latlong'] = $request->input('latlong'); 
            $data['remark'] = $remark; 
            Absen::create($data);

            $code = 200;
            $message = 'Berhasil';
            $resdata = $indate;    
        }
        return response()->json([
            'response'=> [
                'metadata'=> [
                    'code'=>$code,
                    'message'=>$message
                ],
                'data'=> $resdata 
            ]
        ], $code);
    }
    public function HistoryAbsen(Request $request)
    {
        $uuid = $request->user()->uuid;
        $data = DB::select("select  * from absen where uuid_karyawan = ? order by id desc LIMIT 10", [$uuid]);
        
        return response()->json([
            'response'=> [
                'metadata'=> [
                    'code'=>200,
                    'message'=>"Berhasil"
                ],
                'data'=> $data 
            ]
        ], 200);
        
    }
}

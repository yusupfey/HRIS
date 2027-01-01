<?php

namespace App\Http\Controllers;

use App\Models\Approve;
use App\Models\cuti;
use App\Models\d_cuti;
use App\Models\Employee;
use App\Models\Reference;
use App\Models\Unit;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class cutiController extends Controller
{
    public function index ()
    {
        $user= Auth::user()->uuid;//nyokot data nu login//
        $cuti = DB::select("SELECT e1.name,dr.val_name as cuti, units.name as unit, cuti.*, e2.name as pengganti_name, dr.val_name FROM cuti
            LEFT JOIN employees e1 on e1.uuid=cuti.uuid_karyawan
            LEFT JOIN units on e1.id_unit=units.id
            LEFT JOIN d_references dr on dr.val=cuti.jenis_cuti and reference_id=1
            LEFT JOIN employees e2 on e2.uuid=cuti.karyawan_pengganti 
            where cuti.uuid_karyawan=?
            ORDER BY cuti.id desc", [$user]);
        // dd($cuti);
        // $cuti = cuti::join('employees', 'cuti.uuid_karyawan', '=', 'employees.uuid') // Asumsi kolom uuid_karyawan ada di tabel izin
        // ->select('employees.name','cuti.*')
        // ->get();
        // dd($cuti);

    return view('cuti.index', compact('cuti','user'));
    }
    // public function getunit($getUnit, $arr = []){
    //     $array = $arr;
    //     $units = DB::table('units as u')
    //     ->join('employees as e', 'e.uuid', '=', 'u.kepala_unit')
    //     ->select('e.name as nama_karyawan', 'u.*')
    //     ->where('u.id', '=', $getUnit)
    //     ->get();
    //     if(count($units) > 0){
    //         // dd('ada data');
    //         foreach ($units as $key => $value) {
    //             array_push($array, $value);
    //             $return = true;
    //         }
    //     }else{
    //     $return = false;
    //     }
    //     if(!$return){
    //         return $array;
    //     }else{
    //         return (new cutiController)->getunit($value->id_head_unit, $array);
    //     }



    // }
    public function getunit($getUnit, $arr = [])
    {
        $array = $arr;

        // Kepala Unit
        $unit = DB::table('units as u')
            ->leftJoin('employees as e', 'e.uuid', '=', 'u.kepala_unit')
            ->select(
                'u.id',
                'u.name as nama_unit',
                'u.kepala_unit',
                'e.name as nama_karyawan'
            )
            ->where('u.id', $getUnit)
            ->first();

        if ($unit) {
            $array[] = (object) [
                'id_unit'       => $unit->id,
                'nama_unit'     => $unit->nama_unit,
                'kepala_unit'     => $unit->kepala_unit,
                'nama_karyawan' => $unit->nama_karyawan,
                'role'          => 'Kepala Unit',
            ];
        }

        // SDM
        $sdm = DB::table('units as u')
            ->leftJoin('employees as e', 'e.uuid', '=', 'u.kepala_unit')
            ->select(
                'u.id',
                'u.name as nama_unit',
                'u.kepala_unit',
                'e.name as nama_karyawan'
            )
            ->where('u.id', 2)
            ->first();

        if ($sdm) {
            $array[] = (object) [
                'id_unit'       => $sdm->id,
                'kepala_unit'     => $sdm->kepala_unit,
                'nama_unit'     => $sdm->nama_unit,
                'nama_karyawan' => $sdm->nama_karyawan,
                'role'          => 'SDM',
            ];
        }

        return collect($array);
    }
    public function getcuti()
    {
        $uuid = Auth::user()->uuid;  
        $employees = Employee::where('uuid', '=', Session::get('uuid'))->first(); 

        $karyawan_pengganti = Employee::where('id_unit', '=', $employees->id_unit)
            ->where('uuid', '!=', $employees->uuid)
            ->get(); 

        $reference = DB::table('d_references')
            ->where('reference_id', 1)
            ->get();

        $employees = DB::table('employees as e')
            ->join('units as u', 'e.id_unit', '=', 'u.id')
            ->select('e.id AS employee_id', 'e.uuid', 'u.id AS unit_id', 'u.name AS unit_name', 'u.kepala_unit', 'u.id_head_unit')
            ->where('e.uuid', $uuid)
            ->first();

        if ($employees) {
            // $units = collect((new cutiController)->getunit($employees->unit_id))->where('id', '!=', 1);
            $units = collect((new cutiController)->getunit($employees->unit_id));
            
            // dd($units);
            return view('cuti.ajukancuti', [
                'employees' => $karyawan_pengganti,
                'units' => $units,
                'reference' => $reference
            ]);
        } else {
            return redirect()->back()->with('error', 'Data karyawan tidak ditemukan.');
        }
    }

    public function store(Request $request){
        $request->validate([
            "jenis_cuti"=>"Required",
            'jumlah' => [
                'required',
                'numeric',
                'min:1',
                function ($attribute, $value, $fail) use ($request) {
                    if ((int) $request->jenis_cuti === 1 && (int) $value > 3) {
                        $fail('Untuk cuti tahunan, jumlah cuti tidak boleh lebih dari 3.');
                    }
                },
            ],
            // "karyawan_pengganti"=>"nullable",
            "keterangan"=>"Required",

            ]);
            $request['approved_pengganti'] = null;
        //  if ($request->has('karyawan_pengganti')) {
        //         $request['karyawan_pengganti'] = $request->karyawan_pengganti;
        //     }
            $request['status'] = 0;
            $request['tanggal'] = date('Y-m-d');
            $request['tanggal_cuti'] = $request->tanggal_cuti;
            $request['karyawan_pengganti'] = $request->karyawan_pengganti;


            $uuid = Auth::user()->uuid;

            $employee = DB::table('employees')
                ->where('uuid', $uuid)
                ->first();
            

                
            if($employee){

                cuti::create([
                    'uuid_karyawan' => $uuid,
                    'jenis_cuti' => $request->input('jenis_cuti'),
                    'jumlah' => $request->input('jumlah'),
                    'tanggal' => $request->input('tanggal'),
                    'karyawan_pengganti' => $request->input('karyawan_pengganti'),
                    'keterangan' => $request->input('keterangan'),
                    'approved_pengganti' => $request->input('approved_pengganti') ?: null,
                    'status' => $request->input('status') ?? 0,
                    

                ]);
                    $cuti = cuti::latest()->first();
        
                    $requester = Auth::user();
                    $isKepalaUnit = strtolower(trim((string) $requester->role)) === 'kepala_unit';

                    if ($isKepalaUnit) {
                        // kepala unit -> langsung SDM (step 2)
                        Approve::create([
                            'id_permohonan' => $cuti->id,
                            'jenis_permohonan' => 1,
                            'uuid_atasan' => null,
                            'approval_step' => 2,
                        ]);
                    } else {
                        // karyawan -> kepala unit (step 1) lalu SDM (step 2), tanpa mengunci urutan
                        for ($i=0; $i < count($request->persetujuan); $i++) {
                            Approve::create([
                                'id_permohonan' => $cuti->id,
                                'jenis_permohonan' => 1,
                                'uuid_atasan' => $request->persetujuan[$i],
                                'approval_step' => 1,
                            ]);
                        }
                        Approve::create([
                            'id_permohonan' => $cuti->id,
                            'jenis_permohonan' => 1,
                            'uuid_atasan' => null,
                            'approval_step' => 2,
                        ]);
                    }

                        for ($i=0; $i < count($request->tanggal_cuti); $i++) {
                            if($request->tanggal_cuti[$i] !=null){
                                d_cuti::create([
                                    'id_cuti'=> $cuti->id,
                                    'tanggal_cuti'=>$request->tanggal_cuti[$i]
                                ]);
                            }
                        }
                            // $cuti->status = 1;
                            // $cuti->save();

                        
                        return redirect()->route('cuti.index')->with('success', 'Cuti berhasil diajukan.');
                        }else {
                            return redirect()->back()->with('error', 'Data karyawan tidak ditemukan.');
                            
            }  
        }
    public function formupdatee($id)
    {
    
        $cuti = Cuti::findOrFail($id);
        abort_unless($cuti->uuid_karyawan === auth()->user()->uuid, 403, 'Bukan pengajuan Anda.');
        $cuti->tanggal = Carbon::parse($cuti->tanggal)->format('Y-m-d');

        $d_cuti = d_cuti::where('id_cuti', $id)->get();
        $reference=DB::table('d_references')->where('reference_id',1)->get();
        // dd($reference);

        $employee = Employee::where('uuid', '=', Session::get('uuid'))->first();
    //karyawan pengganti
        $employees = Employee::where('id_unit', '=', $employee->id_unit)
                            ->where('uuid', '!=', $employee->uuid)
                            ->get();  
                            // dd($employees);
        return view('cuti.updatecuti', compact('cuti', 'employees', 'd_cuti','reference','employee'));
    }

    public function update(Request $request, $id)
    {
        
        $request->validate([
            'jenis_cuti' => 'required',
            'keterangan' => 'required',
            'jumlah' => 'required|integer',
            'tanggal' => 'required|date',
            'karyawan_pengganti' => 'nullable',
            // 'tanggal_cuti' => 'required|array', 
            // 'tanggal_cuti.*' => 'required|date',
        ]);

        // Update data cuti
        $cuti = Cuti::findOrFail($id);
        abort_unless($cuti->uuid_karyawan === auth()->user()->uuid, 403, 'Bukan pengajuan Anda.');
        $cuti->jenis_cuti = $request->jenis_cuti;
        $cuti->tanggal = $request->tanggal;
        $cuti->keterangan = $request->keterangan;
        $cuti->jumlah = $request->jumlah;
        $cuti->karyawan_pengganti = $request->karyawan_pengganti;
        $cuti->save();
        d_cuti::where('id_cuti', $id)->delete();

        foreach ($request->tanggal_cuti as $i=>$tanggal_cuti) {
            if($request->tanggal_cuti[$i] !=null){
                d_cuti::create([
                    'id_cuti' => $cuti->id,
                    'tanggal_cuti' => $tanggal_cuti,
                ]);
            }
        }
        return redirect()->route('cuti.index')->with('success', 'Data cuti berhasil diperbarui!');
    }
    public function hapus($cuti)
    {
        // Temukan data cuti berdasarkan ID
        $cuti = Cuti::findOrFail($cuti);
        abort_unless($cuti->uuid_karyawan === auth()->user()->uuid, 403, 'Bukan pengajuan Anda.');
        if ($cuti) {
            
            Approve::where('id_permohonan', $cuti->id)->delete();
            DB::table('d_cuti')->where('id_cuti', $cuti->id)->delete();

            $cuti->delete();

            return redirect('/cuti')
                ->with('success', 'Pengajuan berhasil di Cancel');
        }
    }
    static function sisaCutiTahunan($uuid){
        try {
            $tahun = date('Y');
            // 🔥 total cuti yang sudah diambil (approved)
            $cutiTerpakai = DB::table('cuti')
                ->where('uuid_karyawan', $uuid)
                ->whereYear('tanggal', $tahun)
                ->where('jenis_cuti', 1)
                // ->where('status', 1) // 1 = approved
                ->sum('jumlah'); // Jika tidak ada data, sum() otomatis mengembalikan 0

            // Gunakan value() untuk langsung mengambil nilai kolom, dan beri fallback '0' jika data tidak ditemukan (?? 0)
            $jatahCuti = Employee::where('uuid', $uuid)->value('jatah_cuti') ?? 0;

            $sisa = $jatahCuti - $cutiTerpakai;

            return [
                'jatah'    => $jatahCuti,
                'terpakai' => (int) $cutiTerpakai,
                // max(0, $sisa) adalah cara lebih singkat untuk $sisa < 0 ? 0 : $sisa
                'sisa'     => max(0, $sisa), 
            ];
        } catch (\Throwable $th) {
            //throw $th;
            return  ['message'=>$th->getMessage()];
        }
    }
    public function getCutiApi(Request $request)
    {
        $uuid = $request->user()->uuid;

        $cuti = DB::select("
            SELECT 
                cuti.*,
                e1.name,
                units.name as unit,
                dr.val_name as cuti,
                e2.name as pengganti_name,
                dc.tanggal_cuti
            FROM cuti
            LEFT JOIN employees e1 on e1.uuid=cuti.uuid_karyawan
            LEFT JOIN units on e1.id_unit=units.id
            LEFT JOIN d_references dr on dr.val=cuti.jenis_cuti and dr.reference_id=1
            LEFT JOIN employees e2 on e2.uuid=cuti.karyawan_pengganti
            LEFT JOIN (SELECT id_cuti, GROUP_CONCAT(tanggal_cuti ORDER BY tanggal_cuti) as tanggal_cuti FROM d_cuti GROUP BY id_cuti) dc on dc.id_cuti = cuti.id
            WHERE cuti.uuid_karyawan = ?
            ORDER BY cuti.id desc
        ", [$uuid]);

        $sisacuti = $this->sisaCutiTahunan($uuid);


        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data' => $cuti,
            'sisacuti' => $sisacuti
        ]);

    }
    public function getForm(Request $request)
    {
        $uuid = $request->user()->uuid;

        $employees = Employee::where('uuid', '=', $uuid)->first(); 

        $karyawan_pengganti = Employee::where('id_unit', '=', $employees->id_unit)
            ->where('uuid', '!=', $employees->uuid)
            ->get(); 

        $reference = DB::table('d_references')
            ->where('reference_id', 1)
            ->get();

        $employees = DB::table('employees as e')
            ->join('units as u', 'e.id_unit', '=', 'u.id')
            ->select('e.id AS employee_id', 'e.uuid', 'u.id AS unit_id', 'u.name AS unit_name', 'u.kepala_unit', 'u.id_head_unit')
            ->where('e.uuid', $uuid)
            ->first();
        $units =[];
        if ($employees) {
            $units = collect((new cutiController)->getunit($employees->unit_id))->where('id', '!=', 1);
            // dd($units);
        }
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data' => [
                'employees' => $karyawan_pengganti,
                'pics' => $units,
                'reference' => $reference
            ]
        ]);

    }
    public function createApi(Request $request){
            DB::beginTransaction(); // 🔥 mulai transaksi

            try {
                $request->validate([
                    "jenis_cuti" => "required",
                    "jumlah" => "required",
                    "keterangan" => "required",
                ]);

                $uuid = $request->user()->uuid;

                $employee = DB::table('employees')
                    ->where('uuid', $uuid)
                    ->first();

                if (!$employee) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data karyawan tidak ditemukan',
                    ], 404);
                }

                // default value
                $data = [
                    'uuid_karyawan' => $uuid,
                    'jenis_cuti' => $request->jenis_cuti,
                    'jumlah' => $request->jumlah,
                    'tanggal' => now()->format('Y-m-d'),
                    'karyawan_pengganti' => $request->karyawan_pengganti,
                    'keterangan' => $request->keterangan,
                    'approved_pengganti' => null,
                    'status' => 0,
                ];

                $cuti = Cuti::create($data);

                // 🔥 Approval
                if ($request->has('persetujuan')) {
                    foreach ($request->persetujuan as $approval) {
                        Approve::create([
                            'id_permohonan' => $cuti->id,
                            'jenis_permohonan' => 1,
                            'uuid_atasan' => $approval['kepala_unit'],
                        ]);
                    }
                }

                // 🔥 Detail tanggal cuti
                if ($request->has('tanggal_cuti')) {
                    foreach ($request->tanggal_cuti as $tgl) {
                        if ($tgl != null) {
                            d_cuti::create([
                                'id_cuti' => $cuti->id,
                                'tanggal_cuti' => $tgl,
                            ]);
                        }
                    }
                }

                DB::commit(); // ✅ sukses


                return response()->json([
                    'success' => true,
                    'message' => 'Cuti berhasil diajukan',
                    'data' => [
                        'id' => $cuti->id,
                        'uuid_karyawan' => $cuti->uuid_karyawan,
                        'jenis_cuti' => $cuti->jenis_cuti,
                        'jumlah' => $cuti->jumlah,
                        'status' => $cuti->status,
                    ]
                ], 201);

            } catch (\Illuminate\Validation\ValidationException $e) {
                DB::rollBack(); // gagal

                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $e->errors()
                ], 422);

            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan server',
                    'error' => $e->getMessage() // 🔥 bisa dihapus di production
                ], 500);
            }
        
    }

    public function updateApi(Request $request, $id)
    {
        // DB::beginTransaction(); // 🔥 mulai transaksi

        try {
            $request->validate([
                'jenis_cuti' => 'required',
                'keterangan' => 'required',
                'jumlah' => 'required|integer',
                'karyawan_pengganti' => 'nullable',
                'tanggal_cuti' => 'nullable|array',
                'tanggal_cuti.*' => 'nullable|date',
            ]);

            $cuti = Cuti::find($id);

            if (!$cuti) {
                DB::rollBack(); // 🔥 rollback kalau tidak ditemukan
                return response()->json([
                    'success' => false,
                    'message' => 'Data cuti tidak ditemukan'
                ], 404);
            }

            // 🔐 optional security
            if ($cuti->uuid_karyawan != $request->user()->uuid) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak punya akses'
                ], 403);
            }

            // 🔥 update utama
            $data = [
                    'jenis_cuti' => $request->jenis_cuti,
                    'jumlah' => $request->jumlah,
                    'karyawan_pengganti' => $request->karyawan_pengganti,
                    'keterangan' => $request->keterangan,
                ];
            $cuti->update($data);

            // 🔥 hapus detail lama
            d_cuti::where('id_cuti', $cuti->id)->delete();

            // 🔥 insert ulang
            if ($request->has('tanggal_cuti')) {
                foreach ($request->tanggal_cuti as $tgl) {
                    if ($tgl != null) {
                        d_cuti::create([
                            'id_cuti' => $cuti->id,
                            'tanggal_cuti' => $tgl,
                        ]);
                    }
                }
            }

            // DB::commit(); // ✅ sukses

            return response()->json([
                'success' => true,
                'message' => 'Data cuti berhasil diperbarui',
                'data' => [
                    'id' => $cuti->id,
                    'jenis_cuti' => $cuti->jenis_cuti,
                    'jumlah' => $cuti->jumlah,
                    'tanggal' => $cuti->tanggal,
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // DB::rollBack(); // 🔥 rollback validasi

            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack(); // 🔥 rollback error umum

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server',
                'error' => $e->getMessage() // hapus di production
            ], 500);
        }
    }
    public function deleteApi(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $cuti = Cuti::find($id);

            if (!$cuti) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Data cuti tidak ditemukan'
                ], 404);
            }

            if ($cuti->uuid_karyawan != $request->user()->uuid) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak punya akses'
                ], 403);
            }

            // 🔥 hapus child dulu
            Approve::where('id_permohonan', $cuti->id)->delete();
            DB::table('d_cuti')->where('id_cuti', $cuti->id)->delete();

            // 🔥 hapus parent
            $cuti->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan cuti berhasil dihapus'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data',
                'error' => $e->getMessage() // hapus di production
            ], 500);
        }
    }

        

}

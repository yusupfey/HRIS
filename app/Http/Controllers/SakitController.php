<?php

namespace App\Http\Controllers;

use App\Models\Approve;
use App\Models\Sakit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SakitController extends Controller
{
    public function index()
    {
        $user = Auth::user()->uuid;
    
        $sakit = DB::select("SELECT e1.name AS karyawan_name, units.name AS unit, sakit.* 
            FROM sakit
            LEFT JOIN employees AS e1 ON e1.uuid = sakit.uuid_karyawan
            LEFT JOIN units ON e1.id_unit = units.id
            WHERE sakit.uuid_karyawan = ?", [$user]);
            // dd($sakit);
    
        return view('sakit.index', compact('sakit', 'user'));
    }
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

    public function getsakit(){
        $uuid = Auth::user()->uuid;
        $sakit = Sakit::all();

        $karyawan = DB::table('employees as e')
        ->join('units as u', 'e.id_unit', '=', 'u.id')
        ->select('e.id AS employee_id', 'e.uuid', 'u.id AS unit_id', 'u.name AS unit_name', 'u.kepala_unit', 'u.id_head_unit')
        ->where('e.uuid', $uuid)
        ->first();
    // Ambil unit jika karyawan ditemukan
    if ($karyawan) {
        // $units_name = DB::table('units as u')
        // ->select( 'u.*')
        // ->where('u.id', '<', value: $karyawan->id_head_unit + 1)
        // ->where('u.id', '!=', 1)
        // ->get();
        // $units = DB::table('units as u')
        // ->join('d_units as du', 'du.id_unit', '=', 'u.id')
        // ->join('employees as e', 'e.uuid', '=', 'du.uuid_pj')
        // ->select('e.name as nama_karyawan', 'u.*', 'du.*')
        // ->where('u.id', '<=', value: 3)//id ini id unit manager keperawatan
        // ->where('u.id', '!=', 1)
        // ->get();
        $units = collect((new SakitController)->getunit($karyawan->unit_id));
        // $units = json_decode($units);
            // dd($units);
            // dd($units_name);
    }
        return view('sakit.ajukansakit',compact('uuid','karyawan','units'));
    }
    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'tanggal' => 'required|date',
            'path' => 'required|file',
            'keterangan' => 'required|string',
            'days' => 'required|integer',
            'status' => 'integer|between:0,4',
            'persetujuan' => 'required|array',
        ]);
    
        // Proses upload file
        if ($request->hasFile('path')) {
            $file = $request->file('path');
            $filePath = $file->store('uploads/sakit', 'public'); 
        }
    
        // Ambil UUID pengguna yang sedang login
        $uuid = Auth::user()->uuid;
    
        // Buat instance baru dari model Sakit
        $sakit = new Sakit();
        $sakit->uuid_karyawan = $uuid; // Tambahkan kuuid karyawan di sini
        $sakit->tanggal = $validatedData['tanggal'];
        $sakit->path = $filePath;
        $sakit->keterangan = $validatedData['keterangan'];
        $sakit->days = $validatedData['days'];
        $sakit->status = $validatedData['status'] ?? 0;

        $sakit->save();
    
        // Ambil data user yang sedang login
        $employee = DB::table('employees')->where('uuid', $uuid)->first();
    
        if ($employee) {
            // Simpan persetujuan
            foreach ($request->persetujuan as $persetujuan) {
                Approve::create([
                    'id_permohonan' => $sakit->id,
                    'jenis_permohonan' => 4,
                    'uuid_atasan' => $persetujuan,
                ]);
            }
            return redirect()->route('sakit.index')->with('success', 'Berhasil Ajukan Sakit');
        }
        
        return redirect()->back()->withErrors('Karyawan tidak ditemukan.');
    }
    

    public function edit($id){
        $sakit = Sakit::findOrFail($id);
        abort_unless($sakit->uuid_karyawan === auth()->user()->uuid, 403, 'Bukan pengajuan Anda.');
        // dd($sakit);
        $units = DB::table('units')->get();
        // dd($units);
        return view('sakit.updatesakit',compact('sakit','units'));
    }
    public function update(Request $request, $id){
            $validasidata = $request->validate([
                'tanggal'=>'Required',
                // 'path' => 'required|file',
                'keterangan' => 'required|string',
                'days' => 'required|integer',
            ]);
            $sakit = Sakit::findOrFail($id);
            abort_unless($sakit->uuid_karyawan === auth()->user()->uuid, 403, 'Bukan pengajuan Anda.');
    // dd($request->hasFile('path'));
            if ($request->hasFile('path')) {
                $file = $request->file('path');
                // if($sakit->path){
                    //     Storage::disk('public')->delete($sakit->path);
                    // }
                // $path = \Str::uuid(36).'.'.$file->getClientOriginalExtension();
                //     $file->move('storage/uploads/sakit',$path);
                    
                // $filePath = 'storage/uploads/sakit/'.$path;
                $filePath = $file->store('uploads/sakit', options: 'public'); 
                // dd());
            }else{
                // dd('tes');
                $filePath  = $request->path_upload;
            }
                $sakit = Sakit::find($id);
                $sakit->tanggal = $validasidata['tanggal'];
                $sakit->keterangan = $validasidata['keterangan'];
                $sakit->days = $validasidata['days'];
                $sakit->path = $filePath;
                // dd($sakit);
                $sakit->save();
            
            return redirect('/sakit')->with('success','Berhasil Update Data');

    }
    public function hapus($sakit){

        $sakit = sakit::findOrFail($sakit);
        abort_unless($sakit->uuid_karyawan === auth()->user()->uuid, 403, 'Bukan pengajuan Anda.');
        if($sakit){
            Approve::where('id_permohonan', $sakit->id)->delete();
            if ($sakit->path) {
                Storage::disk('public')->delete($sakit->path);
            }
            $sakit->delete();
            return redirect()->route('sakit.index')

            ->with('success','Pengajuan berhasil di Cancel');
        }
    }

    public function getSakitApi(Request $request){
        $uuid = $request->user()->uuid;
        $sakit = DB::select("SELECT e1.name AS karyawan_name, units.name AS unit, sakit.* 
            FROM sakit
            LEFT JOIN employees AS e1 ON e1.uuid = sakit.uuid_karyawan
            LEFT JOIN units ON e1.id_unit = units.id
            WHERE sakit.uuid_karyawan = ? ORDER BY sakit.id desc", [$uuid]);
            return response()->json([
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data' => $sakit,
        ]);

    }

    public function createApi(Request $request)
    {
        // Validasi input - gunakan validator langsung agar bisa return JSON error
        $validator = Validator::make($request->all(), [
            'tanggal'     => 'required|date',
            'path'        => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048', // Tambahkan mimes & max size untuk keamanan
            'keterangan'  => 'required|string',
            'days'        => 'required|integer',
            'status'      => 'integer|between:0,4', // 0=pending, 1=approved, etc.
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code'    => 422,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $filePath = null;
            if ($request->hasFile('path')) {
                $file = $request->file('path');
                $filePath = $file->store('uploads/sakit', 'public'); 
            }

            $uuid = $request->user()->uuid;

            // Cek Karyawan
            $employee = DB::table('employees')->where('uuid', $uuid)->first();
            if (!$employee) {
                return response()->json([
                    'code'    => 404,
                    'message' => 'Data karyawan tidak ditemukan.'
                ], 404);
            }

            // Insert Sakit
            $sakit = new Sakit();
            $sakit->uuid_karyawan = $uuid;
            $sakit->tanggal       = $request->tanggal;
            $sakit->path          = $filePath;
            $sakit->keterangan    = $request->keterangan;
            $sakit->days          = $request->days;
            $sakit->status        = $request->status;
            $sakit->save();

            // Insert Approval - based on requester role
            $requester = Auth::user();
            $isKepalaUnit = strtolower(trim((string) $requester->role)) === 'kepala_unit';

            if ($isKepalaUnit) {
                // kepala unit -> langsung SDM (step 2)
                Approve::create([
                    'id_permohonan'    => $sakit->id,
                    'jenis_permohonan' => 4, // 4 = Kode untuk Sakit
                    'uuid_atasan'      => null,
                    'approval_step'    => 2,
                ]);
            } else {
                // karyawan -> kepala unit (step 1) lalu SDM (step 2), tanpa mengunci urutan
                $approval = json_decode($request->persetujuan);
                for ($i=0; $i < count($approval); $i++) {
                    Approve::create([
                        'id_permohonan'    => $sakit->id,
                        'jenis_permohonan' => 4, // 4 = Kode untuk Sakit
                        'uuid_atasan'      => $approval[$i]->kepala_unit,
                        'approval_step'    => 1,
                    ]);
                }
                Approve::create([
                    'id_permohonan'    => $sakit->id,
                    'jenis_permohonan' => 4, // 4 = Kode untuk Sakit
                    'uuid_atasan'      => null,
                    'approval_step'    => 2,
                ]);
            }

            DB::commit();

            return response()->json([
                'code'    => 200,
                'message' => 'Berhasil mengajukan sakit',
                'data'    => $sakit
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'code'    => 500,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }
    public function updateApi(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'tanggal'    => 'required|date',
            'keterangan' => 'required|string',
            'days'       => 'required|integer',
            'path'       => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048', // nullable karena user mungkin tidak ganti foto
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code'    => 422,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        try {
            $sakit = Sakit::find($id);

            if (!$sakit) {
                return response()->json([
                    'code'    => 404,
                    'message' => 'Data pengajuan sakit tidak ditemukan'
                ], 404);
            }

            if ($sakit->uuid_karyawan !== $request->user()->uuid) {
                return response()->json([
                    'code'    => 403,
                    'message' => 'Tidak punya akses'
                ], 403);
            }

            // Handle File Update
            if ($request->hasFile('path')) {
                // Hapus file lama jika ada
                if ($sakit->path && Storage::disk('public')->exists($sakit->path)) {
                    Storage::disk('public')->delete($sakit->path);
                }
                
                // Simpan file baru
                $file = $request->file('path');
                $filePath = $file->store('uploads/sakit', 'public');
                $sakit->path = $filePath; 
            } 
            // Jika tidak ada file baru, path lama tetap dipertahankan

            $sakit->tanggal    = $request->tanggal;
            $sakit->keterangan = $request->keterangan;
            $sakit->days       = $request->days;
            $sakit->save();

            return response()->json([
                'code'    => 200,
                'message' => 'Berhasil update data pengajuan',
                'data'    => $sakit
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'code'    => 500,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }
    public function hapusApi(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $sakit = Sakit::find($id);

            if (!$sakit) {
                return response()->json([
                    'code'    => 404,
                    'message' => 'Data pengajuan sakit tidak ditemukan'
                ], 404);
            }

            if ($sakit->uuid_karyawan !== $request->user()->uuid) {
                return response()->json([
                    'code'    => 403,
                    'message' => 'Tidak punya akses'
                ], 403);
            }

            // Hapus relasi approval terlebih dahulu
            Approve::where('id_permohonan', $sakit->id)
                ->where('jenis_permohonan', 4) // Pastikan hanya menghapus approval milik sakit
                ->delete();

            // Hapus file fisik jika ada
            if ($sakit->path && Storage::disk('public')->exists($sakit->path)) {
                Storage::disk('public')->delete($sakit->path);
            }

            // Hapus record utama
            $sakit->delete();

            DB::commit();

            return response()->json([
                'code'    => 200,
                'message' => 'Pengajuan berhasil dibatalkan/dihapus'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'code'    => 500,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

}

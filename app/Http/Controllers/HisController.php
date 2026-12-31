<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\User;
use App\Models\Unit;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class HisController extends Controller
{
    public function index(){
        $employees = User::all();
        $Unit = Unit::all();
        // dd($employees);
        $url = 'http://196.169.66.35/api/data/karyawan';
        $ch = curl_init($url);
    
        
        //set the content type to application/json
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
        
        //return response instead of outputting
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        //execute the POST request
        $result = curl_exec($ch);
        
        //close cURL resource
        curl_close($ch);
        $resp = [
            "metadata"=>[
                "code"=>200,
                "message"=>"Berhasil"
            ],
            "data"=>json_decode($result)
        ];
        $HISKaryawan = json_decode($result)->data;
        // dd($HISKaryawan);
        return view('users.index', compact('employees','HISKaryawan', 'Unit'));
    }
   public function get_patient(Request $request, $flag){
    $url = 'http://196.169.66.35/api/data/dokter/pasient/'.$flag;
    $ch = curl_init($url);

    //setup request to send json via POST
    $data = array(
        'username' => $request->username,
        'emp_gid' => $request->emp_gid
    );
    $payload = json_encode($data);
    
    //attach encoded JSON string to the POST fields
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    
    //set the content type to application/json
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
    
    //return response instead of outputting
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    //execute the POST request
    $result = curl_exec($ch);
    
    //close cURL resource
    curl_close($ch);
    $resp = [
        "metadata"=>[
            "code"=>200,
            "message"=>"Berhasil"
        ],
        "data"=>json_decode($result)
    ];
    return response()->json($resp,200);
    
   }
   public function get_counter(Request $request){
    $url = 'http://196.169.66.35/api/data/dokter/get_counter';
    $ch = curl_init($url);

    //setup request to send json via POST
    $data = array(
        'username' => $request->username,
        'emp_gid' => $request->emp_gid
    );
    $payload = json_encode($data);
    
    //attach encoded JSON string to the POST fields
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    
    //set the content type to application/json
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
    
    //return response instead of outputting
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    //execute the POST request
    $result = curl_exec($ch);
    
    //close cURL resource
    curl_close($ch);
    $resp = [
        "metadata"=>[
            "code"=>200,
            "message"=>"Berhasil"
        ],
        "data"=>json_decode($result)
    ];
    return response()->json($resp,200);
    
   }
   public function profile(Request $request){
    $url = 'http://196.169.66.35/api/data/dashboard/profile';
    $ch = curl_init($url);

    //setup request to send json via POST
    $data = array(
        'Encounter_ID' => $request->Encounter_ID,
        'MRN' => $request->MRN
    );
    $payload = json_encode($data);
    
    //attach encoded JSON string to the POST fields
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    
    //set the content type to application/json
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
    
    //return response instead of outputting
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    //execute the POST request
    $result = curl_exec($ch);
    
    //close cURL resource
    curl_close($ch);
    $resp = [
        "metadata"=>[
            "code"=>200,
            "message"=>"Berhasil"
        ],
        "data"=>json_decode($result)
    ];
    return response()->json($resp,200);
    
   }
   public function get_data_patient(Request $request, $section, $nameid){
    $url = 'http://196.169.66.35/api/data/dashboard_patient/tab/'.$section.'/'.$nameid.'';
    $ch = curl_init($url);

    //setup request to send json via POST
    $data = array(
        'Encounter_ID' => $request->Encounter_ID,
        'MRN' => $request->MRN,
        'No_Tiket' => $request->No_Tiket
    );
    $payload = json_encode($data);
    
    //attach encoded JSON string to the POST fields
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    
    //set the content type to application/json
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
    
    //return response instead of outputting
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    //execute the POST request
    $result = curl_exec($ch);
    
    //close cURL resource
    curl_close($ch);
    $resp = [
        "metadata"=>[
            "code"=>200,
            "message"=>"Berhasil"
        ],
        "data"=>json_decode($result)
    ];
    return response()->json($resp,200);
    
   }


    public function storeUser(Request $request)
    {
        DB::beginTransaction();

        try {
            // Mengurai JSON dari select2
            $karyawan = json_decode($request->karyawan);
            $unit = $request->unit;
            $uuid = Str::uuid()->toString();

            $newPhotoPath = null;

            // ==========================================================
            // 1. PROSES DOWNLOAD & SIMPAN FOTO
            // ==========================================================
            if (!empty($karyawan->Foto)) {
                try {
                    $baseUrl = 'http://196.169.66.35/';
                    $imageUrl = $baseUrl . $karyawan->Foto;

                    $response = Http::get($imageUrl);

                    if ($response->successful()) {
                        $extension = pathinfo(parse_url($imageUrl, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
                        $fileName = 'foto_profil_' . $uuid . '.' . $extension;
                        $savePath = 'employees/photos/' . $fileName;

                        Storage::disk('public')->put($savePath, $response->body());
                        $newPhotoPath = $savePath;
                    }
                } catch (\Exception $e) {
                    Log::error('Gagal download foto: ' . $e->getMessage());
                }
            }

            // ==========================================================
            // 2. SIMPAN EMPLOYEE
            // ==========================================================
            Employee::create([
                'uuid'          => $uuid,
                'name'          => $karyawan->name,
                'DOB'           => $karyawan->DOB,
                'tempat_lahir'  => $karyawan->tempat_lahir,
                'jenis_kelamin' => strtolower($karyawan->Kelamin) == 'laki-laki' ? 1 : 0,
                'alamat'        => $karyawan->Alamat_1,
                'no_telp'       => $karyawan->no_hp,
                'id_unit'       => $unit,
                'photo'         => $newPhotoPath,
                'is_wfa'        => 0,
                'emp_id'        => isset($karyawan->Emp_GID) ? trim($karyawan->Emp_GID) : $karyawan->code,
                'jatah_cuti'    => isset($karyawan->jatah_cuti) ? (int) $karyawan->jatah_cuti : 0,
                'inactive_date' => null,
            ]);

            $existingUser = User::where('username', $request->username)->first();

            if ($existingUser) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Username sudah digunakan, silakan pilih username lain'
                ], 422);
            }
            // ==========================================================
            // 4. SIMPAN USER
            // ==========================================================
            User::create([
                'uuid'     => $uuid,
                'Emp_GID'  => isset($karyawan->Emp_GID) ? trim($karyawan->Emp_GID) : $karyawan->code,
                'name'     => $karyawan->name,
                'username' => $request->username,
                'role'     => 'karyawan',
                'email'    => "$uuid@gmail.com",
                'password' => Hash::make('123456'),
                'inactive_date' => null,
            ]);

            DB::commit();

            return response()->json([
                'status'   => 'success',
                'message'  => 'User berhasil dibuat',
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

   
    public function user(Request $request){
        $data = User::where('uuid', $request->user()->uuid)->first();
        if (!$data) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }
        // $data = User::where('username', $request->username)->first();
            // $request->session()->put('uuid', $data->uuid);
        $result = [
            'login_id' => $data->uuid,
            'user_code' => $data->username,
            'user_name' => $data->name,
            'emp_gid' => $data->Emp_GID,
            'avatar' => 'Avatar.png'//isset($avatar[0]->Foto) ? $avatar[0]->Foto : 'Avatar.png',
        
        ];
        $resp = [
                "metadata"=>[
                    "code"=>200,
                    "message"=>"Berhasil"
                ],
                "data"=> $result
            ];
            return response()->json($resp,200);
    }
    public function myJadwal(Request $request){
        $uuid = $request->user()->uuid;
        // Ambil data employee berdasarkan uuid
        $employee = Employee::with('unit')->where('uuid', $uuid)->first();

        // Dapatkan tanggal hari ini
        $today = \Carbon\Carbon::today()->format('Y-m-d');
        // Dapatkan tanggal akhir data yang tersedia
        $endDate = DB::table('worksheadules')  
            ->where('uuid_employees', $uuid)
            ->max('tanggal');

        // Jika tidak ada data tanggal terakhir, set endDate sebagai hari ini
        $endDate = $endDate ?: $today;

        // Ambil data worksheadules berdasarkan uuid employee dan jarak tanggal dengan page
        $worksheadulesQuery = DB::table('worksheadules as w')
            ->select('w.*', 'e.id_unit', 's.checkout_time', 's.checkin_time', 's.name as shift_name') // Ambil nama shift
            ->join('employees as e', 'w.uuid_employees', '=', 'e.uuid')
            ->join('shifts as s', 'w.shift_id', '=', 's.id')
            ->where('w.uuid_employees', $uuid)
            ->whereBetween('w.tanggal', [$today, $endDate])
            ->orderBy('w.tanggal', 'asc')->get();
            $resp = [
                "metadata"=>[
                    "code"=>200,
                    "message"=>"Berhasil"
                ],
                "data"=> $worksheadulesQuery
            ];
            return response()->json($resp,200);
    }

    public function get_patient_list($flag, Request $request){
    $url = 'http://196.169.66.35/api/data/nurse/patient/'.$flag;
    $ch = curl_init($url);
    $uuid = $request->user()->uuid;
    $unit = Employee::with(['unit'])->where('uuid', $uuid)->first();
    //setup request to send json via POST
    // $station = 142;
    switch ($unit->unit->name) {
        case 'IT':
        case 'Rawat Inap 3':
           $station =142;
            break;
        case 'Rawat Inap Lt.2':
           $station =138;
            break;
        case 'Rawat Inap Lt.4':
           $station =159;
        case 'Perawatan Intensif':
           $station =143;
            break;
        
        default:
            $resp = [
                "metadata"=>[
                    "code"=>200,
                    "message"=>"Anda bukan unit ranap"
                ],
                "data"=>[]
            ];
            return response()->json($resp,200);
            break;
    }
    $data = array(
        'station_id' => 142
    );
    $payload = json_encode($data);
    // return $payload;
    //attach encoded JSON string to the POST fields
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    
    //set the content type to application/json
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
    
    //return response instead of outputting
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    //execute the POST request
    $result = curl_exec($ch);
    
    //close cURL resource
    curl_close($ch);
    $resp = [
        "metadata"=>[
            "code"=>200,
            "message"=>"Berhasil"
        ],
        "data"=>json_decode($result)
    ];
    return response()->json($resp,200);
    
   }
    public function deliver_confirm(Request $request)
    {
        $url = "http://196.169.66.35/api/farmasi/udd/deliver_confirm";

        $res = $this->curlPost($url, $request->all());
        // return response()->json([$url,$request->all()]);
        return response()->json([
            "metadata" => [
                "code" => $res['status'] ? 200 : 500,
                "message" => $res['status'] ? "Berhasil simpan" : $res['message']
            ],
            "response" => [
                "data" => $res ?? null,
                "func" => 'deliver_confirm',
                "req" =>  $request->all()
            ]
        ]);
    }

    private function curlPost($url, $data = [])
    {
        $ch = curl_init($url);

        $payload = json_encode($data);

        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type:application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);

            return [
                'status' => false,
                'message' => $error
            ];
        }

        curl_close($ch);

        return [
            'status' => true,
            'data' => json_decode($result, true),
            'res'=>$result
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PayrollController extends Controller
{
    public function index(){
        $units = Unit::get();
        return view('payroll.index', compact('units'));
    }

    public function data($id, $unit_id=null){
        if($unit_id){

            $payroll = Payroll::with(['unit', 'employee','period'])
            ->where('period_id', $id)
            ->where('unit_id', $unit_id)
            ->get();
        }else{

            $payroll = Payroll::with(['unit', 'employee','period'])->where('period_id', $id)->get();
        }
        return response()->json([
            'code' => 200,
            'data' =>$payroll
        ]);
    }
    public function PayrollByUser()
    {   
        $user= Auth::user();
        // return $user;
        $payroll = Payroll::with(['unit', 'employee', 'period'])->where('employee_id',$user->uuid)
        ->orderBy('id','desc')
        ->get();

        return response()->json([
            'code' => 200,
            'data' => $payroll
        ]);
    }

    public function verify_password(Request $request){
        // Cek kecocokan password dengan Hash
        if (Hash::check($request->password, Auth::user()->password)) {
            return response()->json(['code' => 200, 'status' => 'success']);
        }

        // Jika salah, kembalikan error 401
        return response()->json(['code' => 401, 'message' => 'Password salah!'], 401);
    }

    public function generate(Request $request, $period_id)
    {
        $user = $request->user();

        // Hanya SDM/Direktur yang boleh generate payroll semua
        // Jika karyawan, hanya generate payroll itself
        $query = Employee::query();

        if (!in_array($user->role, ['direktur', 'admin'])) {
            $query->where('uuid', $user->uuid);
        }

        $employees = $query->get();
        $count = 0;

        foreach ($employees as $emp) {
            // Lewati karyawan yang sudah tidak aktif
            if (!is_null($emp->inactive_date)) {
                continue;
            }

            $payroll = Payroll::firstOrCreate(
                [
                    'period_id' => $period_id,
                    'employee_id' => $emp->uuid,
                ],
                [
                    'uuid' => Str::uuid(),
                    'unit_id' => $emp->id_unit,
                    'status' => 'draft'
                ]
            );

            // cek apakah baru dibuat
            if ($payroll->wasRecentlyCreated) {
                $count++;
            }
        }

        return response()->json([
            'code' => 200,
            'message' => $count . ' Payroll berhasil digenerate'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'period_id' => 'required|exists:m_periods,id',
            'employee_id' => 'required',
            'file' => 'required|file|mimes:pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 400,
                'message' => $validator->errors()->first(),
            ], 400);
        }

        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'code' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        // 🔥 cek duplicate payroll
        $exists = Payroll::where('period_id', $request->period_id)
            ->where('employee_id', $request->employee_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'code' => 400,
                'message' => 'Slip sudah ada untuk periode ini',
            ], 400);
        }

        // upload file
        $file = $request->file('file');
        $filename = Str::uuid() . '.pdf';
        $path = $file->storeAs('private/payroll', $filename);

        $payroll = Payroll::create([
            'uuid' => Str::uuid(),
            'period_id' => $request->period_id,
            'unit_id' => $request->unit_id,
            'employee_id' => $request->employee_id,
            'file_path' => $path,
        ]);

        return response()->json([
            'code' => 200,
            'message' => 'Slip berhasil diupload',
            'data' => $payroll
        ], 200);
    }

    public function update(Request $request, $uuid)
    {
        $payroll = Payroll::where('uuid', $uuid)->first();

        if (!$payroll) {
            return response()->json([
                'code' => 404,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 400,
                'message' => $validator->errors()->first(),
            ], 400);
        }

        // hapus file lama
        if (Storage::exists($payroll->file_path)) {
            Storage::delete($payroll->file_path);
        }

        // upload baru
        $file = $request->file('file');
        $filename = Str::uuid() . '.pdf';
        $path = $file->storeAs('private/payroll', $filename);

        $payroll->update([
            'file_path' => $path
        ]);

        return response()->json([
            'code' => 200,
            'message' => 'Slip berhasil diupdate',
        ], 200);
    }
    public function uploadSlip(Request $request, $uuid)
    {
        $payroll = Payroll::where('uuid', $uuid)->first();

        if (!$payroll) {
            return response()->json([
                'code' => 404,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 400,
                'message' => $validator->errors()->first(),
            ], 400);
        }

        // hapus file lama
        if ($payroll->file_path && Storage::exists($payroll->file_path)) {
            Storage::delete($payroll->file_path);
        }
        // upload baru
        $file = $request->file('file');
        $filename = Str::uuid() . '.pdf';
        $path = $file->storeAs('private/payroll', $filename);

        $payroll->update([
            'path_slip' => $path,
            'status' => 'uploaded'
        ]);

        return response()->json([
            'code' => 200,
            'message' => 'Slip berhasil diupdate',
        ], 200);
    }
    public function destroy($uuid)
    {
        $payroll = Payroll::where('uuid', $uuid)->first();

        if (!$payroll) {
            return response()->json([
                'code' => 404,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        // hapus file
        if (Storage::exists($payroll->file_path)) {
            Storage::delete($payroll->file_path);
        }

        $payroll->delete();

        return response()->json([
            'code' => 200,
            'message' => 'Data berhasil dihapus',
        ], 200);
    }

    public function download($uuid)
    {
        $payroll = Payroll::with(['employee'])->where('uuid', $uuid)->first();

        if (!$payroll) {
            return response()->json([
                'code' => 404,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        // 🔥 validasi akses: hanya pemilik slip atau role admin/sdm/direktur
        $authUser = Auth::user();
        $allowedRole = in_array(strtolower(trim((string) $authUser->role)), ['admin', 'sdm', 'direktur'], true);
        if (!$allowedRole && $payroll->employee_id !== $authUser->uuid) {
            return response()->json([
                'code' => 403,
                'message' => 'Tidak punya akses untuk slip ini',
            ], 403);
        }

        // 🔥 validasi file_path
        if (!$payroll->path_slip) {
            return response()->json([
                'code' => 404,
                'message' => 'File belum diupload',
            ], 404);
        }

        if (!Storage::exists($payroll->path_slip)) {
            return response()->json([
                'code' => 404,
                'message' => 'File tidak ditemukan di storage',
            ], 404);
        }

        // 🔥 optional: rename file saat download
        $name = $payroll->employee->name;
        $name = str_replace(' ','_',$name);
        $name = str_replace('.','_',$name);
        $filename = 'Slip-' . $name. '.pdf';
        return Storage::download($payroll->path_slip, $filename);
    }
    public function downloadApi(Request $request)
    {
        // id slip bisa dikirim di alamat (/download/{id}) atau sebagai ?id=
        $uuid = $request->route('id') ?? $request->query('id') ?? $request->query('uuid');
        $user = $request->user()->uuid;
        $payroll = Payroll::with(['employee'])
            ->where('uuid', $uuid)
            ->where('employee_id', $user)
            ->first();

        if (!$payroll) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        if (!$payroll->path_slip) {
            return response()->json([
                'success' => false,
                'message' => 'File belum diupload',
            ], 404);
        }

        // 🔥 PATH ASLI FILE (INI YANG BENAR)
        $path = storage_path('app/' . $payroll->path_slip);

        if (!file_exists($path)) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak ditemukan di storage',
            ], 404);
        }

        $name = str_replace([' ', '.'], '_', $payroll->employee->name);
        $filename = 'Slip-' . $name . '.pdf';

        return response()->download($path, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }
    public function PayrollByUserApi(Request $request)
    {   
        $payroll = Payroll::with(['unit', 'employee', 'period'])->where('employee_id',$request->user()->uuid)
        ->orderBy('id','desc')
        ->get();

        return response()->json([
            'code' => 200,
            'data' => $payroll
        ]);
    }
    public function verify_passwordApi($uuid, Request $request){
        $payroll = Payroll::with(['unit', 'employee', 'period'])->where('uuid',$uuid)->first();

        if (!$payroll) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        if ($payroll->employee_id !== $request->user()->uuid) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak punya akses'
            ], 403);
        }

        $user = User::where('uuid', $payroll->employee_id)->first();
        
        // 🔒 Cek user dulu
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        // 🔒 Cek password
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password salah'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Verifikasi berhasil'
        ], 200);
    }
}

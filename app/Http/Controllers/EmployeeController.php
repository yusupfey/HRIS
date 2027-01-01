<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        // dd($employees);
        return view('employees.index', compact('employees'));
    }

    public function enrollFace(Request $request) {

        $uuid = Session::get('uuid');

        // Validasi input - gambar harus base64 dan boleh diparse
        if (!$request->has('image')) {
            return response()->json(['status' => 'error', 'message' => 'Image is required'], 422);
        }
        if (!preg_match('/^data:image\/(jpeg|png|jpg);base64,/', $request->image) || strpos($request->image, 'base64,') === false) {
            return response()->json(['status' => 'error', 'message' => 'Format gambar harus base64 (jpeg/png/jpg)'], 422);
        }

        // Decode Base64
        $image_parts = explode(";base64,", $request->image);
        $image_base64 = base64_decode($image_parts[1]);

        // Cek hasil decode tidak kosong
        if (empty($image_base64)) {
            return response()->json(['status' => 'error', 'message' => 'Gabungan base64 tidak valid'], 422);
        }

        // Generate nama file (contoh: face_andi_12345.jpg)
        $fileName = 'face_' . $uuid .'.jpg';
        
        // Simpan ke storage (storage/app/public/faces/)
        Storage::disk('public')->put('faces/' . $fileName, $image_base64);

        // Update database user
        Employee::where('uuid', $uuid)->update([
            'face_reference_pic' => 'faces/' . $fileName
        ]);

        return response()->json(['status' => 'success']);
    }

    public function create($uuid)
    {
        // Ambil data user berdasarkan uuid jika diperlukan
        $user = User::where('uuid', $uuid)->firstOrFail();
        $employees = Employee::all();


        // Lanjutkan dengan logika pembuatan karyawan
        return view('/employees/create', compact('user','employees'));
    }


    public function store(Request $request)
{
    
    $request->validate([
        'name' => 'required|string|max:255',
        'DOB' => 'required|date',
        'tempat_lahir' => 'required|string|max:100',
        'no_telp' => 'required',
        'alamat' => 'required|string',
        'jenis_kelamin' => 'required|integer',
        'photo' => 'nullable|image' 
    ]);

   
    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('uploads/photos', $filename, 'public');
    } else {
        $filePath = null;
    }

    // Simpan data ke database, termasuk path foto
    Employee::create([
        'uuid' => Str::uuid(),
        'name' => $request->name,
        'DOB' => $request->DOB,
        'no_telp' => $request->no_telp,

        'tempat_lahir' => $request->tempat_lahir,
        'alamat' => $request->alamat,
        'jenis_kelamin' => $request->jenis_kelamin,
        'photo' => $filePath 
    ]);

    // Redirect ke halaman dashboard atau halaman lainnya
    return view('dashboard2');
}


    public function edit($uuid)
    {

        $employee = Employee::where('uuid', $uuid)->firstOrFail();
        $this->pastikanBolehUbah($employee);
        $unit = Unit::get();
        return view('employees.edit', [
            'employee' => $employee,
            'units' => $unit,
            'bolehKelola' => $this->bolehKelola(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'DOB' => 'required|date',
            'tempat_lahir' => 'required|string|max:100',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|integer',
            'photo' => 'nullable|image|max:2048'
        ]);

        // Cek hak akses di luar try supaya 403 tidak berubah jadi pesan gagal biasa
        $this->pastikanBolehUbah(Employee::findOrFail($id));

        DB::beginTransaction();
        try {
            $employee = Employee::findOrFail($id);

            // 🔥 Update field employee secara eksplisit (AMAN)
            $employee->name = $request->name;
            $employee->DOB = $request->DOB;
            $employee->tempat_lahir = $request->tempat_lahir;
            $employee->alamat = $request->alamat;
            $employee->jenis_kelamin = $request->jenis_kelamin;
            $employee->no_telp = $request->no_telp;
            // Data kepegawaian hanya boleh diubah admin/direktur/SDM
            if ($this->bolehKelola()) {
                $employee->jatah_cuti = $request->jatah_cuti;
                $employee->is_wfa = $request->is_wfa;
                $employee->id_unit = $request->id_unit;
            }

            // 🔥 Handle upload photo
            if ($request->hasFile('photo')) {
                // 🔥 hapus foto lama kalau ada
                    if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
                        Storage::disk('public')->delete($employee->photo);
                    }

                    $file = $request->file('photo');

                    // ambil extension
                    $extension = $file->getClientOriginalExtension();

                    // gunakan UUID biar konsisten
                    $uuid = $employee->uuid;

                    // 🔥 samakan format nama file
                    $fileName = 'foto_profil_' . $uuid . '.' . $extension;
                    $savePath = 'employees/photos/' . $fileName;

                    // 🔥 simpan manual (bukan store())
                    Storage::disk('public')->put($savePath, file_get_contents($file));

                    // simpan ke database
                    $employee->photo = $savePath;
            }

            $employee->save();

            // 🔥 Update user (kalau ada relasi uuid)
            $user = User::where('uuid', $employee->uuid)->first();
            if ($user) {
                $user->name = $request->name;
                $user->save();
            }

            DB::commit();

            return redirect()->back()
                ->with('success', 'Employee berhasil diupdate');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Gagal update data');
        }
    }
    
    private function bolehKelola(): bool
    {
        $role = strtolower(trim((string) auth()->user()->role));

        return in_array($role, ['admin', 'direktur', 'sdm'], true);
    }

    private function pastikanBolehUbah(Employee $employee): void
    {
        abort_unless(
            $this->bolehKelola() || $employee->uuid === auth()->user()->uuid,
            403,
            'Anda hanya boleh mengubah data sendiri.'
        );
    }

    public function destroy($id)
    {
            try {
            // 1. Cari data Employee berdasarkan ID
            $employee = Employee::findOrFail($id);

            // 2. Isi inactive_date pada tabel employees
            $employee->update([
                'inactive_date' => Carbon::now()
            ]);

            // 3. Cari data User yang berelasi (menggunakan UUID yang sama)
            $user = User::where('uuid', $employee->uuid)->first();

            // 4. Jika User ditemukan, isi juga inactive_date-nya
            if ($user) {
                $user->update([
                    'inactive_date' => Carbon::now(),
                    'password'=> Hash::make('UserDie')
                ]);
                
                // Opsional: Jika Anda ingin user tersebut otomatis tidak bisa login,
                // Anda bisa mengganti passwordnya menjadi acak atau menambahkan logic blokir login.
            }
            // dd($user);

            // Kembali ke halaman sebelumnya dengan pesan sukses (Ditangkap oleh SweetAlert di Blade)
            return redirect()->back()->with('success', 'Data karyawan berhasil dinonaktifkan.');

        } catch (\Exception $e) {
            // Tangkap error jika terjadi kegagalan sistem
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menonaktifkan data.');
        }
    }
}

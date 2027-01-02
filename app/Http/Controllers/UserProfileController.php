<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


// use intervention\image\ImageManager;
// use Intervention\Image\ImageManager;

class UserProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // akun tanpa data karyawan tetap bisa membuka profil (data tidak disimpan)
        $employee = Employee::with('UserUnit')->where('uuid', $user->uuid)->first()
            ?? (new Employee())->forceFill(['uuid' => $user->uuid, 'name' => $user->name]);
        // dd($user);
        return view('profile', compact('user', 'employee'));
    }
    function barcode(){
        $user = Auth::user();
        $employee = Employee::with('UserUnit')->where('uuid', $user->uuid)->first();
        
        require_once base_path('vendor/phpqrcode/qrlib.php');

        $data = $user->Emp_GID;
        // QR langsung di-output ke browser tanpa menyimpan ke file
        header('Content-Type: image/png');
        \QRcode::png($data, null, QR_ECLEVEL_L, 6, 2);
        exit;

        // Buat canvas ID Card (Portrait: 320 x 420)
        $canvasWidth = 320;
        $canvasHeight = 420;
        $canvas = imagecreatetruecolor($canvasWidth, $canvasHeight);

        // --- DEKLARASI WARNA (Ala SaaS Modern) ---
        $colorWhite     = imagecolorallocate($canvas, 255, 255, 255);
        $colorHeaderBg  = imagecolorallocate($canvas, 37, 99, 235);   // Biru Modern (#2563eb)
        $colorBorder    = imagecolorallocate($canvas, 226, 232, 240); // Abu-abu terang
        $colorTextDark  = imagecolorallocate($canvas, 30, 41, 59);    // Slate 800 (Nama)
        $colorTextMuted = imagecolorallocate($canvas, 100, 116, 139); // Slate 500 (Unit & ID)

        // 1. Fill Background Putih
        imagefill($canvas, 0, 0, $colorWhite);

        // 2. Buat Garis Tepi (Border) luar ID Card
        imagerectangle($canvas, 0, 0, $canvasWidth - 1, $canvasHeight - 1, $colorBorder);

        // 3. Buat Kotak Header Biru di Atas
        imagefilledrectangle($canvas, 0, 0, $canvasWidth, 50, $colorHeaderBg);

        // 4. Tambahkan Teks Header (RS KENARI) di dalam kotak biru
        $headerText = "RS KENARI GRAHA MEDIKA";
        $headerFont = 4; // Ukuran font built-in (1-5)
        $headerX = ($canvasWidth - (imagefontwidth($headerFont) * strlen($headerText))) / 2;
        imagestring($canvas, $headerFont, $headerX, 18, $headerText, $colorWhite);

        // 5. Tempelkan QR Code di Tengah
        $qrX = ($canvasWidth - $qrSize) / 2;
        $qrY = 80; // Jarak dari atas
        imagecopy($canvas, $qrImg, $qrX, $qrY, 0, 0, $qrSize, $qrSize);

        // 6. Tulis Nama Karyawan (Font besar, Bold hitam)
        $nameText = strtoupper($employee->name);
        $nameFont = 5;
        $nameX = ($canvasWidth - (imagefontwidth($nameFont) * strlen($nameText))) / 2;
        $nameY = $qrY + $qrSize + 30; // Jarak setelah QR
        imagestring($canvas, $nameFont, $nameX, $nameY, $nameText, $colorTextDark);

        // 7. Tulis Unit Karyawan (Font sedang, Abu-abu)
        $unitText = $employee->UserUnit->name ?? 'Staff';
        $unitFont = 4;
        $unitX = ($canvasWidth - (imagefontwidth($unitFont) * strlen($unitText))) / 2;
        $unitY = $nameY + 25;
        imagestring($canvas, $unitFont, $unitX, $unitY, $unitText, $colorTextMuted);

        // 8. Tulis ID Karyawan (Font kecil, Abu-abu)
        $idText = "ID: " . $user->Emp_GID;
        $idFont = 3;
        $idX = ($canvasWidth - (imagefontwidth($idFont) * strlen($idText))) / 2;
        $idY = $unitY + 20;
        imagestring($canvas, $idFont, $idX, $idY, $idText, $colorTextMuted);

        // Simpan output gambar
        $fileName = str_replace(' ', '_', $employee->name) . '_QRCode.png'; // Hilangkan spasi di nama file
        $outputPath = public_path($fileName);
        imagepng($canvas, $outputPath);

        // Cleanup memory
        imagedestroy($canvas);
        imagedestroy($qrImg);
        unlink($tempQrPath);

        return response()->download($outputPath)->deleteFileAfterSend();

    }
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'DOB' => 'required|date',
            'tempat_lahir' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'jenis_kelamin' => 'required|integer|in:0,1',
        ]);

        $data = $request->only('name', 'DOB', 'tempat_lahir', 'alamat', 'jenis_kelamin');

        Employee::updateOrCreate(['uuid' => $user->uuid], $data);

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }

    public function UbahPassword(Request $request){
            // 1. Validasi input
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'new_password' => 'required|min:8|confirmed', // otomatis cek new_password_confirmation
        ], [
            'new_password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 400,
                'message' => $validator->errors()->first(),
            ], 400);
        }

        // 2. Ambil user dari auth (LEBIH AMAN)
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'code' => 401,
                'message' => 'User tidak ditemukan / belum login',
            ], 401);
        }

        // 3. Cek password lama
        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'code' => 400,
                'message' => 'Password lama tidak cocok',
            ], 400);
        }

        // 4. Update password
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response()->json([
            'code' => 200,
            'message' => 'Password berhasil diubah',
        ], 200);
    }
    public function updateRoles(Request $request)
    {
        $actor = $request->user();
        if (!$actor || !in_array($actor->role, ['direktur', 'admin'])) {
            abort(403, 'Tidak memiliki akses.');
        }

        $validator = Validator::make($request->all(), [
            'updates' => ['required', 'array'],
            'updates.*' => ['required', 'in:direktur,admin,sdm,kepala_unit,karyawan'],
        ]);
        if ($validator->fails()) {
            return redirect()->back()->with('error', 'Role tidak valid.');
        }

        $allowedRoles = ['direktur', 'admin', 'sdm', 'kepala_unit', 'karyawan'];
        $changed = [];
        $errors = [];

        foreach ($request->updates as $id => $role) {
            if (!in_array($role, $allowedRoles, true)) {
                continue;
            }
            $user = User::find($id);
            if (!$user || $user->role === $role) {
                continue;
            }
            if ($actor->id == $user->id) {
                $errors[] = $user->name . ': tidak dapat mengubah role sendiri';
                continue;
            }
            if ($actor->role !== 'direktur'
                && (in_array($role, ['direktur', 'admin'], true) || in_array($user->role, ['direktur', 'admin'], true))) {
                $errors[] = $user->name . ': hanya direktur yang dapat mengelola role direktur/admin';
                continue;
            }
            if (in_array($user->role, ['direktur', 'admin'], true) && !in_array($role, ['direktur', 'admin'], true)
                && User::whereIn('role', ['direktur', 'admin'])->count() <= 1) {
                $errors[] = $user->name . ': tidak dapat mengubah role admin/direktur terakhir';
                continue;
            }

            $oldRole = $user->role;
            $user->update(['role' => $role]);

            \Illuminate\Support\Facades\Log::info('User role changed', [
                'actor' => $actor->username,
                'target' => $user->username,
                'from' => $oldRole,
                'to' => $role,
            ]);

            $changed[] = $user->name . ' → ' . $role;
        }

        if ($errors) {
            return redirect()->back()
                ->with('error', implode('; ', $errors))
                ->with('success', count($changed) ? count($changed) . ' role berhasil diubah.' : null);
        }

        return redirect()->back()->with('success', count($changed) . ' role berhasil diubah.');
    }

    public function ResetPassword($id){
    // 3. Cek password lama

    // 4. Update password
    $user = User::findOrFail($id);
    $user->update([
        'password' => Hash::make('123456'),
    ]);

    return redirect()->back();
    }
}

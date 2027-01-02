<x-main-layout>
    @section('css')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f4f7fe; }
        .profile-wrapper { font-family: 'Plus Jakarta Sans', sans-serif; max-width: 850px; margin: 0 auto; padding: 2rem 1rem; }
        .card-profile-clean { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02); overflow: hidden; position: relative; }
        .profile-cover { background: linear-gradient(135deg, #eff6ff 0%, #bfdbfe 100%); padding: 2.5rem 1rem 1.5rem; text-align: center; border-bottom: 1px solid #e2e8f0; position: relative; }
        .btn-edit-profile { position: absolute; top: 20px; right: 20px; background-color: rgba(255, 255, 255, 0.8); color: #3b82f6; border: 1px solid #bfdbfe; border-radius: 10px; padding: 0.5rem 1rem; font-size: 0.85rem; font-weight: 600; backdrop-filter: blur(4px); transition: all 0.2s; z-index: 10; text-decoration: none; }
        .btn-edit-profile:hover { background-color: #ffffff; color: #1d4ed8; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(59, 130, 246, 0.15); }
        .profile-pic-wrapper { position: relative; display: inline-block; margin-bottom: 1rem; }
        .profile-pic { width: 110px; height: 110px; object-fit: cover; border-radius: 50%; border: 4px solid #ffffff; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08); background-color: #ffffff; }
        .nav-tabs-clean { border-bottom: 1px solid #e2e8f0; background-color: #f8fafc; padding: 0 1rem; display: flex; justify-content: center; }
        .nav-tabs-clean .nav-item { margin-bottom: -1px; }
        .nav-tabs-clean .nav-link { border: none; color: #64748b; font-weight: 500; font-size: 0.95rem; padding: 1rem 1.5rem; border-bottom: 2px solid transparent; transition: all 0.2s; background: transparent; }
        .nav-tabs-clean .nav-link:hover { color: #3b82f6; }
        .nav-tabs-clean .nav-link.active { color: #2563eb; font-weight: 600; border-bottom: 2px solid #2563eb; background: transparent; }
        .info-row { padding: 1rem 0; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #64748b; font-size: 0.9rem; font-weight: 500; width: 35%; }
        .info-value { color: #0f172a; font-weight: 600; font-size: 0.95rem; width: 65%; }
        .qr-box { background-color: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 16px; padding: 1.5rem; text-align: center; transition: all 0.2s; height: 100%; display: flex; flex-direction: column; justify-content: center; }
        .qr-box:hover { border-color: #94a3b8; background-color: #f1f5f9; }
        .btn-qr { background-color: #0f172a; color: #ffffff; border: none; border-radius: 10px; padding: 0.6rem 1rem; font-weight: 500; transition: all 0.2s; text-decoration: none; display: inline-block; }
        .btn-qr:hover { background-color: #1e293b; transform: translateY(-2px); color: #ffffff; }
        .form-control-custom:focus { box-shadow: none; border-color: #cbd5e1; }
        .input-group-text-custom { background-color: #ffffff; border-right: none; }
        .form-control-custom { border-left: none; }

        /* Custom Camera Box untuk Face-API */
        .camera-container {
            position: relative;
            width: 100%;
            height: 350px;
            background-color: #1e293b;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: inset 0 0 20px rgba(0,0,0,0.5);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        #enrollVideo {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scaleX(-1); /* Mirror efek selfie */
        }
        /* Canvas layer untuk menggambar kotak hijau dari Face-API */
        #overlayCanvas {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            transform: scaleX(-1); /* Harus di mirror juga agar pas dengan video */
            z-index: 10;
        }
        #enrollPreview {
            width: 100%; height: 100%;
            object-fit: cover;
            transform: scaleX(-1);
            z-index: 20;
            position: relative;
        }
    </style>
    @endsection

    <div class="profile-wrapper">
        <div class="mb-4">
            <h3 class="fw-bold text-dark mb-0" style="letter-spacing: -0.5px;">Profil Akun</h3>
            <p class="text-muted small">Kelola informasi identitas dan pengaturan akun Anda.</p>
        </div>

        <div class="card-profile-clean">
            <div class="profile-cover">
                @if ($employee->exists)
                <a href="{{ route('employees.edit', $employee->uuid) }}" class="btn-edit-profile">
                    <i class="bx bx-pencil me-1"></i> Edit Profil
                </a>
                @endif
                <div class="profile-pic-wrapper">
                    <img src="{{$employee->photo == null ? asset('assets/img/img-user.png') : asset('storage/' . $employee->photo)}}" class="profile-pic" alt="Foto Profil">
                </div>
                <h4 class="fw-bold text-dark mb-1">{{$employee->name}}</h4>
                <span class="badge bg-white text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-medium shadow-sm mt-1">
                    <i class="bx bx-buildings me-1"></i> {{$employee->UserUnit->name ?? 'Belum ada unit'}}
                </span>
            </div>

            <ul class="nav nav-tabs nav-tabs-clean" id="profileTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="identity-tab" data-bs-toggle="tab" data-bs-target="#identity" type="button" role="tab" aria-controls="identity" aria-selected="true">
                        <i class="bx bx-id-card me-1 fs-5 align-middle"></i> Identitas Karyawan
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab" aria-controls="settings" aria-selected="false">
                        <i class="bx bx-cog me-1 fs-5 align-middle"></i> Pengaturan
                    </button>
                </li>
            </ul>

            <div class="card-body p-4 p-md-5">
                <div class="tab-content" id="profileTabContent">

                    <div class="tab-pane fade show active" id="identity" role="tabpanel" aria-labelledby="identity-tab">
                        <div class="row g-5">
                            <div class="col-lg-7">
                                <h6 class="fw-bold text-dark mb-3">Detail Informasi</h6>
                                <div class="info-row"><div class="info-label"><i class="bx bx-hash me-1"></i> ID Karyawan</div><div class="info-value">{{$employee->uuid}}</div></div>
                                <div class="info-row"><div class="info-label"><i class="bx bx-user me-1"></i> Nama Lengkap</div><div class="info-value">{{$employee->name}}</div></div>
                                <div class="info-row"><div class="info-label"><i class="bx bx-envelope me-1"></i> Email</div><div class="info-value">{{$employee->email ?? Auth::user()->email ?? '-'}}</div></div>
                                <div class="info-row"><div class="info-label"><i class="bx bx-phone me-1"></i> No. Telepon</div><div class="info-value">{{$employee->no_telp ?? '-'}}</div></div>
                                <div class="info-row"><div class="info-label"><i class="bx bx-briefcase me-1"></i> Departemen</div><div class="info-value">{{$employee->UserUnit->name ?? '-'}}</div></div>
                            </div>
                            <div class="col-lg-5">
                                <div class="qr-box">
                                    <div class="mb-3"><div class="d-inline-flex align-items-center justify-content-center bg-white border rounded-circle shadow-sm" style="width: 60px; height: 60px;"><i class="bx bx-qr-scan text-dark fs-2"></i></div></div>
                                    <h6 class="fw-bold text-dark">Akses Kehadiran</h6>
                                    <p class="text-muted small mb-4">Gunakan QR Code ini pada mesin scanner untuk melakukan proses Check-in dan Check-out shift Anda.</p>
                                    <a href="/get/barcode" class="btn btn-qr w-100">Tampilkan QR Code <i class="bx bx-right-arrow-alt ms-1"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="settings" role="tabpanel" aria-labelledby="settings-tab">
                        <div class="row justify-content-center">
                            <div class="col-lg-9">
                                <h6 class="fw-bold text-dark mb-4">Pengaturan Keamanan</h6>

                                <div class="border rounded-4 p-4 mb-4 bg-white" style="border-color: #e2e8f0 !important;">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;"><i class="bx bx-lock-alt fs-4"></i></div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Keamanan Sandi</h6>
                                            <p class="text-muted small mb-0">Perbarui password Anda secara berkala untuk menjaga keamanan akun HRIS.</p>
                                        </div>
                                    </div>
                                    <hr class="text-muted opacity-25 my-3">
                                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                                        <div>
                                            <span class="d-block fw-medium text-dark" style="font-size: 0.95rem;">Password Saat Ini</span>
                                            <span class="text-muted small"><i class="bx bx-check-shield text-success"></i> Aktif dan aman</span>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary fw-medium rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalGantiPassword"><i class="bx bx-edit-alt me-1"></i> Atur Ulang</button>
                                    </div>
                                </div>

                                <div class="border rounded-4 p-4 mb-4 bg-white" style="border-color: #e2e8f0 !important;">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;"><i class="bx bx-scan fs-4"></i></div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Face ID (Wajah Karyawan)</h6>
                                            <p class="text-muted small mb-0">Perbarui atau daftarkan Face ID untuk keperluan keamanan absensi.</p>
                                        </div>
                                    </div>
                                    <hr class="text-muted opacity-25 my-3">
                                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                                        <div>
                                            <span class="d-block fw-medium text-dark" style="font-size: 0.95rem;">Status Pendaftaran</span>
                                            <span class="text-muted small"><i class="bx bx-info-circle text-warning"></i> Wajib pencahayaan terang saat rekam wajah</span>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary fw-medium rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalEnrollFace"><i class="bx bx-camera me-1"></i> Rekam Wajah</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalGantiPassword" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-bottom border-light px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark"><i class="bx bx-lock text-primary me-2"></i>Ubah Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="#" id="formUbahPassword">
                    <div class="modal-body p-4 bg-light">
                        <div class="mb-3">
                            <label class="form-label fw-medium text-muted small">Password Lama</label>
                            <input type="password" name="old_password" class="form-control" id="old_password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium text-muted small">Password Baru</label>
                            <input type="password" name="new_password" id="new_password" class="form-control" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-medium text-muted small">Konfirmasi Password Baru</label>
                            <input type="password" id="new_password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top border-light px-4 py-3 d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                        <button type="button" onclick="ubahPassword()" id="btnChangePassword" class="btn btn-primary rounded-pill">Simpan Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEnrollFace" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-bottom border-light px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="bx bx-scan text-primary me-2"></i>Pendaftaran Wajah (AI)
                    </h5>
                    <button type="button" class="btn-close" id="btnCloseModalFace" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4 bg-light text-center">
                    <p class="text-muted small mb-3" id="enrollInstruction">Arahkan wajah Anda ke kamera. Tombol ambil foto akan aktif jika wajah terdeteksi dengan jelas.</p>
                    
                    <div class="camera-container mb-2" id="cameraWrapper">
                        <div id="loadingModel" class="text-white fw-bold"><span class="spinner-border spinner-border-sm me-2"></span>Memuat AI Model...</div>
                        
                        <video id="enrollVideo" autoplay muted playsinline class="d-none"></video>
                        <canvas id="overlayCanvas" class="d-none"></canvas>
                        <img id="enrollPreview" class="d-none" alt="Preview Wajah">
                    </div>
                    
                    <div id="detectionStatus" class="small fw-bold text-secondary mt-2">Menunggu kamera...</div>

                    <canvas id="enrollCanvas" class="d-none"></canvas>
                </div>
                
                <div class="modal-footer border-top border-light px-4 py-3 d-flex justify-content-center gap-2">
                    <button type="button" id="btnCapture" class="btn btn-primary fw-medium px-4 rounded-pill w-100" disabled>
                        <i class="bx bx-camera me-1"></i> Ambil Foto Wajah
                    </button>
                    
                    <button type="button" id="btnRetake" class="btn btn-outline-secondary fw-medium px-4 rounded-pill w-50 d-none">
                        <i class="bx bx-refresh me-1"></i> Ulangi
                    </button>
                    <button type="button" id="btnSaveFace" class="btn btn-success fw-medium px-4 rounded-pill w-50 d-none">
                        <i class="bx bx-check me-1"></i> Simpan Wajah
                    </button>
                </div>
            </div>
        </div>
    </div>

    @section('js')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.min.js"></script>
        
        <script>
            // ==========================================
            // LOGIKA UBAH PASSWORD
            // ==========================================
            function ubahPassword(){
                let old_pass = $('#old_password').val();
                let new_pass = $('#new_password').val();
                let confirm_pass = $('#new_password_confirmation').val();

                if(!old_pass || !new_pass || !confirm_pass) {
                    Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Harap isi semua kolom password.'});
                    return;
                }

                if(new_pass !== confirm_pass) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Konfirmasi password baru tidak cocok.'});
                    return;
                }

                $.ajax({
                    url: '/change-password',
                    type: 'POST',
                    data: {
                        old_password: old_pass,
                        new_password: new_pass,
                        new_password_confirmation: confirm_pass,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function () {
                        let btn = $('#btnChangePassword');
                        btn.prop('disabled', true);
                        btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Memproses...');
                    },
                    success: function (res) {
                        $('#modalGantiPassword').modal('hide');
                        Swal.fire({
                            icon: 'success', title: 'Berhasil!',
                            text: res.message || 'Password berhasil diperbarui.',
                            confirmButtonColor: '#3b82f6', borderRadius: '16px'
                        });
                        $('#formUbahPassword')[0].reset();
                    },
                    error: function (xhr) {
                        let res = xhr.responseJSON;
                        let errorMsg = res && res.message ? res.message : 'Terjadi kesalahan server';
                        Swal.fire({
                            icon: 'error', title: 'Gagal!', text: errorMsg,
                            confirmButtonColor: '#ef4444', borderRadius: '16px'
                        });
                    },
                    complete: function () {
                        $('#btnChangePassword').prop('disabled', false).text('Simpan Password');
                    }
                });
            }

            // ==========================================
            // LOGIKA FACE ENROLLMENT (FACE-API.JS)
            // ==========================================
            let videoStream = null;
            let currentBase64Image = null;
            let detectionInterval = null;
            let modelsLoaded = false;
            
            const videoElement = document.getElementById('enrollVideo');
            const overlayCanvas = document.getElementById('overlayCanvas');
            const captureCanvas = document.getElementById('enrollCanvas');
            const previewElement = document.getElementById('enrollPreview');

            // 1. Saat Modal Terbuka
            $('#modalEnrollFace').on('shown.bs.modal', async function () {
                resetEnrollUI();
                
                // Load Model (Hanya dieksekusi sekali)
                if(!modelsLoaded) {
                    try {
                        // Pastikan Anda sudah membuat folder public/models dan mengisi filenya!
                        await faceapi.nets.tinyFaceDetector.loadFromUri('/weights');
                        modelsLoaded = true;
                        $('#loadingModel').addClass('d-none');
                    } catch (error) {
                        $('#loadingModel').html('<span class="text-danger"><i class="bx bx-error"></i> Gagal memuat file AI di /models</span>');
                        return;
                    }
                }
                
                startCamera();
            });

            // 2. Tutup Modal (Matikan Kamera & Interval)
            $('#btnCloseModalFace').on('click', function() {
                stopCamera();
                $('#modalEnrollFace').modal('hide');
            });

            // 3. Fungsi Menyalakan Kamera
            function startCamera() {
                $(videoElement).removeClass('d-none');
                $(overlayCanvas).removeClass('d-none');

                navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
                .then(function(stream) {
                    videoStream = stream;
                    videoElement.srcObject = stream;
                })
                .catch(function(err) {
                    Swal.fire('Error', 'Akses kamera ditolak.', 'error');
                });
            }

            function stopCamera() {
                if (videoStream) {
                    videoStream.getTracks().forEach(track => track.stop());
                }
                if (detectionInterval) {
                    clearInterval(detectionInterval);
                }
            }

            // 4. Proses Real-time Deteksi Wajah
            videoElement.addEventListener('play', () => {
                // Menyesuaikan ukuran canvas overlay dengan ukuran asli video
                const displaySize = { width: videoElement.videoWidth, height: videoElement.videoHeight };
                faceapi.matchDimensions(overlayCanvas, displaySize);

                // Jalankan deteksi berulang kali (setiap 200 milidetik)
                detectionInterval = setInterval(async () => {
                    if (videoElement.paused || videoElement.ended) return;

                    // Lakukan deteksi menggunakan TinyFaceDetector (sangat ringan)
                    const detection = await faceapi.detectSingleFace(videoElement, new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.6 }));
                    
                    const ctx = overlayCanvas.getContext('2d');
                    ctx.clearRect(0, 0, overlayCanvas.width, overlayCanvas.height);

                    if (detection) {
                        // Wajah Ditemukan
                        const resizedDetection = faceapi.resizeResults(detection, displaySize);
                        
                        // Gambar Kotak Hijau Bawaan Face-API
                        faceapi.draw.drawDetections(overlayCanvas, resizedDetection);
                        
                        $('#detectionStatus').html('<span class="text-success"><i class="bx bx-check-circle"></i> Wajah terdeteksi! Silakan klik ambil foto.</span>');
                        $('#btnCapture').prop('disabled', false); // Aktifkan Tombol
                    } else {
                        // Wajah Hilang / Tidak Jelas
                        $('#detectionStatus').html('<span class="text-danger"><i class="bx bx-x-circle"></i> Wajah tidak terdeteksi jelas. Posisikan wajah Anda.</span>');
                        $('#btnCapture').prop('disabled', true); // Kunci Tombol
                    }
                }, 200);
            });

            // 5. Eksekusi Capture Gambar
            $('#btnCapture').on('click', function() {
                // Matikan interval agar garis hijau berhenti
                clearInterval(detectionInterval);
                
                const context = captureCanvas.getContext('2d');
                captureCanvas.width = videoElement.videoWidth;
                captureCanvas.height = videoElement.videoHeight;
                
                // Balikkan gambar agar tidak terbalik (karena video di-mirror)
                context.translate(captureCanvas.width, 0);
                context.scale(-1, 1);
                context.drawImage(videoElement, 0, 0, captureCanvas.width, captureCanvas.height);
                
                // Konversi menjadi format Base64 (Format JPG)
                currentBase64Image = captureCanvas.toDataURL('image/jpeg', 0.9);
                
                // Ganti UI ke mode Preview
                previewElement.src = currentBase64Image;
                $(videoElement).addClass('d-none');
                $(overlayCanvas).addClass('d-none');
                $(previewElement).removeClass('d-none');
                $('#detectionStatus').html('<span class="text-success fw-bold">Foto Wajah Berhasil Diambil.</span>');

                // Toggle Tombol
                $('#btnCapture').addClass('d-none');
                $('#btnRetake').removeClass('d-none');
                $('#btnSaveFace').removeClass('d-none');
            });

            // 6. Tombol Ulangi
            $('#btnRetake').on('click', function() {
                resetEnrollUI();
                $(videoElement).removeClass('d-none');
                $(overlayCanvas).removeClass('d-none');
                
                // Karena video sudah "play", event 'play' tidak ter-trigger lagi, 
                // jadi kita pancing dengan pause & play untuk menyalakan intervalnya lagi
                videoElement.pause();
                videoElement.play(); 
            });

            // 7. Tombol Simpan (Kirim AJAX)
            $('#btnSaveFace').on('click', function() {
                if (!currentBase64Image) return;

                let btnSave = $(this);
                let originalText = btnSave.html();

                $.ajax({
                    url: "/employees/face/enroll", 
                    method: "POST",
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: {
                        image: currentBase64Image 
                    },
                    beforeSend: function() {
                        btnSave.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...');
                        $('#btnRetake').prop('disabled', true);
                    },
                    success: function(res) {
                        stopCamera();
                        $('#modalEnrollFace').modal('hide');
                        Swal.fire({
                            icon: 'success', title: 'Berhasil', text: 'Wajah Anda terdaftar dan disimpan di server.', borderRadius: '16px'
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menyimpan wajah ke server.', borderRadius: '16px' });
                    },
                    complete: function() {
                        btnSave.prop('disabled', false).html(originalText);
                        $('#btnRetake').prop('disabled', false);
                    }
                });
            });

            // Helper Fungsi Reset UI
            function resetEnrollUI() {
                currentBase64Image = null;
                $(previewElement).addClass('d-none');
                $('#btnCapture').removeClass('d-none').prop('disabled', true);
                $('#btnRetake').addClass('d-none');
                $('#btnSaveFace').addClass('d-none');
                $('#detectionStatus').html('Menyiapkan Kamera...');
            }
        </script>
    @endsection
</x-main-layout>
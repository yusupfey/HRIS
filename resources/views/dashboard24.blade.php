<x-main-layout>

@section('css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <style>
        .dashboard-wrapper { font-family: 'Inter', sans-serif; background-color: #f8f9fa; min-height: 100vh; }
        .card-custom { background-color: #ffffff; border: none; border-radius: 16px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03); transition: transform 0.2s ease-in-out; }
        .attendance-widget { background: linear-gradient(145deg, #ffffff 0%, #f4f8ff 100%); border: 1px solid #e2e8f0; border-radius: 16px; }
        .time-box { background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 12px 20px; min-width: 140px; text-align: center; }
        .icon-circle { width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 20px; }
        .custom-map { border-radius: 12px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.08); margin-top: 10px; height: 300px; width: 100%; border: 2px solid #f0f0f0; z-index: 1; }
        .form-select-custom { border-radius: 8px; border: 1px solid #e0e0e0; padding: 6px 12px; font-size: 0.9rem; color: #4a5568; }
        .form-select-custom:focus { border-color: #0d6efd; box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15); }
        
        /* Styling Kamera Face API */
        .camera-container { position: relative; width: 100%; height: 300px; background-color: #1e293b; border-radius: 12px; overflow: hidden; }
        #verifyVideo { position: absolute; width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); }
        #verifyCanvas { position: absolute; top: 0; left: 0; width: 100%; height: 100%; transform: scaleX(-1); z-index: 10; pointer-events: none; }
    </style>
@endsection

<div class="py-4 dashboard-wrapper">
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-primary fw-semibold" style="font-size: 13px; letter-spacing: 0.5px;">RS KENARI GRAHA MEDIKA</span>
                        <h3 class="fw-bold text-dark mt-1 mb-0">Welcome back, {{ Auth::user()->name }}! 👋</h3>
                    </div>
                </div>

                <div class="card-custom attendance-widget p-4 mb-4">
                    <input type="hidden" id="schd_id" value="{{$data->id ?? null}}">
                    
                    @if($data == null)
                        <div class="text-center py-5">
                            <h5 class="fw-bold text-dark">Anda Tidak Memiliki Jadwal Hari Ini</h5>
                        </div>
                    @else
                        <div class="d-flex justify-content-center gap-3 mt-4 pt-4 border-top">
                            @if($data !== null && (!isset($noabsen) || !$noabsen))
                                <button class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm d-flex align-items-center" id="checkin" onclick="absen('checkin')" style="{{ (isset($checkin) && $checkin) ? 'display:none;' : '' }}">
                                    <i class="bx bx-log-in-circle fs-5 me-2"></i> Scan Masuk
                                </button>
                                <button class="btn btn-danger rounded-pill px-4 py-2 fw-bold shadow-sm d-flex align-items-center" id="checkout" onclick="absen('checkout')" style="{{ (isset($checkout) && $checkout) ? 'display:none;' : '' }}">
                                    <i class="bx bx-log-out-circle fs-5 me-2"></i> Scan Pulang
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@php
    // Asumsi: jika ada relasi employee, ambil fotonya. Sesuaikan nama field dengan DB Anda
    $masterPhotoPath = isset($user->face_reference_pic) ? asset('storage/' . $user->face_reference_pic) : asset('assets/img/img-user.png');
@endphp
<img id="masterFace" src="{{ $masterPhotoPath }}" class="d-none" crossorigin="anonymous" alt="Master Foto">

<div class="modal fade" id="modalScan" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="modalScanLabel">Kehadiran Biometrik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body px-4">
                <div id="stepMap">
                    <p class="text-muted small mb-2">Memverifikasi lokasi Anda terhadap zona rumah sakit...</p>
                    <div id="map" class="custom-map"></div>
                    <div id="mapLoading" class="text-center text-primary small fw-semibold mt-2">
                        <span class="spinner-border spinner-border-sm me-1" role="status"></span> Mencari lokasi presisi...
                    </div>
                </div>

                <div id="stepCamera" class="d-none text-center">
                    <p class="text-muted small mb-2">Lokasi Valid. Silakan arahkan wajah Anda ke kamera.</p>
                    
                    <div class="camera-container mb-2">
                        <video id="verifyVideo" autoplay muted playsinline></video>
                        <canvas id="verifyCanvas"></canvas>
                    </div>
                    
                    <div id="faceStatus" class="small fw-bold text-primary mt-2">
                        <span class="spinner-border spinner-border-sm"></span> Menyiapkan Model AI...
                    </div>
                </div>
            </div>
            
            <div class="modal-footer border-top-0 pb-4 px-4">
                <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" id="btn-close" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-medium" id="btn-save" disabled>Simpan Absen</button>
            </div>
        </div>
    </div>
</div>

@section('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.min.js"></script>

    <script>
        // =====================================
        // VARIABEL GLOBAL
        // =====================================
        let lat = '', long = '';
        let map = null, marker = null, circle = null, locationInterval = null;
        let videoStream = null;
        
        let faceMatcher = null; // Menyimpan data wajah master
        let isFaceModelLoaded = false;
        let currentAbsenType = ''; // 'checkin' atau 'checkout'

        const RS_LAT = -6.410176262551054;
        const RS_LONG = 106.96085579133336;
        const RADIUS_VALIDASI = 100;

        // =====================================
        // 1. LOGIKA LOKASI (MAPS)
        // =====================================
        function absen(type) {
            currentAbsenType = type;
            $('#modalScan').modal('show');
            resetModalUI();
            mapIng();
        }

        function resetModalUI() {
            $('#stepMap').removeClass('d-none');
            $('#stepCamera').addClass('d-none');
            $('#btn-save').prop('disabled', true).html('Simpan Absen').off('click');
            $('#mapLoading').show().html('<span class="spinner-border spinner-border-sm me-1"></span> Mencari lokasi presisi...');
            lat = ''; long = '';
            stopCamera();
        }

        function mapIng() {
            if (map !== null) {
                map.off(); map.remove(); map = null;
            }

            setTimeout(() => {
                map = L.map('map', { zoomControl: false }).setView([RS_LAT, RS_LONG], 16);
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

                L.marker([RS_LAT, RS_LONG]).addTo(map).bindPopup('RS Kenari Graha Medika');
                circle = L.circle([RS_LAT, RS_LONG], { color: '#f03', fillColor: '#f03', fillOpacity: 0.15, radius: RADIUS_VALIDASI }).addTo(map);

                getLocation();
                locationInterval = setInterval(getLocation, 3000); 
            }, 300); 
        }

        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(processPosition, showError, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 });
            }
        }

        function processPosition(position) {
            lat = position.coords.latitude;
            long = position.coords.longitude;
            let accuracy = position.coords.accuracy;

            if (accuracy > 80) {
                $('#mapLoading').html(`<span class="text-danger fw-bold"><i class="bx bx-error-circle"></i> Sinyal GPS lemah (Akurasi ${Math.round(accuracy)}m).</span>`);
                return;
            }

            if(map) {
                map.setView([lat, long], 18);
                if (marker !== null) map.removeLayer(marker);
                
                let iconImg = L.icon({
                    iconUrl: 'https://cdn3.iconfinder.com/data/icons/map-14/144/Map-10-512.png',
                    iconSize: [30, 30], shadowAnchor: [4, 62], popupAnchor: [-3, -20]
                });
                marker = L.marker([lat, long], {icon: iconImg}).addTo(map);

                // CEK APAKAH DI LUAR ATAU DI DALAM ZONA RS
                let currentLatLng = L.latLng([lat, long]);
                if (isOutsideCircle(currentLatLng, circle)) {
                    $('#mapLoading').html(`<span class="text-danger fw-bold"><i class="bx bx-x-circle"></i> Anda berada di luar zona RS.</span>`);
                    $('#btn-save').prop('disabled', true);
                } else {
                    // LOKASI VALID! Hentikan pelacakan GPS dan mulai Verifikasi Wajah
                    clearInterval(locationInterval);
                    $('#mapLoading').html(`<span class="text-success fw-bold"><i class="bx bx-check-circle"></i> Lokasi Valid. Mengalihkan ke Kamera...</span>`);
                    
                    setTimeout(() => {
                        startFaceVerification();
                    }, 1000);
                }
            }
        }

        function showError(error) {
            $('#mapLoading').html(`<span class="text-danger"><i class="bx bx-error-circle"></i> Gagal mendapatkan GPS. Pastikan izin lokasi aktif.</span>`);
        }

        function isOutsideCircle(latlng, circleObj) {
            return latlng.distanceTo(circleObj.getLatLng()) > circleObj.getRadius();
        }

        // =====================================
        // 2. LOGIKA FACE-API VERIFICATION
        // =====================================
        async function startFaceVerification() {
            // Transisi UI dari Peta ke Kamera
            $('#stepMap').addClass('d-none');
            $('#stepCamera').removeClass('d-none');
            
            const verifyVideo = document.getElementById('verifyVideo');

            // 1. Muat Model AI & Data Wajah Master (Hanya jika belum dimuat)
            try {
                if (!isFaceModelLoaded) {
                    $('#faceStatus').html('<span class="spinner-border spinner-border-sm me-1"></span> Memuat Model AI (Harap tunggu)...');
                    // Pastikan 3 model ini sudah Anda download ke folder public/models/
                    await faceapi.nets.ssdMobilenetv1.loadFromUri('/weights');
                    await faceapi.nets.faceLandmark68Net.loadFromUri('/weights');
                    await faceapi.nets.faceRecognitionNet.loadFromUri('/weights');
                    
                    // Ekstrak wajah master dari Database
                    const masterImg = document.getElementById('masterFace');
                    if(masterImg.src.includes('img-user.png')) {
                        throw new Error("Anda belum mendaftarkan wajah. Hubungi HRD.");
                    }
                    
                    const detection = await faceapi.detectSingleFace(masterImg).withFaceLandmarks().withFaceDescriptor();
                    if(!detection) {
                        throw new Error("Wajah pada foto profil tidak terdeteksi dengan baik.");
                    }
                    
                    // Buat Matcher dengan toleransi jarak Euclidean 0.55 (Makin kecil makin ketat)
                    faceMatcher = new faceapi.FaceMatcher(detection.descriptor, 0.45);
                    isFaceModelLoaded = true;
                }
                
                $('#faceStatus').html('<span class="text-success"><i class="bx bx-check"></i> Sistem Siap. Silakan posisikan wajah.</span>');
                
                // 2. Nyalakan Kamera
                const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } });
                videoStream = stream;
                verifyVideo.srcObject = stream;
                
                // Ubah Fungsi Tombol Save
                $('#btn-save').prop('disabled', false)
                             .html('<i class="bx bx-scan"></i> Verifikasi & Simpan')
                             .on('click', processFaceMatching);

            } catch (err) {
                $('#faceStatus').html(`<span class="text-danger"><i class="bx bx-error"></i> ${err.message}</span>`);
            }
        }

        async function processFaceMatching() {
            let btnSave = $('#btn-save');
            let originalText = btnSave.html();
            
            // Disable tombol agar tidak di-spam klik
            btnSave.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Mencocokkan Wajah...');
            $('#faceStatus').html('<span class="text-primary">Memproses gambar...</span>');

            const verifyVideo = document.getElementById('verifyVideo');

            try {
                // Tangkap frame wajah dari kamera secara live
                const liveDetection = await faceapi.detectSingleFace(verifyVideo).withFaceLandmarks().withFaceDescriptor();

                if (!liveDetection) {
                    Swal.fire('Gagal', 'Wajah Anda tidak terdeteksi di kamera. Posisikan wajah ke tengah layar.', 'warning');
                    btnSave.prop('disabled', false).html(originalText);
                    $('#faceStatus').html('<span class="text-danger">Wajah tidak terdeteksi.</span>');
                    return;
                }

                // Cocokkan Wajah Live dengan Wajah Master
                const match = faceMatcher.findBestMatch(liveDetection.descriptor);

                // label "unknown" berarti AI menganggap wajah ini bukan pemilik akun
                if (match.label === 'unknown') {
                    Swal.fire('Akses Ditolak', 'Wajah tidak cocok dengan data karyawan di sistem!', 'error');
                    btnSave.prop('disabled', false).html(originalText);
                    $('#faceStatus').html('<span class="text-danger">Pencocokan gagal.</span>');
                    return;
                }

                // JIKA COCOK: Lanjut tembak AJAX Absensi
                btnSave.html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan Absen...');
                $('#faceStatus').html('<span class="text-success fw-bold">Wajah Cocok! Menyimpan data...</span>');
                executeAjaxAbsen(btnSave);

            } catch (error) {
                Swal.fire('Error System', 'Terjadi kesalahan pada engine Face API.', 'error');
                btnSave.prop('disabled', false).html(originalText);
            }
        }

        // =====================================
        // 3. LOGIKA PENYIMPANAN AJAX SERVER
        // =====================================
        function executeAjaxAbsen(btnElement) {
            $.ajax({
                url: "/absen/store",
                method: "post",
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: {
                    schd_id: $('#schd_id').val(),
                    latlong: `${lat},${long}`,
                    mode: currentAbsenType
                },
                success: function(res) {
                    if (res.response && res.response.metadata.code === 200) {
                        let timeVal = res.response.data.split(' ')[1].slice(0, 5);
                        
                        if (currentAbsenType === 'checkin') {
                            $('#masuk').text(timeVal); 
                            $('#checkin').hide(); 
                            Swal.fire('Berhasil!', 'Kehadiran Anda tercatat pada pukul ' + timeVal, 'success');
                        } else {
                            $('#pulang').text(timeVal); 
                            $('#checkout').hide(); 
                            Swal.fire('Berhasil!', 'Jam pulang Anda tercatat pada pukul ' + timeVal, 'success');
                        }
                        
                        $('#modalScan').modal('hide');
                    }
                },
                error: function(xhr) {
                    let errorMsg = 'Terjadi kesalahan pada server.';
                    if (xhr.responseJSON && xhr.responseJSON.response) {
                        errorMsg = xhr.responseJSON.response.data;
                    }
                    Swal.fire({ icon: 'warning', title: 'Perhatian!', text: errorMsg, borderRadius: '16px' });
                    btnElement.prop('disabled', false).html('<i class="bx bx-scan"></i> Verifikasi & Simpan');
                }
            });
        }

        function stopCamera() {
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
                videoStream = null;
            }
        }

        // Matikan interval & kamera jika modal di-*close* secara paksa
        $('#modalScan').on('hidden.bs.modal', function () {
            if(locationInterval) clearInterval(locationInterval);
            stopCamera();
        });

    </script>
@endsection
</x-main-layout>
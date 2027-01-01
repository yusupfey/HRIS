<x-main-layout>

@section('css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <style>
        .dashboard-wrapper {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        
        /* Card Styles */
        .card-custom {
            background-color: #ffffff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s ease-in-out;
        }

        /* Attendance Widget Card */
        .attendance-widget {
            background: linear-gradient(145deg, #ffffff 0%, #f4f8ff 100%);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
        }
        
        .time-box {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px 20px;
            min-width: 140px;
            text-align: center;
        }

        .icon-circle {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 20px;
        }

        /* Map styling */
        .custom-map {
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.08);
            margin-top: 10px; 
            height: 300px; 
            width: 100%;
            border: 2px solid #f0f0f0;
            z-index: 1; 
        }
        
        .form-select-custom {
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            padding: 6px 12px;
            font-size: 0.9rem;
            color: #4a5568;
        }
        .form-select-custom:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }

        /* Camera Box untuk Face-API */
        .camera-container {
            position: relative;
            width: 100%;
            height: 350px;
            background-color: #1e293b;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        #verifyVideo {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scaleX(-1);
        }
    </style>
@endsection

<div class="py-4 dashboard-wrapper">
    <div class="container-fluid">
        <div class="row g-4">
            
            <div class="col-lg-8">
                
                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-primary fw-semibold" style="font-size: 13px; letter-spacing: 0.5px;">RS KENARI GRAHA MEDIKA</span>
                        <h3 class="fw-bold text-dark mt-1 mb-0">
                            Welcome back, {{ Auth::user()->name }}! 👋
                        </h3>
                    </div>
                    @if($pendingApprovals > 0)
                        <a href="{{ url('/approve') }}" class="btn btn-warning d-flex align-items-center gap-1" title="Buka halaman approve">
                            <i class="bx bx-bell"></i> {{ $pendingApprovals }} permintaan approval menunggu
                        </a>
                    @endif
                </div>

                <div class="d-flex gap-3 mb-3 flex-wrap">
                    <div class="card-custom px-3 py-2 d-flex align-items-center gap-2">
                        <div class="icon-circle bg-primary bg-opacity-10 text-primary" style="width:34px;height:34px;font-size:16px;">
                            <i class="bx bx-calendar-check"></i>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size:11px;line-height:1;">Jatah Cuti</div>
                            <div class="fw-bold text-dark" style="font-size:16px;line-height:1.2;">{{ $jatahCuti ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="card-custom px-3 py-2 d-flex align-items-center gap-2">
                        <div class="icon-circle bg-success bg-opacity-10 text-success" style="width:34px;height:34px;font-size:16px;">
                            <i class="bx bx-calendar-minus"></i>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size:11px;line-height:1;">Sisa Cuti</div>
                            <div class="fw-bold text-dark" style="font-size:16px;line-height:1.2;">{{ $sisaCuti ?? 0 }}</div>
                        </div>
                    </div>
                </div>

                @if($pendingApprovals > 0)
                    <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center" role="alert" style="z-index: 10;">
                        <i class="bx bx-bell fs-5 me-2"></i>
                        <div>{{ $pendingApprovals }} permintaan persetujuan menunggu di proses. Klik untuk langsung mengelola.
                        <a href="{{ url('/approve') }}" class="alert-link">Buka halaman Approve</a>.
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card-custom attendance-widget p-4 mb-4">
                    <input type="hidden" id="schd_id" value="{{$data->id ?? null}}">
                    
                    @if($data == null)
                        <div class="text-center py-5">
                            <div class="d-inline-flex bg-light text-muted rounded-circle p-4 mb-3">
                                <i class="bx bx-calendar-x" style="font-size: 40px;"></i>
                            </div>
                            <h5 class="fw-bold text-dark">Anda Tidak Memiliki Jadwal Hari Ini</h5>
                            <p class="text-muted mb-0">Selamat beristirahat atau silakan cek jadwal untuk esok hari.</p>
                        </div>
                    @else
                        <div class="row align-items-center">
                            <div class="col-md-5 mb-4 mb-md-0 border-end-md">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                                        <i class="bx bx-calendar-event"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark">{{$data->name ?? null}}</h6>
                                        <span class="text-muted" style="font-size: 14px;">{{$data->tanggal ?? null}}</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 mt-3 text-dark fw-medium">
                                    <i class="bx bx-time-five text-warning fs-5"></i> 
                                    <span id="shiftTIme" class="fs-5"></span>
                                </div>
                            </div>
                            
                            <div class="col-md-7">
                                <div class="d-flex justify-content-md-end justify-content-center gap-3 flex-wrap">
                                    
                                    <div class="time-box">
                                        <div class="text-muted fw-medium mb-1" style="font-size: 13px;"><i class='bx bx-log-in-circle text-success'></i> Masuk</div>
                                        <div id="masuk" class="fw-bold fs-4 text-dark">
                                            @if (isset($absen))
                                                {{ date('H:i', strtotime($absen->in_date)) }}
                                            @else
                                                --:-- 
                                            @endif
                                        </div>
                                    </div>

                                    <div class="time-box">
                                        <div class="text-muted fw-medium mb-1" style="font-size: 13px;"><i class='bx bx-log-out-circle text-danger'></i> Pulang</div>
                                        <div id="pulang" class="fw-bold fs-4 text-dark">
                                            @if (isset($pulang))
                                                {{ date('H:i', strtotime($pulang->in_date)) }}
                                            @else
                                                --:-- 
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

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

                <div class="card-custom p-4">
                    <h5 class="fw-bold text-dark mb-3">Statistik Keterlambatan</h5>
                    <div id="columnChart" style="min-height: 365px;"></div>
                </div>

            </div>
            
            <div class="col-lg-4">
                <div class="card-custom p-4 h-100">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="fw-bold text-dark mb-0">JUMLAH SHIFT</h6>
                        <div class="d-flex gap-2">
                            <select class="form-select-custom" name="year" id="year"></select>
                            
                            <select class="form-select-custom" name="month" onchange="dashboardSchedule()" id="month">
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}" 
                                        {{ $m == date('m') ? 'selected' : '' }}>
                                        {{ date('M', mktime(0, 0, 0, $m, 1)) }} </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    @if($errors->has('year'))
                        <div class="text-danger small mb-3">{{ $errors->first('year') }}</div>
                    @endif

                    <div id="trafficChart" style="min-height: 400px;" class="echart w-100"></div>

                </div>
                
            </div>

            <div class="col-md-12">
                <div class="card-custom p-4 my-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-dark mb-0"><i class="bx bx-receipt text-primary me-2"></i>Slip Gaji Terakhir</h6>
                    </div>
                    <div id="listPayroll"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $masterPhotoPath = isset($user->face_reference_pic) ? asset('storage/' . $user->face_reference_pic) : asset('assets/img/img-user.png');
@endphp
<img id="masterFace" src="{{ $masterPhotoPath }}" class="d-none" crossorigin="anonymous" alt="Master Foto">

<div class="modal fade" id="modalFace" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="modalFaceLabel">Kehadiran Biometrik</h5>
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
                    </div>
                    <div id="faceStatus" class="small fw-bold text-primary mt-2">
                        <span class="spinner-border spinner-border-sm"></span> Menyiapkan Model AI...
                    </div>
                </div>
            </div>
            
            <div class="modal-footer border-top-0 pb-4 px-4">
                <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" id="btn-close" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-medium" id="btn-save-action" disabled>Mencari Lokasi...</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPassword" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm"> 
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4 d-flex flex-column align-items-center text-center">
                <div class="d-inline-flex bg-primary bg-opacity-10 text-primary rounded-circle p-3 mb-3">
                    <i class="bx bx-lock-alt" style="font-size: 32px;"></i>
                </div>
                <h5 class="modal-title fw-bold text-dark mb-1">Verifikasi Keamanan</h5>
                <p class="text-muted small mb-0">Masukkan password akun Anda untuk melanjutkan unduh slip gaji.</p>
            </div>
            <div class="modal-body px-4 pt-4 pb-4">
                <input type="hidden" id="downloadUuid">
                <div class="mb-4 position-relative">
                    <label class="form-label small fw-semibold text-muted">Password Anda</label>
                    <div class="input-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                        <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="bx bx-key fs-5"></i></span>
                        <input type="password" class="form-control border-start-0 ps-0 bg-light" id="verifyPassword" placeholder="Ketik password..." style="border: 1px solid #e2e8f0; border-left: none;">
                        <button class="btn border border-start-0 bg-light text-muted" type="button" id="togglePassword" style="border-color: #e2e8f0;">
                            <i class="bx bx-hide fs-5"></i>
                        </button>
                    </div>
                    <div id="passwordError" class="text-danger small mt-2 fw-medium d-none" style="font-size: 0.75rem;">
                        <i class="bx bx-error-circle me-1 align-middle"></i><span id="errorText">Password salah!</span>
                    </div>
                </div>
                <button type="button" class="btn btn-primary w-100 rounded-pill fw-semibold py-2 shadow-sm mb-2" id="btnConfirmDownload" onclick="verifyAndDownload()">Buka Dokumen</button>
                <button type="button" class="btn btn-light w-100 rounded-pill fw-semibold py-2 text-muted" data-bs-dismiss="modal">Batal</button>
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
        // Variabel Global
        let lat = '', long = '';
        let map = null, marker = null, circle = null, locationInterval = null;
        let isFaceModelLoaded = false, faceMatcher = null, videoStream = null;
        let currentAbsenType = ''; // Mengingat user sedang klik "Masuk" atau "Pulang"

        const RS_LAT = -6.410176262551054;
        const RS_LONG = 106.96085579133336;
        const RADIUS_VALIDASI = 100; // Dalam meter

        // Pemicu Awal Absen
        function absen(type) {
            currentAbsenType = type; // Simpan status checkin/checkout
            $('#modalFace').modal('show');
            resetModalUI();
            mapIng();
        }

        function resetModalUI() {
            $('#stepMap').removeClass('d-none');
            $('#stepCamera').addClass('d-none');
            $('#mapLoading').show().html('<span class="spinner-border spinner-border-sm me-1"></span> Mencari lokasi presisi...');
            $('#btn-save-action').prop('disabled', true).text('Mencari Lokasi...').off('click');
        }

        // --- TAHAP 1: LOKASI GPS ---
        function mapIng() {
            if (map !== null) { map.off(); map.remove(); map = null; }

            setTimeout(() => {
                map = L.map('map', { zoomControl: false }).setView([RS_LAT, RS_LONG], 16);
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
                L.marker([RS_LAT, RS_LONG]).addTo(map).bindPopup('RS Kenari Graha Medika');
                circle = L.circle([RS_LAT, RS_LONG], { color: '#f03', fillColor: '#f03', fillOpacity: 0.15, radius: RADIUS_VALIDASI }).addTo(map);

                getLocation();
                locationInterval = setInterval(getLocation, 3000); 
            }, 500);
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

            if (accuracy > 60) {
                $('#mapLoading').html(`<span class="text-danger fw-bold"><i class="bx bx-error-circle"></i> Sinyal GPS kurang kuat (${Math.round(accuracy)}m). Pindah ke area terbuka.</span>`);
                return;
            }

            if(map) {
                map.setView([lat, long], 18);
                if (marker !== null) map.removeLayer(marker);
                let iconImg = L.icon({ iconUrl: 'https://cdn3.iconfinder.com/data/icons/map-14/144/Map-10-512.png', iconSize: [30, 30], shadowAnchor: [4, 62], popupAnchor: [-3, -20] });
                marker = L.marker([lat, long], {icon: iconImg}).addTo(map).bindPopup(`Akurasi: ${Math.round(accuracy)}m`).openPopup();
                
                var markerLatLng = L.latLng([lat, long]);
                if (markerLatLng.distanceTo(circle.getLatLng()) > circle.getRadius()) {
                    $('#mapLoading').html(`<span class="text-danger fw-bold"><i class="bx bx-x-circle"></i> Anda berada di luar zona RS.</span>`);
                    $('#btn-save-action').prop('disabled', true).text('Di Luar Zona');
                } else {
                    // Berhasil masuk zona
                    clearInterval(locationInterval);
                    $('#mapLoading').html(`<span class="text-success fw-bold"><i class="bx bx-check-circle"></i> Lokasi Valid.</span>`);
                    if(currentAbsenType=="checkin"){
                        $('#btn-save-action').prop('disabled', false)
                            .text('Lanjut Verifikasi Wajah')
                            .off('click').on('click', startFaceVerification);
                    }else{
                        const btnSave = $('#btn-save-action');
                        btnSave.prop('disabled', false)
                        .text('Lanjut Pulang Yuk !!')
                        .off('click')
                        .on('click', () => executeAjaxAbsen(btnSave));
                        
                    }
                }
            }
        }

        function showError(error) {
            $('#mapLoading').html(`<span class="text-danger"><i class="bx bx-error-circle"></i> Gagal mendapatkan lokasi GPS.</span>`);
        }

        // --- TAHAP 2: FACE API ---
        async function startFaceVerification() {

            const $btn = $('#btn-save-action');
            const $status = $('#faceStatus');

            $('#stepMap').addClass('d-none');
            $('#stepCamera').removeClass('d-none');

            $btn
                .prop('disabled', true)
                .html(`
                    <span class="spinner-border spinner-border-sm"></span>
                    Menyiapkan Kamera...
                `);

            try {

                // =====================================================
                // LOAD MODEL SEKALI SAJA
                // =====================================================

                if (!isFaceModelLoaded) {

                    $status.html(`
                        <span class="spinner-border spinner-border-sm me-1"></span>
                        Memuat Model AI...
                    `);

                    // Tiny detector lebih stabil di semua device
                    await faceapi.nets.tinyFaceDetector.loadFromUri('/weights');

                    await faceapi.nets.faceLandmark68Net.loadFromUri('/weights');

                    await faceapi.nets.faceRecognitionNet.loadFromUri('/weights');

                    console.log('MODEL READY');

                    // =====================================================
                    // VALIDASI FOTO REFERENSI
                    // =====================================================

                    const masterImg = document.getElementById('masterFace');

                    if (!masterImg) {
                        throw new Error('Element foto referensi tidak ditemukan');
                    }

                    if (!masterImg.src) {
                        throw new Error('Foto referensi kosong');
                    }

                    if (masterImg.src.includes('img-user.png')) {
                        throw new Error('Anda belum memiliki foto referensi wajah');
                    }

                    // =====================================================
                    // TUNGGU IMAGE FULLY LOADED
                    // =====================================================

                    await new Promise((resolve, reject) => {

                        if (
                            masterImg.complete &&
                            masterImg.naturalWidth > 0
                        ) {
                            resolve();
                        } else {

                            masterImg.onload = () => resolve();

                            masterImg.onerror = () => {
                                reject(
                                    new Error('Gagal memuat foto referensi')
                                );
                            };
                        }

                    });

                    console.log('IMAGE READY');

                    // =====================================================
                    // RESIZE IMAGE AGAR STABIL DI MOBILE
                    // =====================================================

                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');

                    let width = masterImg.naturalWidth;
                    let height = masterImg.naturalHeight;

                    const MAX_WIDTH = 320;

                    if (width > MAX_WIDTH) {
                        height = height * (MAX_WIDTH / width);
                        width = MAX_WIDTH;
                    }

                    canvas.width = width;
                    canvas.height = height;

                    ctx.drawImage(masterImg, 0, 0, width, height);

                    console.log('RESIZED:', width, height);

                    // =====================================================
                    // DETEKSI WAJAH
                    // =====================================================

                    $status.html(`
                        <span class="spinner-border spinner-border-sm me-1"></span>
                        Memproses wajah referensi...
                    `);

                    const detection = await faceapi
                        .detectSingleFace(
                            canvas,
                            new faceapi.TinyFaceDetectorOptions({
                                inputSize: 320,
                                scoreThreshold: 0.4
                            })
                        )
                        .withFaceLandmarks()
                        .withFaceDescriptor();

                    console.log('DETECTION:', detection);

                    // =====================================================
                    // VALIDASI HASIL DETEKSI
                    // =====================================================

                    if (!detection || !detection.descriptor) {
                        throw new Error(
                            'Wajah pada foto referensi tidak terdeteksi. Gunakan foto yang lebih jelas.'
                        );
                    }

                    // =====================================================
                    // CREATE FACE MATCHER
                    // =====================================================

                    faceMatcher = new faceapi.FaceMatcher(
                        [detection.descriptor],
                        0.38
                    );

                    isFaceModelLoaded = true;

                    console.log('FACE MATCHER READY');
                }

                // =====================================================
                // AKSES KAMERA
                // =====================================================

                $status.html(`
                    <span class="text-info">
                        <span class="spinner-border spinner-border-sm me-1"></span>
                        Membuka kamera...
                    </span>
                `);

                const stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'user',
                        width: { ideal: 640 },
                        height: { ideal: 480 }
                    },
                    audio: false
                });

                videoStream = stream;

                const video = document.getElementById('verifyVideo');

                video.srcObject = stream;

                // =====================================================
                // TUNGGU VIDEO READY
                // =====================================================

                await new Promise((resolve) => {

                    video.onloadedmetadata = () => {
                        video.play();
                        resolve();
                    };

                });

                console.log('CAMERA READY');

                // =====================================================
                // READY
                // =====================================================

                $status.html(`
                    <span class="text-success">
                        <i class="bx bx-check-circle"></i>
                        Kamera siap. Arahkan wajah Anda ke layar.
                    </span>
                `);

                $btn
                    .prop('disabled', false)
                    .html(`
                        <i class="bx bx-scan"></i>
                        Verifikasi Wajah & Absen
                    `)
                    .off('click')
                    .on('click', processFaceMatching);

            } catch (err) {

                console.error(err);

                let msg = err.message || 'Terjadi kesalahan';

                // =====================================================
                // HANDLE ERROR DEVICE
                // =====================================================

                if (
                    msg.includes('Permission denied') ||
                    msg.includes('NotAllowedError')
                ) {
                    msg = 'Izin kamera ditolak';
                }

                if (
                    msg.includes('Requested device not found') ||
                    msg.includes('NotFoundError')
                ) {
                    msg = 'Kamera tidak ditemukan';
                }

                if (
                    msg.includes('Could not start video source')
                ) {
                    msg = 'Kamera sedang digunakan aplikasi lain';
                }

                $status.html(`
                    <span class="text-danger">
                        <i class="bx bx-error-circle"></i>
                        ${msg}
                    </span>
                `);

                $btn
                    .prop('disabled', false)
                    .html(`
                        <i class="bx bx-refresh"></i>
                        Coba Lagi
                    `)
                    .off('click')
                    .on('click', startFaceVerification);
            }
        }

        async function processFaceMatching() {

            const btnSave = $('#btn-save-action');
            const originalText = btnSave.html();

            btnSave
                .prop('disabled', true)
                .html(`
                    <span class="spinner-border spinner-border-sm me-1"></span>
                    Mencocokkan Wajah...
                `);

            $('#faceStatus').html(`
                <span class="text-primary">
                    Memproses kecocokan wajah...
                </span>
            `);

            try {

                // =====================================================
                // VALIDASI FACE MATCHER
                // =====================================================

                if (!faceMatcher) {
                    throw new Error(
                        'Model wajah belum siap'
                    );
                }

                const verifyVideo = document.getElementById('verifyVideo');

                if (!verifyVideo) {
                    throw new Error(
                        'Element video tidak ditemukan'
                    );
                }

                // =====================================================
                // VALIDASI VIDEO READY
                // =====================================================

                if (
                    verifyVideo.readyState < 2 ||
                    verifyVideo.videoWidth === 0
                ) {
                    throw new Error(
                        'Kamera belum siap'
                    );
                }

                // =====================================================
                // AMBIL FRAME DARI VIDEO
                // LEBIH STABIL DI MOBILE
                // =====================================================

                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');

                const width = 320;
                const height = Math.floor(
                    (verifyVideo.videoHeight / verifyVideo.videoWidth) * width
                );

                canvas.width = width;
                canvas.height = height;

                ctx.drawImage(
                    verifyVideo,
                    0,
                    0,
                    width,
                    height
                );

                // =====================================================
                // DETEKSI WAJAH
                // TinyFaceDetector lebih ringan & stabil
                // =====================================================

                const detection = await faceapi
                    .detectSingleFace(
                        canvas,
                        new faceapi.TinyFaceDetectorOptions({
                            inputSize: 320,
                            scoreThreshold: 0.5
                        })
                    )
                    .withFaceLandmarks()
                    .withFaceDescriptor();

                console.log('LIVE DETECTION:', detection);

                // =====================================================
                // VALIDASI DETEKSI
                // =====================================================

                if (
                    !detection ||
                    !detection.descriptor
                ) {

                    $('#faceStatus').html(`
                        <span class="text-danger">
                            Wajah tidak terdeteksi
                        </span>
                    `);

                    Swal.fire({
                        icon: 'warning',
                        title: 'Wajah Tidak Terdeteksi',
                        text: 'Pastikan wajah berada di tengah layar dan pencahayaan cukup.'
                    });

                    btnSave
                        .prop('disabled', false)
                        .html(originalText);

                    return;
                }

                // =====================================================
                // FACE MATCHING
                // =====================================================

                const match = faceMatcher.findBestMatch(
                    detection.descriptor
                );

                console.log('MATCH:', match);

                // =====================================================
                // DISTANCE VALIDATION
                // Semakin kecil semakin akurat
                // =====================================================

                const distance = match.distance;

                console.log('DISTANCE:', distance);

                /*
                    Rekomendasi:

                    0.3   = sangat ketat
                    0.4   = ketat
                    0.5   = normal
                    0.6   = longgar

                    Default terbaik absensi:
                    0.38 - 0.45
                */

                const MAX_DISTANCE = 0.42;

                const isMatched =
                    match.label !== 'unknown' &&
                    distance <= MAX_DISTANCE;

                // =====================================================
                // FAILED MATCH
                // =====================================================

                if (!isMatched) {

                    $('#faceStatus').html(`
                        <span class="text-danger fw-bold">
                            Wajah tidak cocok
                        </span>
                    `);

                    Swal.fire({
                        icon: 'error',
                        title: 'Akses Ditolak',
                        html: `
                            Wajah tidak cocok dengan data karyawan.
                            <br><br>
                            <b>Similarity:</b> ${(1 - distance).toFixed(2)}
                        `
                    });

                    btnSave
                        .prop('disabled', false)
                        .html(originalText);

                    return;
                }

                // =====================================================
                // SUCCESS MATCH
                // =====================================================

                const similarity = (
                    (1 - distance) * 100
                ).toFixed(1);

                $('#faceStatus').html(`
                    <span class="text-success fw-bold">
                        <i class="bx bx-check-circle"></i>
                        Wajah cocok (${similarity}%)
                    </span>
                `);

                console.log('MATCH SUCCESS');

                // =====================================================
                // EXECUTE ABSEN
                // =====================================================

                executeAjaxAbsen(btnSave);

            } catch (error) {

                console.error(error);

                let msg = error.message || 'Face API Error';

                if (
                    msg.includes('Requested texture size')
                ) {
                    msg = 'Kamera device terlalu besar untuk diproses';
                }

                if (
                    msg.includes('memory')
                ) {
                    msg = 'Memory device tidak cukup';
                }

                $('#faceStatus').html(`
                    <span class="text-danger">
                        ${msg}
                    </span>
                `);

                Swal.fire({
                    icon: 'error',
                    title: 'Error System',
                    text: msg
                });

                btnSave
                    .prop('disabled', false)
                    .html(originalText);
            }
        }
        // --- TAHAP 3: SAVE DATABASE ---
        function executeAjaxAbsen(btnElement) {
            btnElement.html('<span class="spinner-border spinner-border-sm"></span> Menyimpan...');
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
                        if (currentAbsenType == 'checkin') {
                            $('#masuk').text(timeVal); 
                            $('#checkin').hide(); 
                            Swal.fire('Berhasil!', 'Kehadiran Anda tercatat pada pukul ' + timeVal, 'success');
                        } else {
                            $('#pulang').text(timeVal); 
                            $('#checkout').hide(); 
                            Swal.fire('Berhasil!', 'Jam pulang Anda tercatat pada pukul ' + timeVal, 'success');
                        }
                        $('#modalFace').modal('hide');
                    }
                },
                error: function(xhr) {
                    $('#modalFace').modal('hide');

                    let errorMsg = 'Terjadi kesalahan pada server.';
                    if (xhr.responseJSON && xhr.responseJSON.response) errorMsg = xhr.responseJSON.response.data;
                    Swal.fire({ icon: 'warning', title: 'Perhatian!', text: errorMsg, borderRadius: '16px' });
                    btnElement.prop('disabled', false).html('<i class="bx bx-scan"></i> Verifikasi Wajah & Absen');
                }
            });
        }

        // Bersihkan Hardware saat Modal ditutup
        $('#modalFace').on('hidden.bs.modal', function () {
            if(locationInterval) clearInterval(locationInterval);
            if(videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
                videoStream = null;
            }
        });
    </script>

    <script>
        function Today(){
            const today = new Date();
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');
            return `${yyyy}-${mm}-${dd}`;
        }

        function loadPayrolls() {
            $.ajax({
                url: "/payroll/list",
                method: 'get',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    let data = res.data;
                    let list = '';

                    if (data.length > 0) {
                        $.each(data, function(x, val) {
                            let isDraft = val.status === "draft";
                            list += `
                            <div class="p-3 mb-3 bg-white border rounded-4 shadow-sm" style="transition: transform 0.2s; cursor: default;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="d-flex justify-content-center align-items-center ${isDraft ? 'bg-warning text-warning' : 'bg-primary text-primary'} bg-opacity-10 rounded-3" style="width: 48px; height: 48px;">
                                            <i class="bx ${isDraft ? 'bx-time-five' : 'bx-receipt'} fs-4"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">${val.period.name}</h6>
                                            <span class="text-muted d-block" style="font-size: 0.75rem;">
                                                <i class="bx bx-calendar-event me-1"></i> Cut-off: ${val.period.start_date} s/d ${val.period.end_date}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="text-end">
                                        ${isDraft ? `
                                            <span class="badge bg-warning text-dark px-2 py-1 rounded-pill mb-2 d-inline-block" style="font-size: 0.7rem;"><i class="bx bx-time-five me-1"></i>Draft</span>
                                            <button class="d-none d-md-block btn btn-sm btn-light text-muted rounded-pill px-3 d-block w-100" disabled style="font-size: 0.8rem;">
                                                <i class="bx bx-lock-alt me-1"></i> Terkunci
                                            </button>
                                        ` : `
                                            <span class="badge bg-success px-2 py-1 rounded-pill mb-2 d-inline-block" style="font-size: 0.7rem;"><i class="bx bx-check me-1"></i>Uploaded</span>
                                            <button onclick="promptPassword('${val.uuid}')" class="d-none d-md-block btn btn-sm btn-primary rounded-pill px-3 shadow-sm d-block w-100 fw-medium" style="font-size: 0.8rem;">
                                                <i class="bx bx-lock-alt me-1"></i> Unduh
                                            </button>
                                        `}
                                    </div>
                                </div>
                                ${isDraft ? `
                                    <button class="btn btn-sm btn-light text-muted rounded-pill px-3 d-block w-100 mt-2 d-md-none" disabled style="font-size: 0.8rem;">
                                        <i class="bx bx-lock-alt me-1"></i> Terkunci
                                    </button>
                                ` : `
                                    <button onclick="promptPassword('${val.uuid}')" class="d-block d-md-none btn btn-sm btn-primary rounded-pill mt-3 py-2 px-3 shadow-sm w-100 fw-medium" style="font-size: 0.8rem;">
                                        <i class="bx bx-lock-alt me-1"></i> Unduh
                                    </button>
                                `}
                            </div>
                            `;
                        });
                    } else {
                        list = `
                        <div class="text-center py-5 bg-light rounded-4 border border-dashed">
                            <div class="d-inline-flex bg-white text-muted shadow-sm rounded-circle p-3 mb-3">
                                <i class="bx bx-wallet" style="font-size: 28px;"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">Belum Ada Slip Gaji</h6>
                            <p class="text-muted small mb-0">Riwayat slip gaji Anda akan muncul di sini.</p>
                        </div>
                        `;
                    }
                    $('#listPayroll').html(list);
                }
            })
        }

        function Periode(){
            const startYear = new Date().getFullYear();
            const yearRange = 1;
            const endYear = startYear + yearRange;
            const selectYear = $('#year');

            for (let year = startYear - 2; year <= endYear; year++) { // Dimulai dari tahun sebelumnya agar history dapat dilihat
                let isCurrent = (year === startYear);
                selectYear.append(new Option(year, year, false, isCurrent));
            }
        }

        function TodaySchedule() {
            let token = $('meta[name="csrf-token"]').attr('content');
            let uuid = '{{$uuid ?? ""}}'; 
            if(uuid !== ""){
                $.ajax({
                    url: "/dashboard/today-schd",
                    method: 'get',
                    headers: { 'X-CSRF-TOKEN': token },
                    success: function(res) {
                        let data = res.data;
                        if(data && data.schd) {
                             $('#shiftTIme').html(`${data.schd.checkin_time} - ${data.schd.checkout_time}`)
                        }
                    }
                })
            }
        }

        function dashboardSchedule() {
            let month = $('#month').val();
            let year = $('#year').val();
            let token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "/monitoring/dashboard/schedule",
                method: 'post',
                headers: { 'X-CSRF-TOKEN': token },
                data: { month: month, year: year },
                success: function(data) {
                    echarts.init(document.querySelector("#trafficChart")).setOption({
                        tooltip: { trigger: 'item' },
                        legend: { top: '5%', left: 'center' },
                        series: [{
                            name: 'Access From',
                            type: 'pie',
                            radius: ['40%', '70%'],
                            avoidLabelOverlap: false,
                            label: { show: false, position: 'center' },
                            emphasis: { label: { show: true, fontSize: '18', fontWeight: 'bold' } },
                            labelLine: { show: false },
                            data: data
                        }]
                    });
                },
                error: function(xhr) {
                    console.error("An error occurred:", xhr.responseText);
                }
            });
        }

        function getMonth(month){
            let Ym = month.split('-');
            let key = Ym[1]
            switch (key) {
                case '01': return 'Jan-'+Ym[0]; case '02': return 'Feb-'+Ym[0];
                case '03': return 'Mar-'+Ym[0]; case '04': return 'Apr-'+Ym[0];
                case '05': return 'Mei-'+Ym[0]; case '06': return 'Jun-'+Ym[0];
                case '07': return 'Jul-'+Ym[0]; case '08': return 'Agt-'+Ym[0];
                case '09': return 'Sep-'+Ym[0]; case '10': return 'Okt-'+Ym[0];
                case '11': return 'Nov-'+Ym[0]; case '12': return 'Des-'+Ym[0];
                default: break;
            }
        }

        function dashboardChart(){
            $.ajax({
                url: "/monitoring/dashboard/kedatangan",
                method: 'get',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(data) {
                    let categories = []; let ontime = []; let telat = [];
                    $.each(data, function(x, val){
                        categories.push(getMonth(val.bulan));
                        ontime.push(val.total_ontime);
                        telat.push(val.total_telat);
                    })

                    var options = {
                        series: [
                            { name: 'Telat', data: telat }, 
                            { name: 'OnTime', data: ontime }
                        ],
                        chart: { type: 'bar', height: 350 },
                        plotOptions: { bar: { horizontal: false, columnWidth: '55%', borderRadius: 5, borderRadiusApplication: 'end' } },
                        dataLabels: { enabled: false },
                        stroke: { show: true, width: 2, colors: ['transparent'] },
                        xaxis: { categories: categories },
                        yaxis: { title: { text: 'Jumlah keterlambatan' } },
                        fill: { opacity: 1 },
                        tooltip: { y: { formatter: function (val) { return val } } }
                    };
        
                    var chart = new ApexCharts(document.querySelector("#columnChart"), options);
                    chart.render();
                }
            })
        }

        // Fitur Modal Verifikasi Password (Slip Gaji)
        function promptPassword(uuid) {
            $('#downloadUuid').val(uuid);          
            $('#verifyPassword').val('');          
            $('#passwordError').addClass('d-none');
            $('#btnConfirmDownload').html('Buka Dokumen').prop('disabled', false);
            $('#modalPassword').modal('show');
        }

        function verifyAndDownload() {
            let password = $('#verifyPassword').val();
            let btn = $('#btnConfirmDownload');
            let uuid = $('#downloadUuid').val();
            let errorBox = $('#passwordError');

            if(password === '') {
                $('#errorText').text('Password tidak boleh kosong!');
                errorBox.removeClass('d-none');
                return;
            }

            btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Memverifikasi...').prop('disabled', true);
            errorBox.addClass('d-none');

            $.ajax({
                url: '/payroll/verify-password',
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: { password: password },
                success: function(res) {
                    if(res.code == 200 || res.status == 'success') { 
                        $('#modalPassword').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Akses Diberikan',
                            text: 'Dokumen sedang diproses untuk diunduh.',
                            timer: 2000,
                            showConfirmButton: false,
                            borderRadius: '16px'
                        });
                        downloadSlip(uuid);
                    } else {
                        btn.html('Buka Dokumen').prop('disabled', false);
                        $('#errorText').text(res.message || 'Password yang Anda masukkan salah.');
                        errorBox.removeClass('d-none');
                    }
                },
                error: function(xhr) {
                    btn.html('Buka Dokumen').prop('disabled', false);
                    let msg = 'Terjadi kesalahan atau password salah.';
                    if(xhr.responseJSON && xhr.responseJSON.message) { msg = xhr.responseJSON.message; }
                    $('#errorText').text(msg);
                    errorBox.removeClass('d-none');
                }
            });
        }

        function downloadSlip(uuid) {
            $.ajax({
                url: `/payroll/download/${uuid}`,
                type: 'GET',
                xhrFields: { responseType: 'blob' },
                success: function (data, status, xhr) {
                    let disposition = xhr.getResponseHeader('Content-Disposition');
                    let filename = "slip.pdf";
                    if (disposition && disposition.indexOf('filename=') !== -1) {
                        filename = disposition.split('filename=')[1].replace(/"/g, '');
                    }
                    let blob = new Blob([data], { type: 'application/pdf' });
                    let url = window.URL.createObjectURL(blob);
                    let a = document.createElement('a');
                    a.href = url;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    window.URL.revokeObjectURL(url);
                },
                error: function () {
                    alert('Gagal download file');
                }
            });
        }

        // Initialize On Load
        document.addEventListener("DOMContentLoaded", () => {
            Periode();
            setTimeout(() => {
                dashboardSchedule();
                TodaySchedule();
                dashboardChart();
                loadPayrolls();
            }, 100);

            $('#verifyPassword').on('keypress', function (e) {
                if(e.which === 13) { verifyAndDownload(); }
            });

            $('#togglePassword').click(function() {
                let input = $('#verifyPassword');
                let icon = $(this).find('i');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('bx-hide').addClass('bx-show text-primary');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('bx-show text-primary').addClass('bx-hide');
                }
            });
        });
    </script>
@endsection

</x-main-layout>
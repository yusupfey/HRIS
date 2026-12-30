<x-main-layout>
    @section('css')
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif !important;
                background-color: #f4f7fe;
            }

            .main-wrapper {
                min-height: 100vh;
                padding-bottom: 3rem;
            }

            /* --- Card Styling --- */
            .card-clean {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
                overflow: hidden;
            }

            /* --- Live Indicator Animation --- */
            .live-indicator {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                background-color: #f0fdf4;
                border: 1px solid #bbf7d0;
                color: #166534;
                padding: 0.4rem 0.8rem;
                border-radius: 50px;
                font-size: 0.8rem;
                font-weight: 600;
                transition: all 0.3s;
            }
            .pulse-dot {
                width: 8px;
                height: 8px;
                background-color: #22c55e;
                border-radius: 50%;
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
                animation: pulse-green 1.5s infinite;
            }
            @keyframes pulse-green {
                0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
                70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(34, 197, 94, 0); }
                100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
            }

            .live-indicator.offline {
                background-color: #f8fafc; border-color: #e2e8f0; color: #64748b;
            }
            .live-indicator.offline .pulse-dot {
                background-color: #94a3b8; animation: none; box-shadow: none;
            }

            /* --- Custom Input Date --- */
            .filter-box {
                background-color: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                padding: 1rem;
                display: flex;
                align-items: center;
                gap: 15px;
            }
            .form-control-custom {
                border-radius: 10px; border: 1px solid #cbd5e1; padding: 0.5rem 1rem;
                font-size: 0.95rem; background-color: #ffffff; color: #334155; font-weight: 500; transition: all 0.2s;
            }
            .form-control-custom:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); outline: none; }

            /* --- Table Custom --- */
            .table-custom { margin-bottom: 0; }
            .table-custom thead th {
                background-color: #f8fafc; color: #64748b; font-weight: 600; font-size: 0.75rem;
                text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid #e2e8f0; padding: 1rem; white-space: nowrap;
            }
            .table-custom tbody td {
                padding: 1rem; color: #334155; font-size: 0.9rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle;
            }
            .table-custom tbody tr:hover { background-color: #f8fafc; }

            /* --- Avatar & Badge --- */
            .avatar-circle {
                width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
                font-weight: 600; font-size: 1rem; flex-shrink: 0;
            }
            .badge-masuk { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; padding: 0.3rem 0.6rem; border-radius: 6px; font-weight: 600; font-size: 0.75rem; }
            .badge-pulang { background-color: #ffedd5; color: #c2410c; border: 1px solid #fed7aa; padding: 0.3rem 0.6rem; border-radius: 6px; font-weight: 600; font-size: 0.75rem; }
            
            /* --- Button Map --- */
            .btn-map {
                background-color: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; border-radius: 8px;
                padding: 0.4rem 0.8rem; font-size: 0.8rem; font-weight: 600; transition: all 0.2s; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;
            }
            .btn-map:hover { background-color: #2563eb; color: #ffffff; }

        </style>
    @endsection

    <div class="py-4 main-wrapper">
        <div class="container-fluid" style="max-width: 1400px; margin: 0 auto;">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Live Attendance 📡</h3>
                    <p class="text-muted small mb-0">Monitor data check-in dan check-out karyawan secara real-time.</p>
                </div>
                
                <div id="liveStatusBox" class="live-indicator">
                    <div class="pulse-dot"></div>
                    <span id="liveStatusText">Auto-Update Aktif</span>
                </div>
            </div>

            <div class="card-clean">
                
                <div class="border-bottom border-light p-3 p-md-4">
                    <div class="filter-box">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-3"><i class="bx bx-calendar-event fs-5"></i></div>
                            <label for="date" class="fw-bold text-dark mb-0 me-2">Pilih Tanggal</label>
                        </div>
                        <input type="date" name="date" id="date" onchange="data()" class="form-control-custom shadow-sm" style="max-width: 200px;">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-custom w-100" id="attandanceId">
                        <thead>
                            <tr>
                                <th width="5%">ID</th>
                                <th>Karyawan</th>
                                <th>Shift</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Waktu In</th>
                                <th>Waktu Out</th>
                                <th>Keterangan</th>
                                <th class="text-center">Lokasi GPS</th>
                            </tr>
                        </thead>
                        <tbody>
                            </tbody>
                    </table>
                </div>

            </div>
            
        </div>
    </div>

    @section('js')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script>
            // Fungsi mendapatkan tanggal hari ini format YYYY-MM-DD
            function Today() {
                const today = new Date();
                const yyyy = today.getFullYear();
                const mm = String(today.getMonth() + 1).padStart(2, '0');
                const dd = String(today.getDate()).padStart(2, '0');
                return `${yyyy}-${mm}-${dd}`;
            }

            const formattedDate = Today();
            let autoRefreshInterval;

            $(document).ready(function() {
                // Set default date ke hari ini
                $('#date').val(formattedDate);
                
                // Ambil data pertama kali
                data();

                // Setup Interval Realtime
                setupAutoRefresh();
            });

            // Fungsi untuk mengatur interval Auto-Update
            function setupAutoRefresh() {
                autoRefreshInterval = setInterval(() => {
                    let selectedDate = $('#date').val();
                    
                    // Jika tanggal yang dipilih adalah hari ini, lakukan update
                    if(selectedDate === formattedDate){
                        data(true); // pass true agar tidak muncul spinner saat background refresh
                        setLiveStatus(true);
                    } else {
                        setLiveStatus(false);
                    }
                }, 10000); // Update setiap 10 detik
            }

            // Fungsi mengubah status tampilan indikator Live
            function setLiveStatus(isLive) {
                let statusBox = $('#liveStatusBox');
                let statusText = $('#liveStatusText');

                if(isLive) {
                    statusBox.removeClass('offline');
                    statusText.text('Auto-Update Aktif');
                } else {
                    statusBox.addClass('offline');
                    statusText.text('Melihat Riwayat (Update Berhenti)');
                }
            }

            // Fungsi Load Data AJAX
            function data(isBackgroundRefresh = false) {
                let tanggal = $('#date').val();
                let token = $('meta[name="csrf-token"]').attr('content');
                let tbody = $('#attandanceId tbody');

                // Update Status UI (Hanya jika manual ganti tanggal)
                if(tanggal !== formattedDate) {
                    setLiveStatus(false);
                } else {
                    setLiveStatus(true);
                }

                // Tampilkan loading jika bukan background refresh
                if(!isBackgroundRefresh) {
                    tbody.html(`
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <div class="spinner-border text-primary spinner-border-sm me-2 mb-1"></div> 
                                Memuat data kehadiran...
                            </td>
                        </tr>
                    `);
                }

                $.ajax({
                    url: "/monitoring/data",
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token },
                    data: { tanggal: tanggal },
                    success: function(res) {
                        let html = '';

                        if(res.length === 0) {
                            html = `
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class='bx bx-fingerprint mb-2' style='font-size: 3rem; color: #cbd5e1;'></i>
                                            <h6 class="fw-bold text-dark">Tidak Ada Data</h6>
                                            <p class="small mb-0">Belum ada karyawan yang melakukan check-in pada tanggal ini.</p>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        } else {
                            $.each(res, function(x, val) {
                                // Ekstrak Latitude & Longitude
                                let latlong_masuk = val.latlong_masuk ? val.latlong_masuk.split(',') : ['0','0'];
                                let lat_in = latlong_masuk[0];
                                let long_in = latlong_masuk[1] ? latlong_masuk[1].replace(' ','') : '0';

                                let latlong_pulang = val.latlong_pulang ? val.latlong_pulang.split(',') : ['0','0'];
                                let lat_out = latlong_pulang[0];
                                let long_out = latlong_pulang[1] ? latlong_pulang[1].replace(' ','') : '0';
                                
                                // Tentukan Warna Badge & Teks berdasarkan Tipe Absen
                                let badgeType = (val.type == 1) 
                                    ? `<span class="badge-masuk d-flex gap-1 align-items-center"><i class="bx bx-log-in me-1"></i>Masuk</span>` 
                                    : `<span class="badge-pulang d-flex gap-1 align-items-center"><i class="bx bx-log-out me-1"></i>Pulang</span>`;
                                
                                // Avatar Otomatis
                                let initial = val.name ? val.name.charAt(0).toUpperCase() : 'U';

                                html += `
                                    <tr>
                                        <td class="text-muted fw-medium">#${val.id}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle bg-primary bg-opacity-10 text-primary border border-primary-subtle">
                                                    ${initial}
                                                </div>
                                                <span class="fw-bold text-dark">${val.name}</span>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-light text-secondary border px-2 py-1">${val.shift}</span></td>
                                        <td class="fw-medium text-success">${val.checkin_time || '-'}</td>
                                        <td class="fw-medium text-danger">${val.checkout_time || '-'}</td>
                                        <td class="text-muted">${val.in_date_masuk}</td>
                                        <td class="text-muted">${val.in_date_pulang}</td>
                                        <td>
                                            <span class="d-inline-block text-truncate text-muted" style="max-width: 150px;" title="${val.remark || '-'}">
                                                ${val.remark_masuk || '-'}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="https://www.openstreetmap.org/search?query=${lat_in}%2C${long_in}" target="_blank" class="btn-map ${val.latlong_masuk == null ? 'd-none':''}" title="GPS In">
                                                <i class="bx bx-map-pin"></i> GPS IN
                                            </a>
                                            <a href="https://www.openstreetmap.org/search?query=${lat_out}%2C${long_out}" target="_blank" class="btn-map ${val.latlong_pulang == null ? 'd-none':''}" title="GPS Out">
                                                <i class="bx bx-map-pin"></i> GPS OUT
                                            </a>
                                        </td>
                                    </tr>
                                `;
                            });
                        }

                        tbody.html(html);
                    },
                    error: function(xhr) {
                        console.error("An error occurred:", xhr.responseText);
                        tbody.html(`
                            <tr>
                                <td colspan="9" class="text-center py-4 text-danger">
                                    <i class="bx bx-error-circle me-1"></i> Terjadi kesalahan saat memuat data. Server merespon dengan error.
                                </td>
                            </tr>
                        `);
                    }
                });
            }
        </script>
    @endsection
</x-main-layout>
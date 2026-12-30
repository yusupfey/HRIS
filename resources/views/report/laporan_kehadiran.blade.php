<x-main-layout>
    @section('css')
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css"/>
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif !important;
                background-color: #f4f7fe;
            }

            .main-wrapper {
                min-height: 100vh;
                padding-bottom: 3rem;
            }

            /* --- Card & Filter Styling --- */
            .card-clean {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
                overflow: hidden;
            }

            .filter-section {
                background-color: #f8fafc;
                border-bottom: 1px solid #e2e8f0;
                padding: 1.5rem;
            }
            
            .form-label {
                font-size: 0.8rem;
                font-weight: 700;
                color: #64748b;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-bottom: 0.5rem;
                display: block;
            }

            .form-control-custom, .form-select-custom {
                border-radius: 10px; border: 1px solid #cbd5e1; padding: 0.5rem 1rem;
                font-size: 0.95rem; background-color: #ffffff; color: #334155; font-weight: 500; transition: all 0.2s; width: 100%; height: 42px;
            }
            .form-control-custom:focus, .form-select-custom:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); outline: none; }

            /* --- Table Custom --- */
            .table-custom { margin-bottom: 0; width: 100%; }
            .table-custom thead th {
                background-color: #ffffff; color: #64748b; font-weight: 600; font-size: 0.75rem;
                text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #e2e8f0; padding: 1rem; white-space: nowrap;
            }
            .table-custom tbody td {
                padding: 1rem; color: #334155; font-size: 0.9rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle;
            }
            .table-custom tbody tr:hover { background-color: #f8fafc; }

            /* --- Badges & Avatar --- */
            .badge-in { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; padding: 0.3rem 0.6rem; border-radius: 6px; font-weight: 600; font-size: 0.75rem; }
            .badge-out { background-color: #ffedd5; color: #c2410c; border: 1px solid #fed7aa; padding: 0.3rem 0.6rem; border-radius: 6px; font-weight: 600; font-size: 0.75rem; }
            .badge-shift { background-color: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; padding: 0.3rem 0.6rem; border-radius: 6px; font-weight: 600; font-size: 0.75rem; }
            
            .avatar-circle {
                width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
                font-weight: 600; font-size: 0.9rem; flex-shrink: 0; background-color: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe;
            }
        </style>
    @endsection

    <div class="py-4 main-wrapper">
        <div class="container-fluid" style="max-width: 1400px; margin: 0 auto;">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Log Kehadiran Karyawan 📝</h3>
                    <p class="text-muted small mb-0">Laporan detail riwayat waktu check-in dan check-out.</p>
                </div>
                
                <div class="d-flex gap-2">
                    <button class="btn btn-success rounded-pill px-4 fw-bold shadow-sm" onclick="exportExcel()">
                        <i class="bx bx-export me-1"></i> Export Data
                    </button>
                </div>
            </div>

            <div class="card-clean">
                
                <div class="filter-section">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-2">
                            <label for="start_date" class="form-label">Tanggal Awal</label>
                            <input type="date" id="start_date" class="form-control-custom">
                        </div>
                        <div class="col-md-2">
                            <label for="end_date" class="form-label">Tanggal Akhir</label>
                            <input type="date" id="end_date" class="form-control-custom">
                        </div>
                        <div class="col-md-3">
                            <label for="unit" class="form-label">Departemen / Unit</label>
                            <select id="unit" class="form-select-custom">
                                <option value="">Semua Unit</option>
                                @foreach ($unit as $item)
                                    <option value="{{$item->id}}">{{$item->name}}</option> 
                                @endforeach
                            </select>
                        </div>
                        <!-- <div class="col-md-3">
                            <label for="type" class="form-label">Tipe Absen</label>
                            <select id="type" class="form-select-custom">
                                <option value="">Semua Tipe (In & Out)</option>
                                <option value="1">Check-In (Masuk)</option>
                                <option value="2">Check-Out (Pulang)</option>
                            </select>
                        </div> -->
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100 fw-bold shadow-sm" style="height: 42px; border-radius: 10px;" onclick="data()">
                                <i class="bx bx-search-alt me-1"></i> Cari Data
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-custom" id="attandanceId">
                        <thead>
                            <tr>
                                <!-- <th width="5%">ID</th> -->
                                <th>Karyawan</th>
                                <th>Unit</th>
                                <th>Tanggal Absen</th>
                                <th>Shift</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Waktu IN</th>
                                <th>Waktu Out</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <div class="spinner-border text-primary spinner-border-sm me-2 mb-1"></div> Memuat log kehadiran...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
            
        </div>
    </div>

    @section('js')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script>
            // Helpers
            function getTodayDate() {
                const today = new Date();
                const yyyy = today.getFullYear();
                const mm = String(today.getMonth() + 1).padStart(2, '0');
                const dd = String(today.getDate()).padStart(2, '0');
                return `${yyyy}-${mm}-${dd}`;
            }

            function getFirstDayOfMonth() {
                const today = new Date();
                const yyyy = today.getFullYear();
                const mm = String(today.getMonth() + 1).padStart(2, '0');
                return `${yyyy}-${mm}-01`;
            }

            $(document).ready(function() {
                // Set default dates logic
                $('#start_date').val(getFirstDayOfMonth());
                $('#end_date').val(getTodayDate());
                
                // Fetch first load
                data();
            });

            // AJAX Function
            function data() {
                let start_date = $('#start_date').val();
                let end_date = $('#end_date').val();
                let unit = $('#unit').val();
                let type = $('#type').val();
                let token = $('meta[name="csrf-token"]').attr('content');
                let tbody = $('#attandanceId tbody');

                // Loading UI
                tbody.html(`
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <div class="spinner-border text-primary spinner-border-sm me-2 mb-1"></div> 
                            Menarik data dari server...
                        </td>
                    </tr>
                `);

                $.ajax({
                    url: "/laporan/kehadiran/data",
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token },
                    data: { start_date: start_date, end_date: end_date, unit: unit, type: type },
                    success: function(res) {
                        let html = '';

                        if(res.length === 0) {
                            html = `
                                <tr>
                                    <td colspan="10" class="text-center py-5 border-0">
                                        <div class="text-muted">
                                            <i class='bx bx-file-blank mb-2' style='font-size: 3rem; color: #cbd5e1;'></i>
                                            <h6 class="fw-bold text-dark">Data Tidak Ditemukan</h6>
                                            <p class="small mb-0">Tidak ada riwayat absen pada parameter pencarian ini.</p>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        } else {
                            $.each(res, function(x, val) {
                                // Tipe Badge
                                let badgeType = (val.type == 1) 
                                    ? `<span class="badge-in"><i class="bx bx-log-in me-1"></i>Masuk</span>` 
                                    : `<span class="badge-out"><i class="bx bx-log-out me-1"></i>Pulang</span>`;

                                // Avatar Initial
                                let initial = val.name ? val.name.charAt(0).toUpperCase() : 'U';

                                html += `
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle">${initial}</div>
                                                <span class="fw-bold text-dark">${val.name}</span>
                                            </div>
                                        </td>
                                        <td><span class="text-muted small">${val.unit}</span></td>
                                        <td class="fw-medium">${val.tanggal}</td>
                                        <td><span class="badge-shift">${val.shift}</span></td>
                                        <td class="text-success fw-medium">${val.checkin_time || '-'}</td>
                                        <td class="text-danger fw-medium">${val.checkout_time || '-'}</td>
                                        <td class="text-muted small">${val.in_date_masuk}</td>
                                        <td class="text-muted small">${val.in_date_pulang}</td>
                                        <td>
                                            <span class="d-inline-block text-truncate text-muted small" style="max-width: 150px;" title="${val.remark || '-'}">
                                                ${val.remark_masuk || '-'}
                                            </span>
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
                                <td colspan="10" class="text-center py-4 text-danger">
                                    <i class="bx bx-error-circle me-1"></i> Gagal terhubung ke database server.
                                </td>
                            </tr>
                        `);
                    }
                });
            }

            function exportExcel() {
                let start_date = $('#start_date').val();
                let end_date = $('#end_date').val();
                let unit = $('#unit').val() || '';

                // Membangun URL Query Params (cth: ?start_date=2026-01-01&end_date=2026-01-31&unit=1)
                let queryParams = new URLSearchParams({
                    start_date: start_date,
                    end_date: end_date,
                    unit: unit
                }).toString();

                // Redirect user ke endpoint Export Excel (Sesuaikan path URL route export bulanan Anda di baris ini)
                window.location.href = `/export/laporan/kehadiran?${queryParams}`;
            }
        </script>
    @endsection
</x-main-layout>
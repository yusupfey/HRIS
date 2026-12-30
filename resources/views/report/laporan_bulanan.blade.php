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

            /* --- Card Styling --- */
            .card-clean {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
                overflow: hidden;
            }

            /* --- Filter Section --- */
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

            .form-control-custom {
                border-radius: 10px; border: 1px solid #cbd5e1; padding: 0.5rem 1rem;
                font-size: 0.95rem; background-color: #ffffff; color: #334155; font-weight: 500; transition: all 0.2s; width: 100%; height: 42px;
            }
            .form-control-custom:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); outline: none; }

            /* --- Table Custom --- */
            .table-custom { margin-bottom: 0; width: 100%; }
            .table-custom thead th {
                background-color: #ffffff; color: #64748b; font-weight: 600; font-size: 0.75rem;
                text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #e2e8f0; padding: 1rem; white-space: nowrap; text-align: center;
            }
            .table-custom thead th:first-child { text-align: left; }
            .table-custom tbody td {
                padding: 1rem; color: #334155; font-size: 0.9rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; text-align: center;
            }
            .table-custom tbody td:first-child { text-align: left; }
            .table-custom tbody tr:hover { background-color: #f8fafc; }

            /* --- Visual Badges for Numbers --- */
            .stat-badge {
                display: inline-flex; align-items: center; justify-content: center; min-width: 32px; height: 32px;
                border-radius: 8px; font-weight: 700; font-size: 0.9rem;
            }
            .stat-ontime { background-color: #dcfce7; color: #166534; }
            .stat-telat { background-color: #fee2e2; color: #b91c1c; }
            .stat-libur { background-color: #f1f5f9; color: #475569; }
            .stat-cuti { background-color: #e0e7ff; color: #3730a3; }
            .stat-sakit { background-color: #fef3c7; color: #b45309; }
            .stat-zero { background-color: transparent; color: #cbd5e1; font-weight: 500; }

            /* --- Avatar --- */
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
                    <h3 class="fw-bold text-dark mb-1">Rekapitulasi Kehadiran 📊</h3>
                    <p class="text-muted small mb-0">Laporan total absen, keterlambatan, dan ketidakhadiran karyawan.</p>
                </div>
                
                <div class="d-flex gap-2">
                    <!-- Tombol Export Excel ditambahkan d-none agar sembunyi saat load awal -->
                    <button id="btnExportExcel" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm d-none" onclick="exportExcel()">
                        <i class="bx bx-export me-1"></i> Export Excel
                    </button>
                </div>
            </div>

            <div class="card-clean">
                
                <div class="filter-section">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label for="start_date" class="form-label"><i class="bx bx-calendar me-1"></i> Tanggal Awal</label>
                            <input type="date" id="start_date" class="form-control-custom">
                        </div>
                        <div class="col-md-3">
                            <label for="end_date" class="form-label"><i class="bx bx-calendar-check me-1"></i> Tanggal Akhir</label>
                            <input type="date" id="end_date" class="form-control-custom">
                        </div>
                        <div class="col-md-4">
                            <label for="unit" class="form-label"><i class="bx bx-building-house me-1"></i> Departemen / Unit</label>
                            <select id="unit" class="form-control-custom">
                                <option value="">Semua Unit</option>
                                @foreach ($unit as $item)
                                    <option value="{{$item->id}}">{{$item->name}}</option> 
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100 fw-bold shadow-sm" style="height: 42px; border-radius: 10px;" onclick="data()">
                                <i class="bx bx-search-alt me-1"></i> Terapkan
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-custom" id="attandanceId">
                        <thead>
                            <tr>
                                <th width="25%">Nama Karyawan</th>
                                <th>Unit / Departemen</th>
                                <th>Ontime <i class="bx bx-check-circle text-success ms-1"></i></th>
                                <th>Telat <i class="bx bx-time text-danger ms-1"></i></th>
                                <th>Libur <i class="bx bx-bed text-muted ms-1"></i></th>
                                <th>Cuti <i class="bx bx-plane-alt text-primary ms-1"></i></th>
                                <th>Sakit <i class="bx bx-plus-medical text-warning ms-1"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <div class="spinner-border text-primary spinner-border-sm me-2 mb-1"></div> Memuat laporan...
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
            // Helper: Format Tanggal Hari Ini & Awal Bulan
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
                // Set Default Date: Dari Tanggal 1 s.d Hari Ini
                $('#start_date').val(getFirstDayOfMonth());
                $('#end_date').val(getTodayDate());
                
                // Load data pertama kali
                data();
            });

            // Fungsi Load Data AJAX
            function data() {
                let start_date = $('#start_date').val();
                let end_date = $('#end_date').val();
                let unit = $('#unit').val();
                let token = $('meta[name="csrf-token"]').attr('content');
                let tbody = $('#attandanceId tbody');

                // Sembunyikan tombol export saat loading
                $('#btnExportExcel').addClass('d-none');

                // Tampilkan loading UI
                tbody.html(`
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="spinner-border text-primary spinner-border-sm me-2 mb-1"></div> 
                            Menyusun rekapitulasi data...
                        </td>
                    </tr>
                `);

                $.ajax({
                    url: "/laporan/bulanan/data",
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token },
                    data: { start_date: start_date, end_date: end_date, unit: unit },
                    success: function(res) {
                        let html = '';

                        if(res.length === 0) {
                            // Data kosong -> Pastikan tombol export tetap sembunyi
                            $('#btnExportExcel').addClass('d-none');

                            html = `
                                <tr>
                                    <td colspan="7" class="text-center py-5 border-0">
                                        <div class="text-muted">
                                            <i class='bx bx-data mb-2' style='font-size: 3rem; color: #cbd5e1;'></i>
                                            <h6 class="fw-bold text-dark">Data Tidak Ditemukan</h6>
                                            <p class="small mb-0">Tidak ada rekap kehadiran pada rentang tanggal atau unit tersebut.</p>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        } else {
                            // Data ditemukan -> Tampilkan tombol export
                            $('#btnExportExcel').removeClass('d-none');

                            $.each(res, function(x, val) {
                                
                                // Inisial Nama untuk Avatar
                                let initial = val.name ? val.name.charAt(0).toUpperCase() : 'U';

                                // Fungsi untuk mewarnai angka (Jika 0 maka pudar, jika > 0 maka berwarna)
                                let ontimeBadge = val.total_ontime > 0 ? `<span class="stat-badge stat-ontime">${val.total_ontime}</span>` : `<span class="stat-badge stat-zero">-</span>`;
                                let telatBadge  = val.total_telat > 0 ? `<span class="stat-badge stat-telat">${val.total_telat}</span>` : `<span class="stat-badge stat-zero">-</span>`;
                                let liburBadge  = val.total_libur > 0 ? `<span class="stat-badge stat-libur">${val.total_libur}</span>` : `<span class="stat-badge stat-zero">-</span>`;
                                let cutiBadge   = val.total_cuti > 0 ? `<span class="stat-badge stat-cuti">${val.total_cuti}</span>` : `<span class="stat-badge stat-zero">-</span>`;
                                let sakitBadge  = val.total_sakit > 0 ? `<span class="stat-badge stat-sakit">${val.total_sakit}</span>` : `<span class="stat-badge stat-zero">-</span>`;

                                html += `
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle">${initial}</div>
                                                <span class="fw-bold text-dark">${val.name}</span>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-light text-secondary border px-2 py-1">${val.unit}</span></td>
                                        <td>${ontimeBadge}</td>
                                        <td>${telatBadge}</td>
                                        <td>${liburBadge}</td>
                                        <td>${cutiBadge}</td>
                                        <td>${sakitBadge}</td>
                                    </tr>
                                `;
                            });
                        }

                        tbody.html(html);
                    },
                    error: function(xhr) {
                        console.error("An error occurred:", xhr.responseText);
                        $('#btnExportExcel').addClass('d-none'); // Pastikan tombol export sembunyi jika error
                        tbody.html(`
                            <tr>
                                <td colspan="7" class="text-center py-4 text-danger">
                                    <i class="bx bx-error-circle me-1"></i> Terjadi kesalahan sistem. Gagal memuat rekapitulasi.
                                </td>
                            </tr>
                        `);
                    }
                });
            }

            // Fungsi untuk trigger Export Excel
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
                window.location.href = `/export/laporan/bulanan?${queryParams}`;
            }
        </script>
    @endsection
</x-main-layout>
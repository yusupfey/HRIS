<x-main-layout>
    @section('css')
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css"/>
        <style>
            body {
                background-color: #f4f7fe;
                font-family: 'Plus Jakarta Sans', sans-serif !important;
            }
            .dashboard-container { padding: 2rem 0; }

            /* --- KPI Summary Cards --- */
            .kpi-card {
                background: #ffffff;
                border-radius: 16px;
                padding: 1.5rem;
                border: 1px solid #e2e8f0;
                display: flex;
                align-items: center;
                gap: 1rem;
                transition: transform 0.2s, box-shadow 0.2s;
                height: 100%;
            }
            .kpi-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 20px rgba(0,0,0,0.03);
            }
            .kpi-icon {
                width: 50px; height: 50px; border-radius: 14px;
                display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;
            }
            .kpi-text h3 { font-size: 1.5rem; font-weight: 800; margin: 0; color: #0f172a; }
            .kpi-text p { margin: 0; font-size: 0.85rem; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }

            /* Theme Colors */
            .theme-cuti { background: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0; }
            .theme-izin { background: #dbeafe; color: #2563eb; border: 1px solid #bfdbfe; }
            .theme-shift { background: #f3e8ff; color: #9333ea; border: 1px solid #e9d5ff; }
            .theme-sakit { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }

            /* --- Custom Tabs (Pills) --- */
            .custom-nav-pills {
                background: #ffffff; padding: 0.5rem; border-radius: 14px; border: 1px solid #e2e8f0;
                display: inline-flex; gap: 0.5rem; margin-bottom: 1.5rem; overflow-x: auto; max-width: 100%;
            }
            .custom-nav-pills .nav-link {
                border-radius: 10px; color: #64748b; font-weight: 600; padding: 0.6rem 1.2rem;
                display: flex; align-items: center; gap: 8px; transition: all 0.2s; white-space: nowrap;
            }
            .custom-nav-pills .nav-link:hover { background: #f8fafc; color: #0f172a; }
            .custom-nav-pills .nav-link.active { background: #eff6ff; color: #2563eb; box-shadow: 0 2px 4px rgba(37,99,235,0.1); }
            
            .pill-badge {
                background: #e2e8f0; color: #475569; padding: 2px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 700;
            }
            .custom-nav-pills .nav-link.active .pill-badge { background: #2563eb; color: #ffffff; }

            /* --- Modern Table --- */
            .card-table { background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.02); }
            .table-custom thead th { background-color: #f8fafc; color: #64748b; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid #e2e8f0; padding: 1rem; }
            .table-custom tbody td { padding: 1rem; color: #334155; font-size: 0.9rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
            
            /* Avatar Table */
            .avatar-initial { width: 35px; height: 35px; border-radius: 50%; background: #eff6ff; color: #2563eb; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; border: 1px solid #bfdbfe; }

            /* --- Button Actions --- */
            .btn-action { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; transition: transform 0.2s; border: none; cursor: pointer; }
            .btn-action:hover { transform: translateY(-2px); }
            .btn-act-primary { background-color: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
            .btn-act-primary:hover { background-color: #2563eb; color: #ffffff; }
            .btn-act-info { background-color: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }
            .btn-act-info:hover { background-color: #e2e8f0; color: #0f172a; }

            /* --- Modal Custom --- */
            .modal-detail-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1rem; height: 100%; }
            .modal-label { font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.2rem; }
            .modal-value { font-size: 0.95rem; color: #0f172a; font-weight: 600; }
            
            /* DataTables Overrides */
            .dataTables_wrapper .dataTables_filter input { border: 1px solid #cbd5e1; border-radius: 8px; padding: 5px 12px; outline: none; }
            .dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: 8px !important; }
            .dataTables_wrapper .dataTables_paginate .paginate_button.current { background: #eff6ff !important; border: 1px solid #bfdbfe !important; color: #2563eb !important; }
        </style>
    @endsection

    <div class="dashboard-container container-fluid" style="max-width: 1400px; margin: 0 auto;">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">Pusat Persetujuan 🛡️</h3>
                <p class="text-muted small mb-0">Monitor dan tindak lanjuti permohonan karyawan yang menunggu persetujuan Anda.</p>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="kpi-card">
                    <div class="kpi-icon theme-cuti"><i class="bx bxs-calendar"></i></div>
                    <div class="kpi-text">
                        <p>Antrean Cuti</p>
                        <h3>{{ count($data['cuti']) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="kpi-card">
                    <div class="kpi-icon theme-izin"><i class="bx bx-highlight"></i></div>
                    <div class="kpi-text">
                        <p>Antrean Izin</p>
                        <h3>{{ count($data['izin']) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="kpi-card">
                    <div class="kpi-icon theme-shift"><i class="bx bx-transfer-alt"></i></div>
                    <div class="kpi-text">
                        <p>Tukar Shift</p>
                        <h3>{{ count($data['ubahjadwal']) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="kpi-card">
                    <div class="kpi-icon theme-sakit"><i class="bx bx-plus-medical"></i></div>
                    <div class="kpi-text">
                        <p>Izin Sakit</p>
                        <h3>{{ count($data['sakit']) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <ul class="nav nav-tabs border-bottom-0 mb-3" id="mainTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold text-dark bg-transparent border-0 fs-5 pb-2 border-bottom border-primary border-3" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending-pane" type="button" role="tab">Menunggu Tindakan</button>
            </li>
            <li class="nav-item ms-4" role="presentation">
                <button class="nav-link fw-bold text-muted bg-transparent border-0 fs-5 pb-2" id="history-tab" data-bs-toggle="tab" data-bs-target="#history-pane" type="button" role="tab" onclick="$(this).addClass('text-dark border-bottom border-primary border-3').removeClass('text-muted'); $('#pending-tab').removeClass('text-dark border-bottom border-primary border-3').addClass('text-muted');">Riwayat Keputusan</button>
            </li>
        </ul>

        <div class="tab-content" id="mainTabsContent">
            
            <div class="tab-pane fade show active" id="pending-pane" role="tabpanel" tabindex="0">
                
                <ul class="nav custom-nav-pills" id="categoryPills" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#pills-cuti" type="button" role="tab">
                            <i class="bx bxs-calendar"></i> Pengajuan Cuti <span class="pill-badge">{{ count($data['cuti']) }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-izin" type="button" role="tab">
                            <i class="bx bx-highlight"></i> Pengajuan Izin <span class="pill-badge">{{ count($data['izin']) }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-shift" type="button" role="tab">
                            <i class="bx bx-transfer-alt"></i> Tukar Shift <span class="pill-badge">{{ count($data['ubahjadwal']) }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-sakit" type="button" role="tab">
                            <i class="bx bx-plus-medical"></i> Izin Sakit <span class="pill-badge">{{ count($data['sakit']) }}</span>
                        </button>
                    </li>
                </ul>

                <div class="tab-content card-table">
                    
                    <div class="tab-pane fade show active" id="pills-cuti" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-custom w-100" id="datatable-cuti">
                                <thead>
                                    <tr>
                                        <th width="5%">ID</th>
                                        <th>Nama Karyawan</th>
                                        <th>Jenis Cuti</th>
                                        <th>Tgl Pengajuan</th>
                                        <th class="text-center">Tinjau</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data['cuti'] as $item)
                                        <tr>
                                            <td class="text-muted fw-medium">#{{ $item->id_permohonan }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar-initial">{{ substr($item->name, 0, 1) }}</div>
                                                    <div>
                                                        <div class="fw-bold text-dark">{{ $item->name }}</div>
                                                        <div class="small text-muted">{{ $item->unit }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2 py-1">Cuti</span></td>
                                            <td><i class="bx bx-calendar text-muted me-1"></i>{{ date('d M Y', strtotime($item->created_at)) }}</td>
                                            <td class="text-center"> 
                                                <button onclick="modalApprove({{ $item->id_permohonan }}, {{ $item->jenis_permohonan }})" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm">
                                                    <i class="bx bx-search-alt me-1"></i> Proses
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="pills-izin" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-custom w-100" id="datatable-izin">
                                <thead>
                                    <tr>
                                        <th width="5%">ID</th>
                                        <th>Nama Karyawan</th>
                                        <th>Jenis</th>
                                        <th>Tgl Pengajuan</th>
                                        <th class="text-center">Tinjau</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data['izin'] as $item)
                                        <tr>
                                            <td class="text-muted fw-medium">#{{ $item->id_permohonan }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar-initial">{{ substr($item->name, 0, 1) }}</div>
                                                    <div>
                                                        <div class="fw-bold text-dark">{{ $item->name }}</div>
                                                        <div class="small text-muted">{{ $item->unit }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-info bg-opacity-10 text-info border border-info-subtle px-2 py-1">Izin</span></td>
                                            <td><i class="bx bx-calendar text-muted me-1"></i>{{ date('d M Y', strtotime($item->created_at)) }}</td>
                                            <td class="text-center"> 
                                                <button onclick="modalApprove({{ $item->id_permohonan }}, {{ $item->jenis_permohonan }})" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm">
                                                    <i class="bx bx-search-alt me-1"></i> Proses
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="pills-shift" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-custom w-100" id="datatable-shift">
                                <thead>
                                    <tr>
                                        <th width="5%">ID</th>
                                        <th>Nama Karyawan</th>
                                        <th>Tipe Perubahan</th>
                                        <th>Tgl Pengajuan</th>
                                        <th class="text-center">Tinjau</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data['ubahjadwal'] as $item)
                                        <tr>
                                            <td class="text-muted fw-medium">#{{ $item->id_permohonan }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar-initial">{{ substr($item->pemohon_name, 0, 1) }}</div>
                                                    <div>
                                                        <div class="fw-bold text-dark">{{ $item->pemohon_name }}</div>
                                                        <div class="small text-muted">{{ $item->unit }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle px-2 py-1">{{ $item->val_name }}</span></td>
                                            <td><i class="bx bx-calendar text-muted me-1"></i>{{ date('d M Y', strtotime($item->created_at ?? now())) }}</td>
                                            <td class="text-center"> 
                                                <button onclick="modalApprove({{ $item->id_permohonan }}, {{ $item->jenis_permohonan }})" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm">
                                                    <i class="bx bx-search-alt me-1"></i> Proses
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="pills-sakit" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-custom w-100" id="datatable-sakit">
                                <thead>
                                    <tr>
                                        <th width="5%">ID</th>
                                        <th>Nama Karyawan</th>
                                        <th>Jenis</th>
                                        <th>Tgl Pengajuan</th>
                                        <th class="text-center">Tinjau</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data['sakit'] as $item)
                                        <tr>
                                            <td class="text-muted fw-medium">#{{ $item->id_permohonan }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar-initial">{{ substr($item->karyawan_name, 0, 1) }}</div>
                                                    <div>
                                                        <div class="fw-bold text-dark">{{ $item->karyawan_name }}</div>
                                                        <div class="small text-muted">{{ $item->unit }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-2 py-1">{{ $item->val_name }}</span></td>
                                            <td><i class="bx bx-calendar text-muted me-1"></i>{{ date('d M Y', strtotime($item->created_at ?? now())) }}</td>
                                            <td class="text-center"> 
                                                <button onclick="modalApprove({{ $item->id_permohonan }}, {{ $item->jenis_permohonan }})" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm">
                                                    <i class="bx bx-search-alt me-1"></i> Proses
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <div class="tab-pane fade" id="history-pane" role="tabpanel" tabindex="0">
                <div class="card-table">
                    <div class="table-responsive">
                        <table class="table table-custom w-100" id="datatable-history">
                            <thead>
                                <tr>
                                    <th width="5%">ID Form</th>
                                    <th>Kategori</th>
                                    <th>Nama Pemohon</th>
                                    <th>Waktu Eksekusi</th>
                                    <th class="text-center">Arsip</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data1['history'] as $item)
                                    <tr>
                                        <td class="text-muted fw-medium">#{{ $item->id_permohonan }}</td>
                                        <td><span class="badge bg-light text-secondary border px-2 py-1">{!! $item->form_name ?? '-' !!}</span></td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $item->karyawan_name ?? $item->cuti_karyawan_name ?? $item->ubahjadwal_karyawan_name ?? $item->izin_karyawan_name ?? $item->sakit_karyawan_name }}</div>
                                        </td>
                                        <td><i class="bx bx-time text-muted me-1"></i>{{ date('d M Y, H:i', strtotime($item->created_at)) }}</td>
                                        <td class="text-center"> 
                                            <button onclick="modalApprove({{ $item->id_permohonan }}, {{ $item->jenis_permohonan }}, 'info')" class="btn-action btn-act-info" title="Lihat Detail Histori">
                                                <i class="bx bx-info-circle fs-5"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div> 
    </div>

    <div class="modal fade" id="modalApprove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-bottom border-light px-4 py-3 bg-white" style="border-radius: 16px 16px 0 0;">
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0 d-flex align-items-center">
                            <span class="bg-primary bg-opacity-10 text-primary p-2 rounded-3 me-3"><i class="bx bx-file-find fs-4"></i></span>
                            Tinjauan Pengajuan <span id="title-modal" class="ms-1 text-primary"></span>
                        </h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4 bg-light">
                    </div>

                <div class="modal-footer border-top border-light px-4 py-3 bg-white d-flex justify-content-end gap-2" style="border-radius: 0 0 16px 16px;">
                    <button type="button" class="btn btn-outline-danger rounded-pill px-4 fw-bold" onclick="submit('reject')">
                        <i class="bx bx-x me-1"></i> Tolak
                    </button>
                    <button type="button" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm" onclick="submit('approved')">
                        <i class="bx bx-check me-1"></i> Setujui Pengajuan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0 shadow-none">
                <div class="modal-header border-0 justify-content-end pb-0">
                    <button type="button" class="btn-close btn-close-white fs-4" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1);"></button>
                </div>
                <div class="modal-body text-center pt-0">
                    <img id="modalImage" src="" alt="Dokumen Bukti" class="img-fluid rounded-4 shadow-lg" style="max-height: 85vh; object-fit: contain;">
                </div>
            </div>
        </div>
    </div>

    @section('js')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            $(document).ready(function() {
                // Konfigurasi DataTable Universal
                let dtConfig = {
                    pageLength: 10,
                    language: {
                        search: "",
                        searchPlaceholder: "Cari data...",
                        lengthMenu: "_MENU_ baris",
                        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                        infoEmpty: "Data kosong",
                        paginate: { next: "Next", previous: "Prev" }
                    }
                };

                $('#datatable-cuti').DataTable(dtConfig);
                $('#datatable-izin').DataTable(dtConfig);
                $('#datatable-shift').DataTable(dtConfig);
                $('#datatable-sakit').DataTable(dtConfig);
                $('#datatable-history').DataTable(dtConfig);
            });

            // Helper Gambar Modal
            function viewImage(imageUrl) {
                document.getElementById('modalImage').src = imageUrl;
                $('#imageModal').modal('show');
            }

            // Fungsi Utama Load Data Modal
            function modalApprove(id, type, mode=null) {
                
                // Animasi Loading
                $('#modalApprove .modal-body').html(`
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="text-muted mt-3 small fw-medium">Menarik data formulir...</p>
                    </div>
                `);
                
                // Kondisi Tombol Footer (Sembunyikan jika mode riwayat/info)
                if(mode === 'info'){
                    $('#modalApprove .modal-footer').hide();
                } else {
                    $('#modalApprove .modal-footer').show();
                }
                
                $('#modalApprove').modal('show');

                // Render UI AJAX
                switch (type) {
                    case 1: // CUTI
                        $('#modalApprove h5 #title-modal').html('Cuti');
                        data(id,'cuti', function(response){
                            let cuti = '';
                            $.each(response.cuti, function(x, val){
                                cuti = `
                                    <input type="hidden" name="id_permohonan" value="${val.id}">
                                    <input type="hidden" name="jenis_permohonan" value="1">
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <div class="modal-detail-box">
                                                <div class="modal-label">Nama Pemohon</div>
                                                <div class="modal-value">${val.name}</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="modal-detail-box">
                                                <div class="modal-label">Unit/Departemen</div>
                                                <div class="modal-value">${val.unit}</div>
                                            </div>
                                        </div>
                                        
                                        <!-- Tambahan: Informasi Kuota Cuti -->
                                        <div class="col-sm-12">
                                            <div class="modal-detail-box">
                                                <div class="modal-label mb-2"><i class="bx bx-pie-chart-alt-2 text-primary me-1"></i> Informasi Kuota Cuti Tahunan</div>
                                                <div class="row text-center align-items-center mt-2">
                                                    <div class="col-4 border-end">
                                                        <span class="d-block text-muted small fw-medium">Jatah Cuti</span>
                                                        <span class="fw-bold text-dark fs-6">${val.jatah_cuti} <small class="text-muted fw-normal">Hari</small></span>
                                                    </div>
                                                    <div class="col-4 border-end">
                                                        <span class="d-block text-muted small fw-medium">Telah Digunakan</span>
                                                        <span class="fw-bold text-danger fs-6">${val.digunakan_sebelumnya} <small class="text-muted fw-normal">Hari</small></span>
                                                    </div>
                                                    <div class="col-4">
                                                        <span class="d-block text-muted small fw-medium">Sisa Cuti Tersedia</span>
                                                        <span class="fw-bold text-success fs-6">${val.sisa_cuti} <small class="text-muted fw-normal">Hari</small></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6">
                                            <div class="modal-detail-box">
                                                <div class="modal-label">Jenis & Jumlah Diajukan</div>
                                                <div class="modal-value">${val.val_name} <span class="badge bg-primary bg-opacity-10 text-primary ms-1">${val.jumlah} Hari</span></div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="modal-detail-box">
                                                <div class="modal-label">Tanggal Pelaksanaan</div>
                                                <div class="modal-value"><i class="bx bx-calendar text-primary me-1"></i>${val.list_tanggal_cuti}</div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6">
                                            <div class="modal-detail-box border-warning bg-white">
                                                <div class="modal-label text-warning">Karyawan Pengganti</div>
                                                <div class="modal-value">${val.pengganti_name ? val.pengganti_name : '<span class="text-muted fw-normal">Tanpa Pengganti</span>'}</div>
                                                <div class="mt-2">
                                                    ${(val.approved_pengganti === null || val.approved_pengganti === undefined) 
                                                        ? '<span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle"><i class="bx bx-time"></i> Pending</span>' 
                                                        : '<span class="badge bg-success bg-opacity-10 text-success border border-success-subtle"><i class="bx bx-check"></i> ACC ('+val.approved_pengganti+')</span>'
                                                    }
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="modal-detail-box">
                                                <div class="modal-label">Keterangan/Alasan</div>
                                                <div class="modal-value fw-normal">${val.keterangan || '-'}</div>
                                            </div>
                                        </div>
                                    </div>`;
                            });
                            
                            renderModalView(cuti, response.approve);
                        });
                        break;
                        
                    case 3: // IZIN
                        $('#modalApprove h5 #title-modal').html('Izin Keluar');
                        data(id, 'izin', function(res){
                            let izin = '';
                            $.each(res.izin, function(x, val){
                                izin = `
                                    <input type="hidden" name="id_permohonan" value="${val.id}">
                                    <input type="hidden" name="jenis_permohonan" value="3">
                                    <div class="row g-3">
                                        <div class="col-sm-6"><div class="modal-detail-box"><div class="modal-label">Nama Pemohon</div><div class="modal-value">${val.name}</div></div></div>
                                        <div class="col-sm-6"><div class="modal-detail-box"><div class="modal-label">Unit/Departemen</div><div class="modal-value">${val.unit}</div></div></div>
                                        <div class="col-sm-6"><div class="modal-detail-box"><div class="modal-label">Waktu Izin</div><div class="modal-value text-primary"><i class="bx bx-time-five"></i> ${val.start_time} <span class="text-muted mx-1">s/d</span> <i class="bx bx-time"></i> ${val.end_time}</div></div></div>
                                        <div class="col-sm-6"><div class="modal-detail-box"><div class="modal-label">Kontak Darurat</div><div class="modal-value"><i class="bx bx-phone me-1"></i>${val.notelpon || '-'}</div></div></div>
                                        <div class="col-12"><div class="modal-detail-box"><div class="modal-label">Alasan Izin</div><div class="modal-value fw-normal">${val.alasan}</div></div></div>
                                    </div>`;
                            });
                            renderModalView(izin, res.approve);
                        });
                        break;
                        
                    case 2: // SHIFT
                        $('#modalApprove h5 #title-modal').html('Tukar Shift');
                        data(id, 'ubahjadwal', function(response){
                            let ubahjadwal = '';
                            $.each(response.ubahjadwal, function(x, val){
                                ubahjadwal = `
                                    <input type="hidden" name="id_permohonan" value="${val.id}">
                                    <input type="hidden" name="jenis_permohonan" value="2">
                                    <div class="row g-3">
                                        <div class="col-sm-6"><div class="modal-detail-box"><div class="modal-label">Pemohon Utama</div><div class="modal-value">${val.name}</div></div></div>
                                        <div class="col-sm-6"><div class="modal-detail-box"><div class="modal-label">Unit/Departemen</div><div class="modal-value">${val.unit}</div></div></div>
                                        <div class="col-12"><div class="modal-detail-box"><div class="modal-label">Tanggal Ditukar</div><div class="modal-value"><i class="bx bx-calendar text-primary me-1"></i>${val.tanggal_perubahan}</div></div></div>
                                        
                                        <div class="col-sm-6">
                                            <div class="modal-detail-box bg-white border-primary">
                                                <div class="modal-label text-primary">Shift Asal Anda</div>
                                                <div class="modal-value"><span class="badge bg-secondary">${val.shift_name}</span></div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="modal-detail-box bg-white border-warning">
                                                <div class="modal-label text-warning">Tukar Dengan (Karyawan & Shift)</div>
                                                <div class="modal-value">${val.pengganti}</div>
                                                <div class="mt-1"><span class="badge bg-primary">${val.shift_names}</span></div>
                                                <div class="mt-2">${val.approved_pengganti === undefined ? '<span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle"><i class="bx bx-time"></i> Pending Konfirmasi</span>' : '<span class="badge bg-success bg-opacity-10 text-success border border-success-subtle"><i class="bx bx-check"></i> Diterima Pengganti</span>'}</div>
                                            </div>
                                        </div>
                                    </div>`;
                            });
                            renderModalView(ubahjadwal, response.approve);
                        });
                        break;
                        
                    case 4: // SAKIT
                        $('#modalApprove h5 #title-modal').html('Sakit');
                        data(id, 'sakit', function(response){
                            let sakit = '';
                            $.each(response.sakit, function(x, val){
                                sakit = `
                                    <input type="hidden" name="id_permohonan" value="${val.id}">
                                    <input type="hidden" name="jenis_permohonan" value="4">
                                    <div class="row g-3">
                                        <div class="col-sm-6"><div class="modal-detail-box"><div class="modal-label">Nama Pemohon</div><div class="modal-value">${val.karyawan_name}</div></div></div>
                                        <div class="col-sm-6"><div class="modal-detail-box"><div class="modal-label">Unit/Departemen</div><div class="modal-value">${val.unit_name}</div></div></div>
                                        <div class="col-sm-6"><div class="modal-detail-box"><div class="modal-label">Tanggal Mulai Sakit</div><div class="modal-value"><i class="bx bx-calendar text-danger me-1"></i>${val.tanggal}</div></div></div>
                                        <div class="col-sm-6"><div class="modal-detail-box"><div class="modal-label">Rekomendasi Istirahat</div><div class="modal-value">${val.days} Hari</div></div></div>
                                        <div class="col-12"><div class="modal-detail-box"><div class="modal-label">Keluhan Tambahan</div><div class="modal-value fw-normal">${val.keterangan || '-'}</div></div></div>
                                        
                                        <div class="col-12">
                                            <div class="modal-detail-box bg-white text-center border-dashed">
                                                <div class="modal-label mb-3">Lampiran Surat Dokter</div>
                                                <img src="{{ asset('storage') }}/${val.path}" class="rounded border shadow-sm" style="max-height: 150px; cursor: zoom-in;" onclick="viewImage('{{ asset('storage') }}/${val.path}')" title="Klik untuk memperbesar">
                                                <div class="small text-muted mt-2"><i class="bx bx-zoom-in"></i> Klik gambar untuk melihat resolusi penuh</div>
                                            </div>
                                        </div>
                                    </div>`;
                            });
                            renderModalView(sakit, response.approve);
                        });
                        break;
                }
            }

            // Fungsi Helper Render View
            function renderModalView(contentHTML, approveData) {
                let approveHTML = '<div class="row g-3 mt-1">';
                $.each(approveData, function(x, val){
                    let badgeStatus = val.approve_date === null 
                        ? '<span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle"><i class="bx bx-time"></i> Menunggu Respon</span>' 
                        : val.approve === 1 
                            ? '<span class="badge bg-success bg-opacity-10 text-success border border-success-subtle"><i class="bx bx-check"></i> Disetujui</span> <div class="text-muted mt-1" style="font-size: 0.7rem;">'+val.approve_date+'</div>' 
                            : '<span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle"><i class="bx bx-x"></i> Ditolak</span>';
                    
                    approveHTML += `
                        <div class="col-sm-6">
                            <div class="bg-white border rounded-3 p-3 shadow-sm h-100 d-flex align-items-center gap-3">
                                <div class="avatar-initial bg-light text-secondary border-0">${val.name.charAt(0)}</div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">${val.name}</div>
                                    <div class="text-muted mb-1" style="font-size: 0.75rem;">${val.unit}</div>
                                    ${badgeStatus}
                                </div>
                            </div>
                        </div>`;
                });
                approveHTML += '</div>';

                $('#modalApprove .modal-body').html(`
                    <div class="mb-4">${contentHTML}</div>
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class='bx bx-sitemap text-primary me-2'></i> Status Persetujuan Berjenjang</h6>
                    ${approveHTML}
                `);
            }

            // --- AJAX Data Retrieval ---
            function data(id, type, callback){
                $.ajax({
                    url: "/approve/data/"+type,
                    headers:{ 'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content') },
                    method: 'post',
                    data: { 'id': id },
                    success: function(res){
                        callback(res);
                    }
                });
            }

            // --- Form Submit ---
            function submit(answer) {
                let actionText = answer === 'approved' ? 'menyetujui' : 'menolak';
                let btnColor = answer === 'approved' ? '#16a34a' : '#dc2626';

                Swal.fire({
                    title: 'Konfirmasi Aksi',
                    text: `Anda yakin ingin ${actionText} dokumen ini?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: btnColor,
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal',
                    borderRadius: '16px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
                        $.ajax({
                            url: "/approve/store/"+answer,
                            method: 'post',
                            headers:{ 'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content') },
                            data: {
                                id_permohonan: $('input[name="id_permohonan"]').val(),
                                jenis_permohonan: $('input[name="jenis_permohonan"]').val(),
                            },
                            success:function(res){
                                if(res.metadata && res.metadata.code == 200){
                                    Swal.fire({
                                        icon: 'success', title: 'Berhasil', text: 'Status berhasil diperbarui.',
                                        showConfirmButton: false, timer: 1500
                                    }).then(() => { window.location.href = '/approve'; });
                                } else {
                                    Swal.fire('Gagal', 'Terjadi kesalahan sistem', 'error');
                                }
                            },
                            error:function(res){ Swal.fire('Gagal', res.responseJSON?.metadata?.message || 'Server tidak merespon.', 'error'); }
                        });
                    }
                });
            }

            @if(session('success'))
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', confirmButtonColor: '#2563eb', borderRadius: '16px' });
            @endif
        </script>
    @endsection
</x-main-layout>
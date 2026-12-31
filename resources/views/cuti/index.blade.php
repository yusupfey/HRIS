<x-main-layout>
    @section('css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <style>
        body {
            background-color: #f4f7fe;
        }
        
        .dashboard-container {
            font-family: 'Inter', sans-serif;
            padding: 2rem 1rem;
        }

        /* Card Super Clean */
        .card-clean {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
            overflow: hidden;
        }

        /* Tabel Modern */
        .table-custom {
            margin-top: 1rem;
        }
        .table-custom thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem;
        }
        .table-custom tbody td {
            padding: 1rem;
            color: #334155;
            font-size: 0.95rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .table-custom tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Badge Status Lembut */
        .badge-soft-success { background-color: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0; }
        .badge-soft-danger { background-color: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }
        .badge-soft-warning { background-color: #fef08a; color: #a16207; border: 1px solid #fde047; }
        
        /* Tombol Aksi */
        .btn-action {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.2s;
            border: none;
        }
        .btn-action:hover { transform: translateY(-2px); }
        .btn-act-warning { background-color: #fef08a; color: #ca8a04; }
        .btn-act-warning:hover { background-color: #fde047; color: #a16207; }
        .btn-act-info { background-color: #e0f2fe; color: #0284c7; }
        .btn-act-info:hover { background-color: #bae6fd; color: #0369a1; }
        .btn-act-danger { background-color: #fee2e2; color: #dc2626; }
        .btn-act-danger:hover { background-color: #fecaca; color: #b91c1c; }

        /* DataTables Custom Overrides */
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 5px 12px;
            margin-left: 8px;
            outline: none;
            transition: border-color 0.2s;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #3b82f6;
        }
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 4px;
            outline: none;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 8px !important;
            padding: 5px 12px !important;
            margin: 0 3px;
            border: 1px solid transparent !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #eff6ff !important;
            color: #2563eb !important;
            border: 1px solid #bfdbfe !important;
            font-weight: 600;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #f1f5f9 !important;
            color: #0f172a !important;
            border: 1px solid #cbd5e1 !important;
        }
    </style>
    @endsection

    <div class="dashboard-container py-12">
        
        <div class="row mb-4 align-items-end">
            <div class="col-md-8">
                <p class="text-muted fw-medium mb-1" style="font-size: 0.95rem;">Manajemen Absensi & Waktu</p>
                <h2 class="fw-bold text-dark mb-0" style="letter-spacing: -0.5px;">Data Pengajuan Cuti</h2>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="/ajukancuti" class="btn btn-primary rounded-pill px-4 fw-medium shadow-sm">
                    <i class="bx bx-plus-circle me-1"></i> Ajukan Cuti
                </a>
            </div>
        </div>

        <div class="card-clean">
            <div class="card-body p-4">
                <div id="section" style="display: none;">{{Request::segment(2)}}</div>
                
                <div class="table-responsive">
                    <table class="table table-custom w-100" id="datatable">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Karyawan</th>
                                <th>Jenis Cuti</th>
                                <th>Tgl Pengajuan</th>
                                <th width="15%">Keterangan</th>
                                <th class="text-center">Durasi</th>
                                <th>Pengganti</th>
                                <th class="text-center">Status Akhir</th>
                                <th class="text-center" width="12%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cuti as $x => $item)
                                <tr>
                                    <td class="text-muted fw-medium">{{ $x + 1 }}</td>
                                    <td class="fw-semibold text-dark">{{ $item->name }}</td>
                                    <td><span class="badge bg-light border text-dark">{{ $item->cuti }}</span></td>
                                    <td><i class="bx bx-calendar text-muted me-1"></i>{{ date('d M Y', strtotime($item->tanggal)) }}</td>
                                    <td>
                                        <span class="d-inline-block text-truncate text-muted small" style="max-width: 150px;" title="{{ $item->keterangan }}">
                                            {{ $item->keterangan }}
                                        </span>
                                    </td>
                                    <td class="text-center fw-medium">{{ $item->jumlah }} Hari</td>
                                    
                                    <td>
                                        <div class="fw-medium text-dark" style="font-size: 0.9rem;">{{ $item->pengganti_name ?? '-' }}</div>
                                        <div style="font-size: 0.75rem;">
                                            @if(!$item->pengganti_name)
                                                <span class="text-muted fst-italic">Tidak ada</span>
                                            @elseif(!$item->approved_pengganti)
                                                <span class="text-warning"><i class="bx bx-time"></i> Pending</span>
                                            @else
                                                <span class="text-success"><i class="bx bx-check"></i> Disetujui</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        
                                            @if($item->status == 1 )
                                                <span class="badge badge-soft-success rounded-pill px-3 py-2 fw-medium"> Disetujui </span>
                                            @elseif($item->status == 9)
                                                <span class="badge badge-soft-danger rounded-pill px-3 py-2 fw-medium"> Ditolak </span>
                                            @else
                                               <span class="badge badge-soft-warning rounded-pill px-3 py-2 fw-medium"> Belum Disetujui </span>
                                            @endif
                                    </td>
                                    
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            @if ($item->status == 0)    
                                                <a href="/formupdatee/{{$item->id}}" class="btn-action btn-act-warning" title="Edit Data"><i class="bx bx-edit"></i></a>
                                                <button onclick="modalApprove({{$item->id}}, 1, 'info')" class="btn-action btn-act-info" title="Lihat Detail"><i class="bx bx-info-circle"></i></button>
                                                <a href="javascript:void(0)" class="btn-action btn-act-danger" onclick="confirmDelete({{ $item->id}})" title="Hapus"><i class="bx bx-trash"></i></a>
                                                <form id="delete-form-{{ $item->id}}" action="/cuti/delete/{{ $item->id }}" method="POST" style="display: none;">@csrf @method('DELETE')</form>
                                            @else
                                                <button onclick="modalApprove({{$item->id}}, 1, 'info')" class="btn-action btn-act-info" title="Lihat Detail"><i class="bx bx-info-circle"></i></button>
                                            @endif 
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalApprove" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-bottom border-light px-4 py-3 bg-light" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                        <i class="bx bx-file text-primary me-2 fs-4"></i> Detail <span id="title-modal" class="ms-1"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only"></span>
                        </div>
                        <p class="text-muted mt-2 small">Memuat data...</p>
                    </div>
                </div>
                <div class="modal-footer border-top border-light px-4 py-3" style="display: none;">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('#datatable').DataTable({
                pageLength: 10,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 entri",
                    paginate: {
                        next: "Lanjut", 
                        previous: "Sebelumnya"
                    }
                }
            });
        });
        
        function modalApprove(id, type, mode=null) {
            // Setup Loading State
            $('#modalApprove .modal-body').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"><span class="sr-only"></span></div>
                    <p class="text-muted mt-2 small">Memuat data...</p>
                </div>
            `);
            $('#modalApprove').modal('show');

            if(mode === 'info'){
                $('#modalApprove .modal-footer').css('display', 'none')
            }else{
                $('#modalApprove .modal-footer').css('display', 'block')
            }

            switch (type) {
                case 1://cuti
                    $('#modalApprove h5 #title-modal').html('Cuti');
                    data(id,'cuti', function(response){
                        let cuti = '';
                        $.each(response.cuti, function(x, val){
                            cuti = `
                                <input type="hidden" readonly name="id_permohonan" value="${val.id}">
                                <input type="hidden" readonly name="jenis_permohonan" value="1">
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Nama Karyawan</div>
                                        <div class="fw-semibold text-dark">${val.name}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Unit / Dept</div>
                                        <div class="fw-semibold text-dark">${val.unit}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Jenis Cuti</div>
                                        <div class="fw-semibold text-dark">${val.val_name}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Jumlah Cuti</div>
                                        <div class="fw-semibold text-dark">${val.jumlah} Hari</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Karyawan Pengganti</div>
                                        <div class="fw-semibold text-dark">${val.pengganti_name ?? '<span class="text-muted fst-italic">Tanpa Pengganti</span>'}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Approve Pengganti</div>
                                        <div class="fw-semibold text-dark">${val.approve_pengganti === undefined ? '<span class="text-warning">Belum disetujui</span>' : '<span class="text-success">Telah disetujui '+val.approve_pengganti+'</span>'}</div>
                                    </div>
                                    <div class="col-12">
                                        <div class="text-muted small">Keterangan / Alasan</div>
                                        <div class="fw-semibold text-dark bg-light p-2 rounded border border-light mt-1">${val.keterangan}</div>
                                    </div>
                                </div>
                            `;
                        });
                        let approve='<div class="row g-3 mt-2">';
                        $.each(response.approve, function(x, val){
                            approve += `
                                <div class="col-sm-6 col-md-4">
                                    <div class="border rounded-3 p-3 bg-white shadow-sm h-100">
                                        <div class="fw-bold text-dark" style="font-size: 0.9rem;">${val.name}</div>
                                        <div class="text-muted mb-2" style="font-size: 0.8rem;">${val.unit}</div>
                                        <div>${val.approve_date === null ? '<span class="badge bg-warning text-dark"><i class="bx bx-time"></i> Menunggu</span>' : val.approve === 1 ? '<span class="badge bg-success"><i class="bx bx-check"></i> Disetujui<br><small class="fw-normal">'+val.approve_date+'</small></span>' : '<span class="badge bg-danger"><i class="bx bx-x"></i> Ditolak</span>'}</div>
                                    </div>
                                </div>
                            `;
                        });
                        approve +='</div>';
                        $('#modalApprove .modal-body').html(`
                            ${cuti}
                            <hr class="text-muted opacity-25 my-4"/>
                            <h6 class="fw-bold text-dark mb-3"><i class='bx bx-check-shield text-primary me-1'></i> Status Persetujuan Atasan</h6>
                            ${approve}
                        `);
                    });
                    break;
                case 3:
                    $('#modalApprove h5 #title-modal').html('Izin');
                    data(id, 'izin', function(res){
                        let izin = '';
                        $.each(res.izin, function(x, val){
                            izin = `
                                <input type="hidden" readonly name="id_permohonan" value="${val.id}">
                                <input type="hidden" readonly name="jenis_permohonan" value="3">
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Nama Pemohon</div>
                                        <div class="fw-semibold text-dark">${val.name}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Unit</div>
                                        <div class="fw-semibold text-dark">${val.unit}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Waktu Mulai</div>
                                        <div class="fw-semibold text-dark"><i class="bx bx-time-five text-primary"></i> ${val.start_time}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Waktu Selesai</div>
                                        <div class="fw-semibold text-dark"><i class="bx bx-time text-danger"></i> ${val.end_time}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">No Telp Darurat</div>
                                        <div class="fw-semibold text-dark">${val.notelpon}</div>
                                    </div>
                                    <div class="col-12">
                                        <div class="text-muted small">Alasan Izin</div>
                                        <div class="fw-semibold text-dark bg-light p-2 rounded border border-light mt-1">${val.alasan}</div>
                                    </div>
                                </div>
                            `;
                        });
                        let approve='<div class="row g-3 mt-2">';
                        $.each(res.approve, function(x, val){
                            approve += `
                                <div class="col-sm-6 col-md-4">
                                    <div class="border rounded-3 p-3 bg-white shadow-sm h-100">
                                        <div class="fw-bold text-dark" style="font-size: 0.9rem;">${val.name}</div>
                                        <div class="text-muted mb-2" style="font-size: 0.8rem;">${val.unit}</div>
                                        <div>${val.approve_date === null ? '<span class="badge bg-warning text-dark"><i class="bx bx-time"></i> Menunggu</span>' : val.approve === 1 ? '<span class="badge bg-success"><i class="bx bx-check"></i> Disetujui<br><small class="fw-normal">'+val.approve_date+'</small></span>' : '<span class="badge bg-danger"><i class="bx bx-x"></i> Ditolak</span>'}</div>
                                    </div>
                                </div>
                            `;
                        });
                        approve +='</div>';
                        $('#modalApprove .modal-body').html(`
                            ${izin}
                            <hr class="text-muted opacity-25 my-4"/>
                            <h6 class="fw-bold text-dark mb-3"><i class='bx bx-check-shield text-primary me-1'></i> Status Persetujuan Atasan</h6>
                            ${approve}
                        `);
                    });
                    break;
                case 2:
                    $('#modalApprove h5 #title-modal').html('Tukar Dinas');
                    data(id, 'ubahjadwal', function(response){
                        let ubahjadwal = '';
                        $.each(response.ubahjadwal, function(x, val){
                            ubahjadwal = `
                                <input type="hidden" readonly name="id_permohonan" value="${val.id}">
                                <input type="hidden" readonly name="jenis_permohonan" value="2">
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Nama Pemohon</div>
                                        <div class="fw-semibold text-dark">${val.name}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Unit</div>
                                        <div class="fw-semibold text-dark">${val.unit}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Tanggal Perubahan</div>
                                        <div class="fw-semibold text-dark"><i class="bx bx-calendar text-primary"></i> ${val.tanggal_perubahan}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Karyawan Pengganti</div>
                                        <div class="fw-semibold text-dark">${val.pengganti}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Shift Awal</div>
                                        <div class="fw-semibold text-dark"><span class="badge bg-secondary">${val.shift_name}</span></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Shift Tujuan</div>
                                        <div class="fw-semibold text-dark"><span class="badge bg-primary">${val.shift_names}</span></div>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <div class="text-muted small mb-1">Persetujuan Karyawan Pengganti</div>
                                        <div>${val.approved_pengganti === undefined ? '<span class="badge bg-warning text-dark">Belum disetujui</span>' : '<span class="badge bg-success">Telah disetujui ' + val.approve_status+'</span>'}</div>
                                    </div>
                                </div>
                            `;
                        });
                        let approve = '<div class="row g-3 mt-2">';
                        $.each(response.approve, function(x, val){
                            approve += `
                                <div class="col-sm-6 col-md-4">
                                    <div class="border rounded-3 p-3 bg-white shadow-sm h-100">
                                        <div class="fw-bold text-dark" style="font-size: 0.9rem;">${val.name}</div>
                                        <div class="text-muted mb-2" style="font-size: 0.8rem;">${val.unit}</div>
                                        <div>${val.approve_date === null ? '<span class="badge bg-warning text-dark"><i class="bx bx-time"></i> Menunggu</span>' : val.approve === 1 ? '<span class="badge bg-success"><i class="bx bx-check"></i> Disetujui<br><small class="fw-normal">'+val.approve_date+'</small></span>' : '<span class="badge bg-danger"><i class="bx bx-x"></i> Ditolak</span>'}</div>
                                    </div>
                                </div>
                            `;
                        });
                        approve += '</div>';
                        $('#modalApprove .modal-body').html(`
                            ${ubahjadwal}
                            <hr class="text-muted opacity-25 my-4"/>
                            <h6 class="fw-bold text-dark mb-3"><i class='bx bx-check-shield text-primary me-1'></i> Status Persetujuan Atasan</h6>
                            ${approve}
                        `);
                    });
                    break;
                case 4:
                    $('#modalApprove h5 #title-modal').html('Sakit');
                    data(id, 'sakit', function(response){
                        let sakit = '';
                        $.each(response.sakit, function(x, val){
                            sakit = `
                                <input type="hidden" readonly name="id_permohonan" value="${val.id}">
                                <input type="hidden" readonly name="jenis_permohonan" value="4">
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Nama Karyawan</div>
                                        <div class="fw-semibold text-dark">${val.karyawan_name}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Unit / Dept</div>
                                        <div class="fw-semibold text-dark">${val.unit_name}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Tanggal</div>
                                        <div class="fw-semibold text-dark"><i class="bx bx-calendar text-primary"></i> ${val.tanggal}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted small">Lama Istirahat (Hari)</div>
                                        <div class="fw-semibold text-dark">${val.days} Hari</div>
                                    </div>
                                    <div class="col-12">
                                        <div class="text-muted small">Keterangan Tambahan</div>
                                        <div class="fw-semibold text-dark bg-light p-2 rounded border border-light mt-1">${val.keterangan}</div>
                                    </div>
                                    <div class="col-12 mt-3 text-center bg-light p-3 rounded-3 border border-light">
                                        <div class="text-muted small mb-2">Dokumen / Surat Keterangan Dokter:</div>
                                        <img src="{{ asset('storage') }}/${val.path}" class="rounded shadow-sm border" style="max-height: 150px; cursor: zoom-in;" onclick="viewImage('{{ asset('storage') }}/${val.path}')">
                                        <br><small class="text-muted mt-1 d-block">Klik gambar untuk memperbesar</small>
                                    </div>
                                </div>
                            `;
                        });
                        let approve = '<div class="row g-3 mt-2">';
                        $.each(response.approve, function(x, val){
                            approve += `
                                <div class="col-sm-6 col-md-4">
                                    <div class="border rounded-3 p-3 bg-white shadow-sm h-100">
                                        <div class="fw-bold text-dark" style="font-size: 0.9rem;">${val.name}</div>
                                        <div class="text-muted mb-2" style="font-size: 0.8rem;">${val.unit}</div>
                                        <div>${val.approve_date === null ? '<span class="badge bg-warning text-dark"><i class="bx bx-time"></i> Menunggu</span>' : val.approve === 1 ? '<span class="badge bg-success"><i class="bx bx-check"></i> Disetujui<br><small class="fw-normal">'+val.approve_date+'</small></span>' : '<span class="badge bg-danger"><i class="bx bx-x"></i> Ditolak</span>'}</div>
                                    </div>
                                </div>
                            `;
                        });
                        approve += '</div>';
                        $('#modalApprove .modal-body').html(`
                            ${sakit}
                            <hr class="text-muted opacity-25 my-4"/>
                            <h6 class="fw-bold text-dark mb-3"><i class='bx bx-check-shield text-primary me-1'></i> Status Persetujuan Atasan</h6>
                            ${approve}
                        `);
                    });
                    break;
            }
        }

        // Tampilan Gambar (Bawaan SweetAlert)
        function viewImage(path) {
            Swal.fire({
                imageUrl: path,
                imageAlt: 'Dokumen',
                showCloseButton: true,
                showConfirmButton: false,
                width: 'auto',
                padding: '1em',
                background: '#fff',
                backdrop: `rgba(0,0,0,0.8)`
            });
        }

        function data(id,type, callback){
            $.ajax({
                url: "/approve/data/"+type,
                headers:{ 'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content') },
                method: 'post',
                data:{'id':id},
                success:function(res){
                    callback(res);
                },
            });
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'OK',
                borderRadius: '16px'
            });
        @endif

        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda akan membatalkan/menghapus pengajuan cuti ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                borderRadius: '16px'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
    @endsection
</x-main-layout>
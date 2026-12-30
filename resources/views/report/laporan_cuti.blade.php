<x-main-layout>

@section('css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .dashboard-wrapper {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        
        .card-custom {
            background-color: #ffffff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .form-control-custom, .form-select-custom {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 10px 15px;
            font-size: 0.95rem;
            color: #4a5568;
            transition: all 0.2s;
        }

        .form-control-custom:focus, .form-select-custom:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
            outline: none;
        }

        .table-custom th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 15px;
            border-bottom: 2px solid #e2e8f0;
        }

        .table-custom td {
            padding: 15px;
            vertical-align: middle;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .badge-cuti {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Tambahan Style untuk List di dalam Modal */
        .list-detail-cuti li {
            padding: 12px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px dashed #e2e8f0;
        }
        .list-detail-cuti li:last-child {
            border-bottom: none;
        }
    </style>
@endsection

<div class="py-4 dashboard-wrapper">
    <div class="container-fluid">
        
        <!-- Header -->
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-1">Data Kuota Cuti Karyawan</h4>
            <p class="text-muted small">Kelola dan pantau sisa jatah cuti tahunan karyawan.</p>
        </div>

        <!-- Filter Card -->
        <div class="card-custom p-4 mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted">Cari Nama</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bx bx-search text-muted"></i></span>
                        <input type="text" id="searchName" class="form-control form-control-custom border-start-0 ps-0" placeholder="Ketik nama karyawan...">
                    </div>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">Tahun</label>
                    <select id="filterYear" class="form-select form-select-custom">
                        <!-- Akan diisi otomatis oleh JavaScript -->
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">Unit / Departemen</label>
                    <select id="filterUnit" class="form-select form-select-custom">
                        <option value="">Semua Unit</option>
                        @foreach ($unit as $item)
                            <option value="{{$item->id}}">{{$item->name}}</option> 
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100 rounded-3 py-2 fw-semibold shadow-sm d-flex justify-content-center align-items-center gap-2" onclick="loadDataCuti()">
                        <i class="bx bx-filter-alt"></i> Terapkan
                    </button>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card-custom overflow-hidden">
            <div class="table-responsive">
                <table class="table table-custom mb-0 table-hover">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">#</th>
                            <th width="30%">Nama Karyawan</th>
                            <th width="25%">Unit Kerja</th>
                            <th width="10%" class="text-center">Jatah Cuti</th>
                            <th width="15%" class="text-center">Digunakan</th>
                            <th width="15%" class="text-center">Sisa Cuti</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <!-- Data render by AJAX -->
                    </tbody>
                </table>
            </div>
            
            <div id="loadingState" class="text-center py-5 d-none">
                <div class="spinner-border text-primary mb-2" role="status"></div>
                <p class="text-muted small mb-0">Memuat data cuti...</p>
            </div>
            
            <div id="emptyState" class="text-center py-5 d-none">
                <div class="d-inline-flex bg-light text-muted rounded-circle p-4 mb-3">
                    <i class="bx bx-folder-open" style="font-size: 40px;"></i>
                </div>
                <h6 class="fw-bold text-dark">Data Tidak Ditemukan</h6>
                <p class="text-muted small mb-0">Cobalah mengubah filter pencarian Anda.</p>
            </div>
        </div>

    </div>
</div>

<!-- ============================================== -->
<!-- MODAL DETAIL CUTI -->
<!-- ============================================== -->
<div class="modal fade" id="modalDetailCuti" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered"> <!-- Dibuat agak lebar -->
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bx bx-calendar-event fs-4"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0">Detail Cuti</h6>
                        <span class="text-muted" style="font-size: 0.8rem;" id="modalTahunCuti">Tahun 2024</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body px-4 pt-4">
                <div class="text-center mb-4">
                    <h6 class="fw-bold text-dark mb-1" id="mdlNama">-</h6>
                    <span class="badge bg-light text-secondary border px-2 py-1" id="mdlUnit">-</span>
                </div>

                <ul class="list-unstyled list-detail-cuti mb-4 small bg-light p-3 rounded-3 border">
                    <li>
                        <span class="text-muted fw-medium">Total Jatah Cuti</span>
                        <span class="fw-bold text-dark" id="mdlJatah">-</span>
                    </li>
                    <li>
                        <span class="text-muted fw-medium">Telah Digunakan</span>
                        <span class="fw-bold text-danger" id="mdlDigunakan">-</span>
                    </li>
                    <li>
                        <span class="text-muted fw-medium">Sisa Cuti Tersedia</span>
                        <span class="fw-bold text-success" id="mdlSisa">-</span>
                    </li>
                </ul>

                <!-- TAMBAHAN: Riwayat Cuti -->
                <h6 class="fw-bold text-dark mb-2" style="font-size: 0.9rem;">
                    <i class="bx bx-history text-primary me-1"></i> Riwayat Tanggal Cuti
                </h6>
                <div class="table-responsive" style="max-height: 250px; overflow-y: auto; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <table class="table table-sm table-hover mb-0" style="font-size: 0.85rem;">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="text-center py-2" width="15%">No</th>
                                <th class="py-2">Tanggal Cuti</th>
                            </tr>
                        </thead>
                        <tbody id="mdlRiwayatCuti">
                            <!-- Di-render oleh Javascript -->
                        </tbody>
                    </table>
                </div>

            </div>
            
            <div class="modal-footer border-top-0 pb-4 px-4">
                <button type="button" class="btn btn-light w-100 rounded-pill fw-medium" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@section('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        function initYearFilter() {
            const currentYear = new Date().getFullYear();
            const selectYear = $('#filterYear');
            
            for (let year = currentYear - 2; year <= currentYear + 1; year++) {
                let isSelected = (year === currentYear) ? 'selected' : '';
                selectYear.append(`<option value="${year}" ${isSelected}>${year}</option>`);
            }
        }

        function loadDataCuti() {
            $('#tableBody').empty();
            $('#emptyState').addClass('d-none');
            $('#loadingState').removeClass('d-none');

            let searchParams = {
                name: $('#searchName').val(),
                year: $('#filterYear').val() || new Date().getFullYear(),
                unit: $('#filterUnit').val()
            };

            $.ajax({
                url: '/laporan/list_sisacuti', 
                method: 'GET',
                data: searchParams,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#loadingState').addClass('d-none');
                    let data = response.data; 
                    
                    if (data && data.length > 0) {
                        let html = '';
                        $.each(data, function(index, item) {
                            
                            let sisaCutiClass = 'bg-success bg-opacity-10 text-success';
                            if (item.sisa_cuti <= 0) {
                                sisaCutiClass = 'bg-danger bg-opacity-10 text-danger';
                            } else if (item.sisa_cuti <= 3) {
                                sisaCutiClass = 'bg-warning bg-opacity-10 text-warning';
                            }

                            // [PERBAIKAN] Gunakan JSON.stringify lalu ubah ke base64
                            // encodeURIComponent digunakan agar karakter spesial (spasi, nama dengan tanda kutip) aman saat di btoa()
                            let encrypt = btoa(encodeURIComponent(JSON.stringify(item))); 

                            html += `
                                <tr>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-light border shadow-sm rounded-circle" onclick="showDetailCuti('${encrypt}')" title="Lihat Detail">
                                            <i class="bx bx-list-ul"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; font-size: 14px;">
                                                ${item.nama.charAt(0).toUpperCase()}
                                            </div>
                                            <span class="fw-semibold text-dark">${item.nama}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-secondary border px-2 py-1"><i class="bx bx-building-house me-1"></i>${item.unit}</span>
                                    </td>
                                    <td class="text-center fw-medium">${item.jatah_cuti} Hari</td>
                                    <td class="text-center">
                                        <span class="badge-cuti ${sisaCutiClass}">${item.digunakan} Hari</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge-cuti ${sisaCutiClass}">${item.sisa_cuti} Hari</span>
                                    </td>
                                </tr>
                            `;
                        });
                        $('#tableBody').html(html);
                    } else {
                        $('#emptyState').removeClass('d-none');
                    }
                },
                error: function(xhr) {
                    $('#loadingState').addClass('d-none');
                    $('#tableBody').html(`
                        <tr>
                            <td colspan="6" class="text-center text-danger py-4">
                                <i class="bx bx-error-circle fs-4 mb-2 d-block"></i>
                                Gagal mengambil data server. Periksa koneksi atau route Anda.
                            </td>
                        </tr>
                    `);
                }
            });
        }

        // ==========================================
        // FUNGSI UNTUK MENAMPILKAN MODAL DETAIL
        // ==========================================
        function showDetailCuti(encryptedData) {
            try {
                // Decode base64 dan kembalikan karakter spesialnya
                let decodedStr = decodeURIComponent(atob(encryptedData));
                let item = JSON.parse(decodedStr);

                // Set Data ke dalam element Modal
                $('#modalTahunCuti').text('Tahun ' + ($('#filterYear').val() || new Date().getFullYear()));
                $('#mdlNama').text(item.nama);
                $('#mdlUnit').text(item.unit);
                $('#mdlJatah').text(item.jatah_cuti + ' Hari');
                $('#mdlDigunakan').text(item.digunakan + ' Hari');
                $('#mdlSisa').text(item.sisa_cuti + ' Hari');

                // Render Array Riwayat Cuti
                let riwayatHtml = '';
                
                if (item.cuti && item.cuti.length > 0) {
                    // Looping array "cuti" dari JSON
                    $.each(item.cuti, function(index, c) {
                        // Format tanggal dari "2026-01-19" menjadi "19 Januari 2026"
                        let dateObj = new Date(c.tanggal_cuti);
                        let formattedDate = dateObj.toLocaleDateString('id-ID', { 
                            day: '2-digit', 
                            month: 'long', 
                            year: 'numeric' 
                        });

                        riwayatHtml += `
                            <tr>
                                <td class="text-center py-2 text-muted">${index + 1}</td>
                                <td class="py-2 fw-medium text-dark">
                                    <i class="bx bx-calendar me-2 text-secondary"></i> ${formattedDate}
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    // Jika array cuti kosong
                    riwayatHtml = `
                        <tr>
                            <td colspan="2" class="text-center py-4 text-muted">
                                <i class="bx bx-info-circle mb-1 d-block fs-5"></i>
                                Belum ada riwayat cuti
                            </td>
                        </tr>
                    `;
                }
                
                // Masukkan HTML riwayat ke dalam tabel di modal
                $('#mdlRiwayatCuti').html(riwayatHtml);

                // Tampilkan Modal
                $('#modalDetailCuti').modal('show');
            } catch (e) {
                console.error("Gagal parse data detail cuti", e);
                alert("Terjadi kesalahan saat membaca detail data karyawan.");
            }
        }

        $(document).ready(function() {
            initYearFilter();
            loadDataCuti(); 

            $('#searchName').on('keypress', function(e) {
                if (e.which == 13) {
                    loadDataCuti();
                }
            });
            
            $('#filterYear, #filterUnit').on('change', function() {
                loadDataCuti();
            });
        });
    </script>
@endsection

</x-main-layout>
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

            /* --- Card & Table Styling --- */
            .card-clean {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
                overflow: hidden;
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

            /* --- Custom Input & Select --- */
            .form-select-custom {
                border-radius: 10px;
                border: 1px solid #cbd5e1;
                padding: 0.5rem 1rem;
                font-size: 0.95rem;
                background-color: #ffffff;
                color: #334155;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.2s;
            }
            .form-select-custom:focus {
                border-color: #3b82f6;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
                outline: none;
            }

            /* --- Schedule Timeline Styling (Modal) --- */
            .schedule-user-row {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                padding: 1.2rem;
                margin-bottom: 1.5rem;
                transition: transform 0.2s;
            }
            .schedule-user-row:hover {
                border-color: #cbd5e1;
                box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            }

            .shift-card {
                background-color: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                padding: 0.6rem;
                text-align: center;
                min-width: 95px;
                flex-shrink: 0;
                transition: background-color 0.2s;
            }
            .shift-card:hover {
                background-color: #f1f5f9;
                border-color: #cbd5e1;
            }

            /* Custom Horizontal Scrollbar */
            .custom-scrollbar::-webkit-scrollbar {
                height: 6px;
            }
            .custom-scrollbar::-webkit-scrollbar-track {
                background: #f1f5f9;
                border-radius: 10px;
            }
            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 10px;
            }
            .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                background: #94a3b8;
            }

            /* Datatables Override */
            .dataTables_wrapper .dataTables_filter input { border: 1px solid #cbd5e1; border-radius: 8px; padding: 5px 12px; outline: none; margin-left: 10px; }
            .dataTables_wrapper .dataTables_length select { border: 1px solid #cbd5e1; border-radius: 6px; padding: 3px; }
        </style>
    @endsection

    <div class="py-4 main-wrapper">
        <div class="container-fluid" style="max-width: 1200px; margin: 0 auto;">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 mb-2 fw-semibold">WORK SCHEDULE</span>
                    <h3 class="fw-bold text-dark mb-1">Jadwal Karyawan 🗓️</h3>
                    <p class="text-muted small mb-0">Atur shift dan pantau jadwal kerja seluruh karyawan.</p>
                </div>
                <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" onclick="showModal()">
                    <i class="bx bx-calendar-event me-1"></i> Lihat Semua Jadwal
                </button>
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
                                    <th>Unit / Departemen</th>
                                    <th class="text-center" width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($worksheadules as $x => $item)
                                    <tr>
                                        <td class="text-muted fw-medium">{{ $x + 1 }}</td>
                                        <td class="fw-bold text-dark">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center" style="width: 35px; height: 35px;">
                                                    {{ strtoupper(substr($item->name, 0, 1)) }}
                                                </div>
                                                {{ $item->name }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-medium">
                                                <i class="bx bx-building-house text-muted me-1"></i> {{ $item->Unit }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="/pilihjamkerja/{{$item->uuid}}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-medium">
                                                <i class="bx bx-edit-alt me-1"></i> Atur Jadwal
                                            </a>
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

    <div class="modal fade" id="modalShow" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                
                <div class="modal-header border-bottom border-light px-4 py-3 bg-light" style="border-radius: 16px 16px 0 0;">
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0"><i class="bx bx-calendar text-primary me-2"></i>Jadwal Keseluruhan</h5>
                        <small class="text-muted">Pantau shift karyawan berdasarkan bulan dan tahun.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4 bg-white">
                    
                    <div class="d-flex flex-wrap align-items-end gap-3 mb-4 bg-f8fafc p-3 rounded-4 border border-light">
                        <div>
                            <label class="form-label text-muted small fw-bold mb-1">Bulan</label>
                            <select class="form-select-custom" name="month" id="month" onchange="getSchedule()">
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}" {{ $m == date('m') ? 'selected' : '' }}>
                                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="form-label text-muted small fw-bold mb-1">Tahun</label>
                            <select class="form-select-custom" name="year" id="year" onchange="getSchedule()">
                                </select>
                        </div>
                    </div>

                    <div id="scheduleContainer">
                        <div class="text-center py-5" id="scheduleLoading">
                            <div class="spinner-border text-primary mb-3" role="status"></div>
                            <h6 class="text-muted fw-medium">Memuat jadwal...</h6>
                        </div>
                        
                        <div id="scheduleData" class="d-none"></div>
                    </div>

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
                // Render Option Tahun
                const startYear = new Date().getFullYear();
                const endYear = startYear + 1; // Tahun ini + 1 tahun ke depan
                const selectYear = $('#year');
                
                for (let year = startYear - 1; year <= endYear; year++) { // Menampilkan 1 tahun ke belakang juga
                    selectYear.append(new Option(year, year, false, year === startYear));
                }

                // Inisialisasi DataTable
                $('#datatable').DataTable({
                    pageLength: 10,
                    language: {
                        search: "Cari Karyawan:",
                        lengthMenu: "Tampil _MENU_ data",
                        info: "Menampilkan _START_ - _END_ dari _TOTAL_ karyawan",
                        paginate: { next: "Lanjut", previous: "Kembali" }
                    }
                });

                @if(session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: '{{ session('success') }}',
                        confirmButtonColor: '#3b82f6',
                        borderRadius: '16px'
                    });
                @endif
            });

            // Trigger Modal
            function showModal(){
                $('#modalShow').modal('show');
                getSchedule();
            }

            // Fungsi Utama Load Data
            function getSchedule(){
                let month = $('#month').val();
                let year = $('#year').val();
                
                // Animasi Loading
                $('#scheduleData').addClass('d-none');
                $('#scheduleLoading').removeClass('d-none');

                getAllSchedule(`${year}-${month}`, function(res) {
                    
                    let htmlUser = '';
                    
                    if(res.length === 0) {
                        htmlUser = `
                        <div class="text-center py-5 border rounded-4 bg-light">
                            <i class='bx bx-calendar-x text-muted mb-2' style="font-size: 3rem;"></i>
                            <h6 class="fw-bold text-dark">Data Tidak Ditemukan</h6>
                            <p class="text-muted small mb-0">Belum ada jadwal yang diatur untuk periode ini.</p>
                        </div>`;
                    } else {
                        // Looping Karyawan
                        $.each(res, function(x, val) {
                            
                            let htmlShift = '';
                            
                            if(val.work_schedule.length > 0) {
                                // Looping Jadwal/Shift per karyawan
                                $.each(val.work_schedule, function(idx, sc) {
                                    // Ekstrak tanggal saja (Misal "2026-03-24" -> "24")
                                    let dateOnly = sc.tanggal.split('-')[2];
                                    
                                    htmlShift += `
                                    <div class="shift-card">
                                        <span class="d-block text-muted fw-medium" style="font-size: 0.7rem; text-transform: uppercase;">${daysName(sc.tanggal)}</span>
                                        <span class="d-block fw-bold text-dark mb-1" style="font-size: 1.1rem;">${dateOnly}</span>
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle w-100 text-truncate" style="font-size: 0.7rem; padding: 0.4rem;" title="${sc.shift_schedule.name}">
                                            ${sc.shift_schedule.name}
                                        </span>
                                    </div>`;
                                });
                            } else {
                                htmlShift = `
                                <div class="d-flex align-items-center justify-content-center w-100 text-muted small p-3 border border-dashed rounded-3 bg-light">
                                    <i class="bx bx-info-circle me-1"></i> Belum ada jadwal di set
                                </div>`;
                            }

                            // Gabungkan ke Kartu Karyawan
                            htmlUser += `
                            <div class="schedule-user-row">
                                <div class="d-flex align-items-center mb-3 pb-3 border-bottom border-light">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 45px; height: 45px; font-weight: bold;">
                                        ${val.name.charAt(0).toUpperCase()}
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0">${val.name}</h6>
                                        <small class="text-muted"><i class="bx bx-building-house me-1"></i>${val.unit.name}</small>
                                    </div>
                                </div>
                                
                                <div class="d-flex overflow-auto pb-2 custom-scrollbar" style="gap: 12px;">
                                    ${htmlShift}
                                </div>
                            </div>`;
                        });
                    }

                    // Tampilkan Hasil
                    $('#scheduleData').html(htmlUser);
                    $('#scheduleLoading').addClass('d-none');
                    $('#scheduleData').removeClass('d-none');
                });
            }

            // Fetch AJAX
            function getAllSchedule(period, callback){
                $.ajax({
                    url: "/schedule/all/" + period,
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        return callback(data);
                    },
                    error: function(err) {
                        console.log(err);
                        $('#scheduleLoading').html('<span class="text-danger fw-medium"><i class="bx bx-error-circle"></i> Gagal mengambil data.</span>');
                    }
                });
            }

            // Helper: Format Nama Hari
            function daysName(value) {
                const days = ["Min", "Sen", "Sel", "Rab", "Kam", "Jum", "Sab"];
                const date = new Date(value);
                // Jika invalid date, kembalikan '-'
                if(isNaN(date.getTime())) return '-'; 
                return days[date.getDay()];
            }
        </script>
    @endsection
</x-main-layout>
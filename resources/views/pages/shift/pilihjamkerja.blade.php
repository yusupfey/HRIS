<x-main-layout>
    @section('css')
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('plugin/datetimepicker/datepicker.css') }}">
        
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif !important;
                background-color: #f4f7fe;
            }

            .main-wrapper {
                min-height: 100vh;
                padding-bottom: 3rem;
            }

            /* --- Card Clean --- */
            .card-clean {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
            }

            /* --- Custom Input & Select --- */
            .form-label { font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem; }
            .form-select-custom {
                border-radius: 10px; border: 1px solid #cbd5e1; padding: 0.6rem 1rem;
                font-size: 0.95rem; background-color: #f8fafc; color: #334155;
                font-weight: 500; cursor: pointer; transition: all 0.2s; width: 100%;
            }
            .form-select-custom:focus {
                border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); outline: none; background-color: #ffffff;
            }

            /* --- Status Badge --- */
            .status-box {
                border-radius: 12px; padding: 1rem; display: flex; align-items: center; gap: 12px;
                margin-top: 1.5rem; border: 1px dashed #cbd5e1;
            }

            /* --- Table Layout for Schedule Input --- */
            .table-schedule { border-collapse: separate; border-spacing: 0; width: 100%; }
            .table-schedule th {
                background-color: #f8fafc; color: #64748b; font-weight: 600; font-size: 0.85rem;
                text-transform: uppercase; letter-spacing: 0.5px; padding: 1rem;
                border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 10;
            }
            .table-schedule td {
                padding: 0.8rem 1rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle;
            }
            
            /* Custom input group inside table */
            .input-group-schedule { display: flex; align-items: stretch; border-radius: 8px; overflow: hidden; border: 1px solid #cbd5e1; }
            .input-group-schedule .input-label {
                background-color: #f8fafc; color: #475569; font-size: 0.85rem; font-weight: 600;
                padding: 0.5rem 0.8rem; border-right: 1px solid #cbd5e1; display: flex; align-items: center; justify-content: center; min-width: 80px; text-transform: uppercase;
            }
            .input-group-schedule input, .input-group-schedule select {
                border: none; padding: 0.5rem 0.8rem; flex-grow: 1; font-size: 0.9rem; background: #ffffff;
            }
            .input-group-schedule input:focus, .input-group-schedule select:focus { outline: none; box-shadow: inset 0 0 0 2px #3b82f6; }
            
            /* Hari Minggu (Sunday) Highlight */
            .is-sunday { background-color: #fff1f2 !important; border-color: #fecdd3 !important; }
            .is-sunday .input-label { background-color: #ffe4e6 !important; color: #e11d48 !important; border-right-color: #fecdd3 !important; }

        </style>
    @endsection

    <div class="py-4 main-wrapper">
        <div class="container-fluid" style="max-width: 1200px; margin: 0 auto;">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 mb-2 fw-semibold">SETTING SHIFT</span>
                    <h3 class="fw-bold text-dark mb-1">Pengaturan Jadwal Kerja ⚙️</h3>
                    <p class="text-muted small mb-0">Tentukan shift bulanan untuk karyawan yang dipilih.</p>
                </div>
                <button onclick="window.history.back()" class="btn btn-light border shadow-sm rounded-pill px-4 fw-medium text-muted">
                    <i class="bx bx-arrow-back me-1"></i> Kembali
                </button>
            </div>

            <form action="/jadwalkerja/proses/input" method="post" id="formJadwal">
                @csrf
                <input type="hidden" name="uuid" value="{{ Request::segment(2) }}">

                <div class="row g-4">
                    
                    <div class="col-lg-4">
                        <div class="card-clean p-4 sticky-top" style="top: 20px;">
                            <h6 class="fw-bold text-dark mb-4 border-bottom pb-3"><i class="bx bx-calendar-edit text-primary me-2"></i>Periode Penjadwalan</h6>
                            
                            <div class="mb-3">
                                <label class="form-label">Tahun</label>
                                <select class="form-select-custom" name="year" id="year" onchange="CountDayInMonth()">
                                    </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Bulan</label>
                                <select class="form-select-custom" name="month" id="month" onchange="CountDayInMonth()">
                                    @for ($m = 1; $m <= 12; $m++)
                                        <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}" {{ $m == date('m') ? 'selected' : '' }}>
                                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <div id="scIsExist">
                                </div>

                            <div class="mt-4 pt-3 border-top">
                                <button type="button" class="btn btn-primary w-100 rounded-pill fw-bold py-2 shadow-sm d-flex align-items-center justify-content-center" onclick="submitForm()">
                                    <i class="bx bx-save me-2 fs-5"></i> Simpan Jadwal Shift
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="card-clean h-100 d-flex flex-column">
                            <div class="table-responsive flex-grow-1" style="max-height: 75vh; overflow-y: auto;">
                                <table class="table table-schedule mb-0" id="scheduleTable">
                                    <thead>
                                        <tr>
                                            <th width="40%"><i class="bx bx-calendar me-1"></i> Hari & Tanggal</th>
                                            <th width="60%"><i class="bx bx-time me-1"></i> Penugasan Shift</th>
                                        </tr>
                                    </thead>
                                    <tbody id="targetForm">
                                        <tr>
                                            <td colspan="2" class="text-center py-5 text-muted">
                                                <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div> Memuat pengaturan...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </form>
            
        </div>
    </div>

    @section('js')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="{{ asset('plugin/datetimepicker/bootstrap-datepicker.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            let shift = JSON.parse(`{!! $shift !!}`);

            $(document).ready(function() {
                // Populate Year Select Option
                const startYear = new Date().getFullYear() - 1; // 1 tahun ke belakang
                const endYear = startYear + 2; // 1 tahun ke depan
                const selectYear = $('#year');

                for (let year = startYear; year <= endYear; year++) {
                    let isCurrentYear = year === new Date().getFullYear();
                    selectYear.append(new Option(year, year, false, isCurrentYear));
                }

                // Run pertama kali saat halaman dimuat
                setTimeout(CountDayInMonth, 100);
            });

            // Helper Jumlah Hari
            function daysInMonth(month, year) {
                return new Date(year, month, 0).getDate();
            }

            // Helper Nama Hari Indonesia
            function daysName(value){
                const days = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
                const date = new Date(value);
                return days[date.getDay()];
            }

            // AJAX Load Jadwal & Generate Form
            function CountDayInMonth() {
                let month = $('#month').val();
                let year = $('#year').val();
                let days = daysInMonth(month, year);
                let uuid = $('input[name="uuid"]').val();
                let token = $('meta[name="csrf-token"]').attr('content');

                // Tampilkan Loading
                $('#targetForm').html('<tr><td colspan="2" class="text-center py-5 text-muted"><div class="spinner-border text-primary spinner-border-sm me-2"></div> Menyiapkan form kalender...</td></tr>');
                $('#scIsExist').html('<div class="status-box bg-light"><div class="spinner-border text-primary spinner-border-sm"></div> Memeriksa status...</div>');

                $.ajax({
                    url: "/getjamkerja",
                    method: 'post',
                    headers: { 'X-CSRF-TOKEN': token },
                    data: { uuid: uuid, year: year, month: month },
                    success: function(res) {
                        let htmlForm = '';

                        // Ekstrak data dari response Controller
                        let dataJadwal = res.schedule !== undefined ? res.schedule : res; 
                        let dataCuti = res.cuti !== undefined ? res.cuti : [];

                        // Kumpulkan semua tanggal cuti ke dalam array
                        let cutiDates = [];
                        if(dataCuti && dataCuti.length > 0) {
                            dataCuti.forEach(item => {
                                if(item.tanggal_cuti) { // Sesuaikan jika namanya 'tanggal'
                                    cutiDates.push(item.tanggal_cuti);
                                }
                            });
                        }
                        
                        // =======================================================
                        // JIKA JADWAL SUDAH ADA DI DATABASE (EDIT MODE)
                        // =======================================================
                        if (dataJadwal.length > 0) {
                            
                            $.each(dataJadwal, function(x, item) {
                                let dayName = daysName(item.tanggal);
                                
                                // 1. Apakah di database sudah berstatus Cuti? (ID 7)
                                let isSavedAsCuti = (item.shift_id == 7);
                                
                                // 2. Deteksi Cuti Dadakan: Di DB bukan Cuti, tapi tanggalnya ada di tabel Cuti
                                let isCutiDadakan = (!isSavedAsCuti && cutiDates.includes(item.tanggal));
                                
                                let isSundayClass = (dayName === 'Minggu' || isSavedAsCuti) ? 'is-sunday' : '';
                                
                                let options = '';
                                $.each(shift, function(x, value) {
                                    // PENTING: Nilai terpilih HARUS mengikuti data asli database
                                    options += `<option value="${value.id}" ${item.shift_id === value.id ? 'selected' : ''}>${value.name}</option>`;
                                });

                                // Notifikasi visual di bawah tanggal jika ada Cuti Dadakan
                                let alertDadakan = isCutiDadakan 
                                    ? `<div class="text-warning small mt-1 fw-bold" style="font-size: 0.75rem;"><i class="bx bx-error-circle"></i> Terdapat Cuti disetujui di hari ini!</div>` 
                                    : '';
                            
                                htmlForm += `
                                    <tr>
                                        <td>
                                            <div class="input-group-schedule ${isSundayClass}">
                                                <div class="input-label">${dayName}</div>
                                                <input type="date" name="tanggal[]" value="${item.tanggal}" readonly style="pointer-events: none; background: transparent;">
                                            </div>
                                            ${alertDadakan}
                                        </td>
                                        <td>
                                            <div class="input-group-schedule ${isSavedAsCuti ? 'border-danger' : (isCutiDadakan ? 'border-warning' : '')}">
                                                <div class="input-label ${isSavedAsCuti ? 'bg-danger text-white border-danger' : (isCutiDadakan ? 'bg-warning text-dark border-warning' : 'bg-light')}">
                                                    <i class="bx ${isSavedAsCuti ? 'bx-bed' : (isCutiDadakan ? 'bx-error' : 'bx-time')} fs-6"></i>
                                                </div>
                                                <select name="shift[]" class="fw-medium ${isSavedAsCuti ? 'text-danger fw-bold' : ''}">${options}</select>
                                            </div>
                                        </td>
                                    </tr>
                                `;
                            });

                            $('#scIsExist').html(`
                                <div class="status-box" style="background-color: #f0fdf4; border-color: #bbf7d0;">
                                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; flex-shrink: 0;"><i class="bx bx-check fs-5"></i></div>
                                    <div>
                                        <h6 class="fw-bold text-success mb-0" style="font-size: 0.9rem;">Jadwal Sudah Dibuat</h6>
                                        <small class="text-success" style="opacity: 0.8;">Anda sedang dalam mode ubah/edit.</small>
                                    </div>
                                </div>
                            `);

                        // =======================================================
                        // JIKA JADWAL BELUM ADA (CREATE MODE)
                        // =======================================================
                        } else {
                            for (let index = 0; index < days; index++) {
                                let date = index + 1;
                                let strDate = date < 10 ? '0' + date : date;
                                let generateDate = `${year}-${month}-${strDate}`;
                                
                                // Deteksi Hari & Status Cuti
                                let d = new Date(generateDate);
                                let dayName = daysName(generateDate);
                                let isCuti = cutiDates.includes(generateDate); // Cek apakah tgl ini ada di tabel cuti
                                
                                let isSundayClass = (dayName === 'Minggu' || isCuti) ? 'is-sunday' : '';

                                // Generate Opsi Shift 
                                let options = '';
                                $.each(shift, function(x, value) {
                                    let isSelected = '';
                                    
                                    // 1. Jika tanggal ini adalah tanggal cuti, PAKSA ID 7 (Cuti)
                                    if (isCuti && value.id === 7) {
                                        isSelected = 'selected';
                                    } 
                                    // 2. Jika bukan cuti tapi hari Minggu, PAKSA ID 4 (Libur/Off)
                                    else if (!isCuti && dayName === 'Minggu' && value.id === 4) {
                                        isSelected = 'selected';
                                    }

                                    options += `<option value="${value.id}" ${isSelected}>${value.name}</option>`;
                                });
                                
                                htmlForm += `
                                    <tr>
                                        <td>
                                            <div class="input-group-schedule ${isSundayClass}">
                                                <div class="input-label">${dayName}</div>
                                                <input type="date" name="tanggal[]" value="${generateDate}" readonly style="pointer-events: none; background: transparent;">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group-schedule ${isCuti ? 'border-danger' : ''}">
                                                <div class="input-label ${isCuti ? 'bg-danger text-white border-danger' : 'bg-light'}">
                                                    <i class="bx ${isCuti ? 'bx-bed' : 'bx-time'} fs-6"></i>
                                                </div>
                                                <select name="shift[]" class="fw-medium ${isCuti ? 'text-danger fw-bold' : ''}">${options}</select>
                                            </div>
                                        </td>
                                    </tr>
                                `;
                            }

                            $('#scIsExist').html(`
                                <div class="status-box" style="background-color: #fffbeb; border-color: #fde68a;">
                                    <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; flex-shrink: 0;"><i class="bx bx-info-circle fs-5"></i></div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0" style="font-size: 0.9rem;">Jadwal Belum Dibuat</h6>
                                        <small class="text-dark" style="opacity: 0.8;">Silakan atur shift untuk bulan ini.</small>
                                    </div>
                                </div>
                            `);
                        }

                        // Tempel HTML ke tbody
                        $('#targetForm').html(htmlForm);
                    },
                    error: function(xhr) {
                        $('#targetForm').html(`<tr><td colspan="2" class="text-center py-4 text-danger"><i class="bx bx-error-circle me-1"></i> Gagal memuat data dari server. (${xhr.status})</td></tr>`);
                        $('#scIsExist').html('');
                    }
                });
            }

            // Fungsi Submit Form yang elegan
            function submitForm() {
                Swal.fire({
                    title: 'Simpan Jadwal?',
                    text: "Pastikan shift yang Anda pilih sudah sesuai.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#94a3b8',
                    confirmButtonText: 'Ya, Simpan!',
                    cancelButtonText: 'Batal',
                    borderRadius: '16px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Menyimpan...',
                            allowOutsideClick: false,
                            didOpen: () => { Swal.showLoading(); }
                        });
                        $('#formJadwal').submit();
                    }
                });
            }

            // Notifikasi sukses (Jika ada session dari Controller)
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#10b981',
                    borderRadius: '16px'
                });
            @endif
        </script>
    @endsection
</x-main-layout>
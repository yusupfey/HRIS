<x-main-layout>
    @section('css')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css"/>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
            
            body {
                background-color: #f4f7fe;
                font-family: 'Plus Jakarta Sans', sans-serif !important;
            }
            
            .dashboard-container {
                padding: 2rem 1rem;
            }

            /* --- Card Clean SaaS --- */
            .card-clean {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
                overflow: hidden;
                margin-bottom: 1.5rem;
            }

            /* --- Badge Status --- */
            .badge-soft-success { background-color: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0; }
            .badge-soft-danger { background-color: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }
            .badge-soft-primary { background-color: #dbeafe; color: #2563eb; border: 1px solid #bfdbfe; }

            /* --- Upload Area Dashed --- */
            .upload-area {
                border: 2px dashed #cbd5e1;
                border-radius: 12px;
                padding: 2rem;
                text-align: center;
                background-color: #f8fafc;
                transition: all 0.2s;
                cursor: pointer;
            }
            .upload-area:hover {
                border-color: #3b82f6;
                background-color: #eff6ff;
            }

            /* --- Table Custom --- */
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

            /* --- Buttons --- */
            .btn-action {
                width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;
                border-radius: 8px; transition: transform 0.2s; border: none; cursor: pointer;
            }
            .btn-action:hover { transform: translateY(-2px); }
            .btn-act-upload { background-color: #eff6ff; color: #2563eb; }
            .btn-act-view { background-color: #f0fdf4; color: #16a34a; }

            .dataTables_wrapper .dataTables_filter input {
                border: 1px solid #cbd5e1; border-radius: 8px; padding: 5px 12px; outline: none;
            }
        </style>
    @endsection

    <div class="dashboard-container">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <p class="text-primary fw-bold mb-1" style="font-size: 0.85rem; letter-spacing: 0.5px;">KEUANGAN & KOMPENSASI</p>
                <h2 class="fw-bold text-dark mb-0">Manajemen Payroll 💰</h2>
                <p class="text-muted fw-medium mt-1 mb-0">Kelola periode penggajian dan distribusi slip gaji karyawan.</p>
            </div>
            <div>
                <button class="btn btn-outline-primary rounded-pill px-4 fw-medium bg-white me-2" onclick="modalMasterPeriode()">
                    <i class="bx bx-calendar-event me-1"></i> Master Periode
                </button>
            </div>
        </div>

        <div class="card card-clean border-0 bg-white">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-5 border-end">
                        <div class="text-muted small fw-medium mb-1">Periode Terpilih</div>
                        
                        <div class="d-flex align-items-center mb-2">
                            <h4 class="fw-bold text-dark mb-0 me-2" id="_periodName">loading ..</h4>
                            <span class="badge badge-soft-primary rounded-pill px-2" id="_status">loading ..</span>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-secondary rounded-pill fw-medium" title="Edit Periode" onclick="editPeriode()">
                                <i class="bx bx-edit-alt me-1"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-outline-danger rounded-pill fw-medium" id="btnSessionPeriod" title="Status Periode" onclick="closeSession()">
                            </button>
                            <button class="btn btn-sm btn-outline-success rounded-pill fw-medium" title="Generate" onclick="handleGeneratePayroll()">
                                <i class="bx bx-refresh-ccw me-1"></i> Generate
                            </button>
                        </div>
                    </div>

                    <div class="col-md-4 ps-md-4 mt-3 mt-md-0">
                        <label class="form-label text-muted small fw-medium">Pilih Periode Penggajian Lainnya</label>
                        <select id="_periodID" onchange="onSelectedPeriod()" class="form-select border-light-subtle shadow-sm rounded-3 w-100">
                            
                        </select>
                    </div>

                    {{-- <div class="col-md-3 text-md-end mt-3 mt-md-0">
                        <button class="btn btn-primary rounded-pill px-4 shadow-sm w-100 w-md-auto">
                            <i class="bx bx-export me-1"></i> Export Data
                        </button>
                    </div> --}}

                </div>
            </div>
        </div>

        <div class="card card-clean">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">Status Slip Gaji Karyawan</h5>
                        <p class="text-muted small mt-1">Periode: <span class="periodName"></span></p>
                    </div>
                    <div class="col-md-4 ps-md-4 mt-3 mt-md-0">
                        <label class="form-label text-muted small fw-medium">Filter Unit</label>
                        <select id="unit_id" onchange="onSelectedUnit()" class="form-select border-light-subtle shadow-sm rounded-3 w-100">
                            <option value="">All Unit</option>
                            @foreach ($units as $unit)
                                <option value="{{$unit->id}}">{{$unit->name}}</option>
                                
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-body px-4 pb-4 pt-2">
                <div class="table-responsive">
                    <table class="table table-custom w-100" id="datatable-payroll">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Karyawan</th>
                                <th>Unit / Posisi</th>
                                <th class="text-center">Status Slip Gaji</th>
                                <th class="text-center">Tanggal Upload</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <div class="modal fade" id="modalPeriode" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-light border-0 px-4 py-3" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                    <h5 class="modal-title fw-bold text-dark"><i class="bx bx-calendar-plus text-primary me-2"></i>Buat Periode Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="#" id="formPeriode">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label text-muted small fw-medium">Name</label>
                                <input type="text" id="name" class="form-control rounded-3" name="name" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-medium">Tanggal Mulai (Cut-off Awal)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bx bx-calendar-event"></i></span>
                                    <input type="date" class="form-control border-start-0 rounded-end-3 px-1" name="start_date" id="start_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-medium">Tanggal Selesai (Cut-off Akhir)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bx bx-calendar-check"></i></span>
                                    <input type="date" class="form-control border-start-0 rounded-end-3 px-1" name="end_date" id="end_date" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-muted small fw-medium">Keterangan (Opsional)</label>
                                <textarea class="form-control rounded-3" name="keterangan" rows="2" id="description" placeholder="Contoh: Cut-off 26 Feb - 25 Mar + Uang Lembur"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4 bg-white" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="button" onclick="handleStore()" class="btn btn-primary rounded-pill px-4">Simpan Periode</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalUpload" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-bottom border-light px-4 py-3" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="bx bx-cloud-upload text-primary me-2 fs-4"></i> Upload Slip Gaji
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="uploadSlip" method="POST" enctype="multipart/form-data">
                    <div class="modal-body p-4 text-center">
                        
                        <div class="mb-4">
                            <p class="text-muted small mb-1">Upload Untuk Karyawan:</p>
                            <h5 class="fw-bold text-dark mb-0" id="namaKaryawanUpload">Nama Karyawan</h5>
                            <span class="badge bg-light text-dark border mt-2" id="idKaryawanUpload">EMP-000</span>
                        </div>

                        <div class="upload-area" onclick="document.getElementById('fileSlip').click()">
                            <i class="bx bxs-file-pdf text-primary mb-2" style="font-size: 3rem;"></i>
                            <h6 class="fw-bold text-dark mb-1">Klik untuk Memilih File</h6>
                            <p class="text-muted small mb-0">Mendukung file PDF atau Image (Maks. 2MB)</p>
                            <input type="file" id="fileSlip" name="file_slip" style="display: none;" accept=".pdf, image/*" required onchange="showFileName(this)">
                        </div>
                        <input type="hidden" id="uuid_payroll">
                        <div id="fileNameDisplay" class="mt-3 text-success fw-medium small" style="display: none;">
                            <i class="bx bx-check-circle me-1"></i> <span id="fileNameText"></span>
                        </div>

                    </div>
                    <div class="modal-footer border-0 px-4 pb-4 justify-content-center">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary rounded-pill px-4 fw-medium shadow-sm" onclick="simpanSlip()">
                            <i class="bx bx-save me-1"></i> Simpan File
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @section('js')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            let unit=null;
            $(document).ready(function() {
                // load periode
                loadPeriods()
            });

            // Trigger Modal Buat Periode Master
            function modalMasterPeriode() {
                $('#modalPeriode').modal('show');
            }

            // Trigger Modal Upload Slip Karyawan
            function modalUploadSlip(value) {
                let data = JSON.parse(atob(value))
                console.log(data);
                
                $('#uploadSlip #namaKaryawanUpload').text(data.employee.name);
                $('#uploadSlip #uuid_payroll').val(data.uuid);
                $('#uploadSlip #idKaryawanUpload').text(data.employee.uuid);
                
                // Reset form file
                $('#fileSlip').val('');
                $('#fileNameDisplay').hide();

                $('#modalUpload').modal('show');
            }

            // Memunculkan nama file saat file dipilih
            function showFileName(input) {
                if (input.files && input.files[0]) {
                    $('#fileNameText').text(input.files[0].name);
                    $('#fileNameDisplay').fadeIn();
                }
            }

            // Simulasi Simpan Slip (Ganti dengan Submit Form Asli)
            function simpanSlip() {
                if(!$('#fileSlip').val()) {
                    Swal.fire('Oops!', 'Pilih file slip gaji terlebih dahulu.', 'warning');
                    return;
                }

                // Tutup modal
                $('#modalUpload').modal('hide');

                // Tampilkan sukses
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Upload!',
                    text: 'Slip gaji telah berhasil didistribusikan ke karyawan.',
                    confirmButtonColor: '#16a34a',
                    borderRadius: '16px'
                });
            }

            // setup master periode
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            function loadPeriods() {
                $.get('/periode', function (res) {
                    let option = '';

                    if (res.data.length > 0) {
                        let last = res.data.length - 1;

                        res.data.forEach((item, x) => {
                            option += `<option value="${item.id}" ${x === last ? "selected" : ''}>${item.name}</option>`;
                        });
                    } else {
                        option = `<option value="">Tidak ada data</option>`;
                    }

                    $('#_periodID').html(option);
                    setTimeout(() => {
                        onSelectedPeriod()
                    }, 200);
                });
            }
            function loadPayrolls() {
                let periodId = $('#_periodID').val();
                
                let table = $('#datatable-payroll');
                if ($.fn.DataTable.isDataTable(table)) {
                    table.DataTable().clear().destroy();
                    table.find('tbody').html(''); // WAJIB
                }
                url = unit != null ? `/payroll/data/${periodId}/${unit}`:'/payroll/data/' + periodId;

                $.ajax({
                    url: url,
                    type: 'GET',
                    cache: false,
                    beforeSend:function(res){
                        showMessage('Mengambil data karyawan', 'loading')
                    },
                    success: function (res) {
                        swal.close();
                        

                        let tableList = '';

                        if (res.data.length > 0) {
                            res.data.forEach((item, x) => {
                                tableList += `
                                    <tr>
                                        <td class="text-muted fw-medium">${x+1}</td>
                                                <td>
                                                    <div class="fw-bold text-dark" style="font-size: 0.95rem;">${item.employee.name}</div>
                                                    <div class="text-muted small"><i class="bx bx-id-card"></i> ${item.uuid}</div>
                                                </td>
                                                <td>${item.unit.name}</td>
                                                <td class="text-center">
                                                    ${item.status == "draft" ? `<span class="badge badge-soft-danger rounded-pill px-3 py-1">${item.status}</span>`:`<span class="badge badge-soft-success rounded-pill px-3 py-1">${item.status}</span>`}
                                                    
                                                </td>
                                                <td class="text-center text-muted">-</td>
                                                <td class="text-center">
                                                    ${
                                                        item.period.status !== 'closed'?
                                                            item.status == 'draft' ?
                                                            `
                                                            <button onclick="modalUploadSlip('${btoa(JSON.stringify(item))}')" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm d-flex justify-content-center align-items-center gap-2">
                                                                <i class="bx bx-cloud-upload"></i> Upload
                                                            </button>
                                                            `
                                                            :
                                                            `
                                                            <div class="d-flex justify-content-center gap-2">
                                                                <a href="/payroll/download/${item.uuid}" target="_blank"  class="btn-action btn-act-view" title="Lihat Slip PDF">
                                                                    <i class="bx bx-show"></i>
                                                                </a>
                                                                <button onclick="modalUploadSlip('${btoa(JSON.stringify(item))}')" class="btn-action btn-act-upload" title="Upload Ulang / Revisi">
                                                                    <i class="bx bx-edit"></i>
                                                                </button>
                                                            </div>
                                                            `
                                                        :
                                                        `-`
                                                    }
                                                </td>
                                    </tr>
                                        `; // tetap pakai template kamu
                            });
                        }

                        $('#datatable-payroll tbody').html(tableList);

                        $('#datatable-payroll').DataTable({
                            pageLength: 10,
                            language: {
                                emptyTable: "Data tidak ditemukan"
                            }
                        });
                    }
                });

            }
            function onSelectedUnit(){
                unit = $('#unit_id').val() == ""?null:$('#unit_id').val();
                loadPayrolls()
            }
            function clearFilterUnit(){
                unit = null;
                $('#unit_id').prop('selectedIndex',0);

            }
            function onSelectedPeriod() {
                $.get('/periode/'+$('#_periodID').val(), function (res) {
                    $('#_periodName').html(res.data.name);
                    $('.periodName').html(res.data.name);
                    $('#_status').html(res.data.status);

                    if(res.data.status =='open'){
                        $('#btnSessionPeriod').removeClass('btn-outline-warning')
                        $('#btnSessionPeriod').addClass('btn-outline-danger')
                        $('#btnSessionPeriod').html(`
                                <i class="bx bx-lock-alt me-1"></i> Tutup Periode
                        `)
                    }else{
                        
                        $('#btnSessionPeriod').addClass('btn-outline-warning')
                        $('#btnSessionPeriod').removeClass('btn-outline-danger')
                        $('#btnSessionPeriod').html(`
                        <i class="bx bx-lock-open-alt me-1"></i> Buka Periode                        `)
                    }
                    clearFilterUnit()
                    loadPayrolls()
                });
            }
            function toggleStatus(id) {
                $.post(`/periods/${id}/status`, function (res) {
                    showMessage(res.message, 'success');
                    loadPeriods();
                    $('#modalPeriode').modal('hide');

                }).fail(function (xhr) {
                    showMessage(xhr.responseJSON.message, 'error');
                });
            }

            function handleStore(){
                let id = $('#period_id').val();
                let url = id ? `/periode/${id}` : '/periode';
                let method = id ? 'put' : 'post';

                $.ajax({
                    url: url,
                    method: method,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        name: $('#formPeriode').find('#name').val(),
                        start_date: $('#formPeriode').find('#start_date').val(),
                        end_date: $('#formPeriode').find('#end_date').val(),
                        description: $('#formPeriode').find('#description').val()
                    },
                    success: function (res) {
                        showMessage(res.message, 'success');
                        resetForm();
                        loadPeriods();
                    },
                    error: function (xhr) {
                        showMessage(xhr.responseJSON.message, 'error');
                    }
                });
            }
            function closeSession(){
                Swal.fire({
                    title: 'Anda Yakin ?',
                    text: `Ingin menutup periode payrol ${$('#_periodName').text()}?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal',
                    borderRadius: '16px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let id = $('#_periodID').val();
                        let url = `/periode/status/`+id;
                        let method = 'post';
        
                        $.ajax({
                            url: url,
                            method: method,
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                status: $('#_status').text(),
                            },
                            success: function (res) {
                                showMessage(res.message, 'success');
                                loadPeriods();
                                
                            },
                            error: function (xhr) {
                                showMessage(xhr.responseJSON.message, 'error');
                            }
                        });
                    }
                })
            }
            function handleGeneratePayroll(){
                Swal.fire({
                    title: 'Anda Yakin ?',
                    text: `Generate payrol ${$('#_periodName').text()}?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal',
                    borderRadius: '16px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let id = $('#_periodID').val();
                        let url = `/payroll/generate/`+id;
                        let method = 'post';
        
                        $.ajax({
                            url: url,
                            method: method,
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                name: $('#_periodID').val(),
                            },
                            beforeSend:function(){
                                showMessage("Sedang Generate Payroll", 'loading');
                            },
                            success: function (res) {
                                showMessage(res.message, 'success');
                                resetForm();
                                loadPeriods();
                            },
                            error: function (xhr) {
                                showMessage(xhr.responseJSON.message, 'error');
                            }
                        });
                    }
                })
            }

            function showMessage(msg, type) {
                // let color = type === 'success' ? 'green' : 'red';
                // alert(msg)
                if(type=='laoding'){
                    Swal.fire({
                        title: 'Processing...',
                        text: msg,
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    })
                }else{
                    Swal.fire({
                        icon: type,
                        title: type,
                        text: msg,
                        showConfirmButton: false,
                        timer: 1500
                    })
                }
                // $('#message').html(`<p style="color:${color}">${msg}</p>`);

                // setTimeout(() => {
                //     $('#message').html('');
                // }, 3000);
            }

            function resetForm() {
                $('#period_id').val('');
                $('#name').val('');
                $('#start_date').val('');
                $('#end_date').val('');
                $('#description').val('');
            }
            function simpanSlip() {

                let file = $('#fileSlip')[0].files[0];
                let uuid = $('#uuid_payroll').val();

                if (!uuid) {
                    showMessage('UUID payroll tidak ditemukan', 'error');
                    return;
                }

                if (!file) {
                    showMessage('Silakan pilih file terlebih dahulu', 'error');
                    return;
                }

                // 🔥 Validasi file
                let allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
                if (!allowedTypes.includes(file.type)) {
                    showMessage('File harus PDF / JPG / PNG', 'error');
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    showMessage('Ukuran file maksimal 2MB', 'error');
                    return;
                }

                let formData = new FormData();
                formData.append('file', file);
                formData.append('_method', 'post'); // kalau pakai update
                formData.append('uuid', uuid); // kalau pakai update

                $.ajax({
                    url: `/payroll/update/${uuid}`,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function () {
                        $('button[onclick="simpanSlip()"]')
                            .prop('disabled', true)
                            .html('<i class="bx bx-loader bx-spin"></i> Upload...');
                    },
                    success: function (res) {
                        showMessage(res.message, 'success');

                        // reset form
                        $('#uploadSlip')[0].reset();
                        $('#fileNameDisplay').hide();

                        // reload table
                        loadPayrolls();

                        // close modal (Bootstrap)
                        $('#uploadSlip').closest('.modal').modal('hide');
                    },
                    error: function (xhr) {
                        let msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                        showMessage(msg, 'error');
                    },
                    complete: function () {
                        $('button[onclick="simpanSlip()"]')
                            .prop('disabled', false)
                            .html('<i class="bx bx-save me-1"></i> Simpan File');
                    }
                });
            }
        </script>
    @endsection
</x-main-layout>
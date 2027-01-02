<x-main-layout>
    @section('css')
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css"/>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        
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
                overflow: hidden;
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

            /* --- Form & Select2 Styling --- */
            .form-label { font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem; }
            .form-control, .form-select, .select2-container--default .select2-selection--single {
                border-radius: 10px; border: 1px solid #cbd5e1; height: 45px; padding: 0.5rem 1rem;
                font-size: 0.95rem; background-color: #f8fafc; display: flex; align-items: center;
            }
            .select2-container--default .select2-selection--single .select2-selection__arrow { height: 43px; right: 10px; }
            .select2-dropdown { border: 1px solid #cbd5e1; border-radius: 10px; overflow: hidden; }

            /* --- Modal Profile Preview --- */
            .profile-preview {
                background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
                border: 1px dashed #cbd5e1;
                border-radius: 16px;
                padding: 1.5rem;
                height: 100%;
            }
            .avatar-wrapper {
                width: 90px; height: 90px; border-radius: 50%; border: 4px solid #eff6ff;
                overflow: hidden; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.1);
                margin: 0 auto 1rem auto; background-color: #f1f5f9; display: flex; align-items: center; justify-content: center;
            }
            .avatar-wrapper img { width: 100%; height: 100%; object-fit: cover; }
            .info-item { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 0.8rem; padding-bottom: 0.8rem; border-bottom: 1px solid #f1f5f9; }
            .info-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
            .info-icon {
                width: 32px; height: 32px; border-radius: 8px; background-color: #eff6ff;
                color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;
            }
            .empty-state { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: #94a3b8; text-align: center; }
            
            /* Datatable overrides */
            .dataTables_wrapper .dataTables_filter input { border: 1px solid #cbd5e1; border-radius: 8px; padding: 5px 12px; outline: none; margin-left: 10px; }
            .dataTables_wrapper .dataTables_length select { border: 1px solid #cbd5e1; border-radius: 6px; padding: 3px; }
        </style>
    @endsection

    <div class="py-4 main-wrapper">
        <div class="container-fluid" style="max-width: 1200px; margin: 0 auto;">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 mb-2 fw-semibold">HRIS DATABASE</span>
                    <h3 class="fw-bold text-dark mb-1">Data Karyawan Aktif 👥</h3>
                    <p class="text-muted small mb-0">Kelola dan sinkronisasi data karyawan Anda.</p>
                </div>
                <button onclick="userForm()" class="btn btn-primary rounded-pill fw-bold shadow-sm px-4">
                    <i class="bx bx-plus me-1"></i> New Employee (Mapping)
                </button>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form id="roleUpdateForm" method="POST" action="{{ route('user.update-roles') }}" class="mb-3">
                @csrf
                <button type="submit" id="saveAllRolesBtn" class="btn btn-primary d-none">
                    <i class="bx bx-save me-1"></i> Simpan Perubahan Role
                </button>
                @foreach ($employees as $employee)
                    <input type="hidden" name="updates[{{ $employee->id }}]" value="{{ $employee->role }}" data-current="{{ $employee->role }}">
                @endforeach
            </form>

            <div class="card-clean">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-custom w-100" id="datatable">
                            <thead>
                                <tr>
                                    <th width="5%">ID</th>
                                    <th>UUID</th>
                                    <th>Nama Karyawan</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Aktif</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($employees as $employee)
                                <tr>
                                    <td class="text-muted fw-medium">{{ $employee->id }}</td>
                                    <td><span class="badge bg-light text-dark border font-monospace" style="font-size: 0.75rem;">{{ $employee->uuid }}</span></td>
                                    <td class="fw-bold text-dark">{{ $employee->name }}</td>
                                    <td>{{ $employee->username }}</td>
                                    <td>
                                        @php
                                            $roleLabels = ['direktur' => 'Direktur', 'admin' => 'Admin', 'sdm' => 'SDM', 'kepala_unit' => 'Kepala Unit', 'karyawan' => 'Karyawan'];
                                            $isSelf = Auth::id() === $employee->id;
                                        @endphp
                                        @if(!$isSelf)
                                        <select class="form-select form-select-sm role-select" style="min-width: 120px;" data-id="{{ $employee->id }}" data-current="{{ $employee->role }}" onchange="updateRoleHidden(this)">
                                            @foreach($roleLabels as $val => $label)
                                                <option value="{{ $val }}" {{ $employee->role === $val ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @else
                                        <span class="badge bg-primary bg-opacity-10 text-primary border">{{ $roleLabels[$employee->role] ?? $employee->role }}</span>
                                        <small class="text-muted d-block">Role sendiri tidak dapat diubah.</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($employee->inactive_date == null)
                                            <span class="badge bg-light text-primary border px-2 py-1"></i>Aktif</span>
                                        @else
                                            <span class="badge bg-light text-danger border px-2 py-1"></i>Tidak Aktif</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border dropdown-toggle fw-medium" type="button" id="dropdown{{ $employee->uuid }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                Opsi
                                            </button>
                                            <ul class="dropdown-menu shadow-sm border-0" aria-labelledby="dropdown{{ $employee->uuid }}" style="border-radius: 12px;">
                                                <li>
                                                    <a href="{{ route('employees.edit', $employee->uuid) }}" class="dropdown-item py-2"><i class="bx bx-edit text-warning me-2"></i> Edit Data</a>
                                                </li>
                                                <li>
                                                    <form action="{{ route('user.resetpassword', $employee->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        <button type="submit" class="dropdown-item py-2 text-danger" onclick="return confirm('Anda yakin akan atur ulang password {{ $employee->name }}?');">
                                                            <i class="bx bx-trash text-danger me-2"></i> Reset Password
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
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
    </div>

    <div class="modal fade" id="modalMapping" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                
                <div class="modal-header bg-light border-0 px-4 py-3" style="border-radius: 16px 16px 0 0;">
                    <h5 class="modal-title fw-bold text-dark"><i class="bx bx-transfer text-primary me-2"></i> Mapping & Sinkronisasi Karyawan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4 bg-white">
                    <div class="row g-4">
                        
                        <div class="col-lg-5">
                            <form id="formMapping">
                                <div class="mb-4">
                                    <label class="form-label text-primary"><i class="bx bx-search-alt me-1"></i> Cari Data di Sistem HIS</label>
                                    <select name="karyawan" id="selectKaryawan" class="form-select select2-custom" style="width: 100%;">
                                        <option value="" disabled selected>Ketik nama / ID karyawan HIS...</option>
                                        @foreach($HISKaryawan as $value)
                                            <option value="{{ $value->code }}" data-karyawan="{{ json_encode($value) }}">
                                                {{ $value->name }} ({{ $value->Emp_GID }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label text-success"><i class="bx bx-building-house me-1"></i> Tempatkan di Unit HRIS</label>
                                    <select name="unit" id="selectUnit" class="form-select select2-custom" style="width: 100%;">
                                        <option value="" disabled selected>Pilih Unit Tujuan...</option>
                                        @foreach($Unit as $value)
                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </form>
                        </div>

                        <div class="col-lg-7">
                            <div class="profile-preview">
                                
                                <div id="emptyPreview" class="empty-state">
                                    <i class='bx bx-id-card mb-3' style="font-size: 3.5rem; color: #cbd5e1;"></i>
                                    <h6 class="fw-bold text-dark">Pilih Karyawan Dahulu</h6>
                                    <p class="small mb-0">Detail data dari sistem lama akan muncul di sini.</p>
                                </div>

                                <div id="detailPreview" class="d-none">
                                    <div class="text-center mb-3">
                                        <div class="avatar-wrapper">
                                            <img id="previewFoto" src="" alt="Foto">
                                        </div>
                                        <h5 class="fw-bold text-dark mb-0" id="previewName">NAMA KARYAWAN</h5>
                                        <span class="badge bg-light text-primary border mt-2 px-3 py-1 rounded-pill"><i class="bx bx-barcode me-1"></i> <span id="previewEmpGid">EMP_GID</span></span>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="info-item">
                                                <div class="info-icon"><i class="bx bx-user"></i></div>
                                                <div>
                                                    <small class="text-muted d-block fw-semibold" style="font-size: 0.7rem;">Username</small>
                                                    <input type="text" class="form-control" id="username">
                                                </div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-icon"><i class="bx bx-user"></i></div>
                                                <div>
                                                    <small class="text-muted d-block fw-semibold" style="font-size: 0.7rem;">Kelamin</small>
                                                    <span class="text-dark fw-medium" id="previewKelamin">-</span>
                                                </div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-icon"><i class="bx bx-calendar-event"></i></div>
                                                <div>
                                                    <small class="text-muted d-block fw-semibold" style="font-size: 0.7rem;">Tempat Lahir</small>
                                                    <span class="text-dark fw-medium"><span id="previewTL">-</span></span>
                                                </div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-icon"><i class="bx bx-calendar-event"></i></div>
                                                <div>
                                                    <small class="text-muted d-block fw-semibold" style="font-size: 0.7rem;">Tgl Lahir</small>
                                                    <span class="text-dark fw-medium"><span id="previewDob">-</span></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-item">
                                                <div class="info-icon"><i class="bx bx-phone"></i></div>
                                                <div>
                                                    <small class="text-muted d-block fw-semibold" style="font-size: 0.7rem;">Jatah Cuti</small>
                                                    <span class="text-dark fw-medium" id="previewJatah">-</span>
                                                </div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-icon"><i class="bx bx-phone"></i></div>
                                                <div>
                                                    <small class="text-muted d-block fw-semibold" style="font-size: 0.7rem;">Handphone</small>
                                                    <span class="text-dark fw-medium" id="previewNoHp">-</span>
                                                </div>
                                            </div>
                                            <div class="info-item border-0 pb-0">
                                                <div class="info-icon"><i class="bx bx-map"></i></div>
                                                <div>
                                                    <small class="text-muted d-block fw-semibold" style="font-size: 0.7rem;">Alamat</small>
                                                    <span class="text-dark fw-medium" id="previewAlamat" style="font-size: 0.85rem;">-</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
                
                <div class="modal-footer border-0 bg-light px-4 py-3" style="border-radius: 0 0 16px 16px;">
                    <button type="button" class="btn btn-light rounded-pill px-4 text-muted border" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" onclick="simpan()">
                        <i class="bx bx-save me-1"></i> Simpan Data Baru
                    </button>
                </div>

            </div>
        </div>
    </div>

    @section('js')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            let token = $('meta[name="csrf-token"]').attr('content');

            // 1. Munculkan Modal Mapping
            function userForm(){
                // Reset form saat dibuka
                $('#selectKaryawan').val('').trigger('change');
                $('#selectUnit').val('').trigger('change');
                $('#modalMapping').modal('show');
            }

            $(document).ready(function() {
                
                // 2. Inisialisasi DataTable
                $('#datatable').DataTable({
                    pageLength: 10,
                    language: {
                        search: "Cari Data:",
                        lengthMenu: "Tampil _MENU_ data",
                        info: "Menampilkan _START_ - _END_ dari _TOTAL_ karyawan",
                        paginate: { next: "Lanjut", previous: "Kembali" }
                    }
                });

                // 3. Inisialisasi Select2 di dalam Modal (Atur dropdownParent agar tidak bug di belakang modal)
                $('.select2-custom').select2({
                    dropdownParent: $('#modalMapping')
                });

                // 4. Live Preview Logic saat Karyawan Dipilih
                $('#selectKaryawan').on('change', function() {
                    let rawData = $(this).find(':selected').attr('data-karyawan');
                    
                    if(rawData) {
                        let emp = JSON.parse(rawData);

                        $('#emptyPreview').addClass('d-none');
                        $('#detailPreview').removeClass('d-none');

                        // Isi teks ke HTML
                        $('#previewName').text(emp.name ? emp.name.toUpperCase() : '-');
                        $('#previewEmpGid').text(emp.Emp_GID || emp.code);
                        $('#previewKelamin').text(emp.Kelamin || '-');
                        $('#previewNoHp').text(emp.no_hp || '-');
                        $('#previewAlamat').text(emp.Alamat_1 || '-');
                        $('#previewTL').text(emp.tempat_lahir || '-');
                        $('#previewJatah').text(emp.jatah_cuti || '-');
                        $('#username').val(emp.UserCode);
                        // Set Foto
                        if(emp.Foto && emp.Foto !== "") {
                            $('#previewFoto').attr('src', 'http://196.169.66.35/'+emp.Foto);
                        } else {
                            let initial = emp.name ? emp.name.charAt(0) : 'U';
                            $('#previewFoto').attr('src', 'https://ui-avatars.com/api/?name='+initial+'&background=eff6ff&color=2563eb');
                        }

                        // Set Tanggal Lahir
                        if(emp.DOB) {
                            let dateObj = new Date(emp.DOB);
                            $('#previewDob').text(emp.tempat_lahir + ', ' + dateObj.toLocaleDateString('id-ID'));
                        } else {
                            $('#previewDob').text('-');
                        }
                    } else {
                        // Jika direset / kosong
                        $('#emptyPreview').removeClass('d-none');
                        $('#detailPreview').addClass('d-none');
                    }
                });
            });

            // 4b. update hidden input for role form
            // Dropdown role ada di tabel (di luar form), dan DataTables hanya menaruh
            // halaman yang sedang tampil di DOM. Perubahan dihitung dari input hidden.
            function changedRoles() {
                return Array.from(document.querySelectorAll('#roleUpdateForm input[data-current]'))
                    .filter(input => input.value !== input.dataset.current);
            }

            window.updateRoleHidden = function(selectEl) {
                const id = selectEl.dataset.id;
                const hidden = document.querySelector('#roleUpdateForm input[name="updates[' + id + ']"]');
                if (hidden) hidden.value = selectEl.value;
                document.getElementById('saveAllRolesBtn').classList.toggle('d-none', !changedRoles().length);
            };

            document.getElementById('roleUpdateForm').addEventListener('submit', function(e) {
                const changed = changedRoles();
                if (!changed.length) {
                    e.preventDefault();
                    return;
                }
                if (!confirm('Simpan ' + changed.length + ' perubahan role?')) {
                    e.preventDefault();
                }
            });

            // 5. Eksekusi Simpan AJAX
            function simpan(){
                // Karena kita butuh objek JSON utuh untuk dikirim ke backend
                let rawData = $('#selectKaryawan').find(':selected').attr('data-karyawan');
                let Unit = $('#selectUnit').val();
                let Username = $('#username').val();

                if(!rawData || !Unit) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops!',
                        text: 'Silakan pilih Karyawan HIS dan Unit HRIS.',
                        confirmButtonColor: '#3b82f6',
                        borderRadius: '16px'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Menyimpan Data...',
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                $.ajax({
                    url: "/storeUser", // Pastikan Route ini sesuai di web.php
                    method: 'post',
                    data: {
                        karyawan: rawData, // Mengirim String JSON utuh (Nanti di controller pakai json_decode)
                        username: Username,
                        unit: Unit
                    },
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    success: function(res){
                        $('#modalMapping').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Karyawan berhasil di-mapping ke HRIS.',
                            confirmButtonColor: '#10b981',
                            borderRadius: '16px'
                        }).then(() => {
                            window.location.reload();
                        });
                    },
                    error: function(err){
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: err.responseJSON.message,
                            confirmButtonColor: '#ef4444',
                            borderRadius: '16px'
                        });
                        console.log(err);
                    }
                });
            }
        </script>
    @endsection
</x-main-layout>
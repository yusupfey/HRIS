<x-main-layout>
    @section('css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css"/>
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

        /* Tampilan Profil di Tabel (Menyatukan Foto & Nama) */
        .employee-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .avatar-table {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #f8fafc;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        /* Tombol Aksi */
        .btn-action {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }
        .btn-action:hover { transform: translateY(-2px); }
        .btn-act-edit { background-color: #eff6ff; color: #2563eb; }
        .btn-act-edit:hover { background-color: #dbeafe; color: #1d4ed8; }
        .btn-act-delete { background-color: #fef2f2; color: #dc2626; }
        .btn-act-delete:hover { background-color: #fee2e2; color: #b91c1c; }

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
                <p class="text-muted fw-medium mb-1" style="font-size: 0.95rem;">Direktori HR</p>
                <h2 class="fw-bold text-dark mb-0" style="letter-spacing: -0.5px;">Data Karyawan</h2>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="#" id="newEmployeeBtn" class="btn btn-primary rounded-pill px-4 fw-medium shadow-sm">
                    <i class="bx bx-user-plus me-1"></i> Tambah Karyawan
                </a>
            </div>
        </div>

        <div class="card-clean">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-custom w-100" id="datatable">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="25%">Karyawan</th> <th>Informasi Lahir</th> <th>Alamat</th>
                                <th>Gender</th>
                                <th>Status</th>
                                <th class="text-center" width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($employees as $index => $employee)
                            <tr>
                                <td class="text-muted fw-medium">{{ $index + 1 }}</td>
                                
                                <td>
                                    <div class="employee-profile">
                                        <img src="{{ $employee->photo ? asset('storage/'.$employee->photo) : asset('assets/img/img-user.png') }}" class="avatar-table" alt="Foto Karyawan">
                                        <div>
                                            <div class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">{{ $employee->name }}</div>
                                            <div class="text-muted small"><i class="bx bx-id-card me-1"></i>{{ $employee->uuid }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-medium text-dark">{{ $employee->tempat_lahir }}</div>
                                    <div class="text-muted small">{{ date('d M Y', strtotime($employee->DOB)) }}</div>
                                </td>

                                <td>
                                    <span class="d-inline-block text-truncate" style="max-width: 200px;" title="{{ $employee->alamat }}">
                                        {{ $employee->alamat }}
                                    </span>
                                </td>

                                <td>
                                    @if($employee->jenis_kelamin == 1)
                                        <span class="badge bg-light text-primary border px-2 py-1"><i class="bx bx-male-sign me-1"></i>Laki-laki</span>
                                    @else
                                        <span class="badge bg-light text-warning border px-2 py-1"><i class="bx bx-female-sign me-1"></i>Perempuan</span>
                                    @endif
                                </td>
                                <td>
                                    @if($employee->inactive_date == null)
                                        <span class="badge bg-light text-primary border px-2 py-1"></i>Aktif</span>
                                    @else
                                        <span class="badge bg-light text-danger border px-2 py-1"></i>Tidak Aktif</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('employees.edit', $employee->uuid) }}" class="btn-action btn-act-edit" title="Edit Data">
                                            <i class="bx bx-pencil"></i>
                                        </a>

                                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" style="display:inline;" id="delete-form-{{ $employee->id }}">
                                            @csrf
                                            <button type="button" class="btn-action btn-act-delete" title="Hapus Data" onclick="confirmDelete({{ $employee->id }})">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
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

    @section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('#datatable').DataTable({
                pageLength: 10,
                language: {
                    search: "Cari Data:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ Karyawan",
                    infoEmpty: "Menampilkan 0 karyawan",
                    paginate: {
                        next: "Lanjut",
                        previous: "Sebelumnya"
                    }
                }
            });
        });

        // SweetAlert untuk konfirmasi Hapus (Menggantikan confirm bawaan browser)
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Data Karyawan?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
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
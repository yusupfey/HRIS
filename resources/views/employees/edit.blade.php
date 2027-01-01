<x-main-layout>
    @section('css')
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <style>
            .form-wrapper {
                font-family: 'Plus Jakarta Sans', sans-serif;
                background-color: #f4f7fe;
                min-height: 100vh;
                padding-bottom: 3rem;
            }
            
            .card-form {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
                overflow: hidden;
            }

            /* --- Form Elements Styling --- */
            .form-label {
                font-size: 0.85rem;
                font-weight: 600;
                color: #475569;
                margin-bottom: 0.4rem;
            }
            
            .form-control, .form-select {
                border-radius: 10px;
                border: 1px solid #cbd5e1;
                padding: 0.6rem 1rem;
                font-size: 0.95rem;
                color: #334155;
                background-color: #f8fafc;
                transition: all 0.2s;
            }
            
            .form-control:focus, .form-select:focus {
                background-color: #ffffff;
                border-color: #3b82f6;
                box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            }

            .form-control:read-only, .form-control:disabled {
                background-color: #f1f5f9;
                color: #64748b;
                cursor: not-allowed;
            }

            /* --- Section Title --- */
            .section-title {
                font-size: 1rem;
                font-weight: 700;
                color: #0f172a;
                margin-bottom: 1.2rem;
                padding-bottom: 0.5rem;
                border-bottom: 1px solid #f1f5f9;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            /* --- Photo Preview Styling --- */
            .photo-preview-wrapper {
                width: 120px;
                height: 120px;
                border-radius: 12px;
                border: 2px dashed #cbd5e1;
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
                background-color: #f8fafc;
                margin-bottom: 1rem;
            }
            .photo-preview-wrapper img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
        </style>
    @endsection

    <div class="py-4 form-wrapper">
        <div class="container-fluid" style="max-width: 900px; margin: 0 auto;">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Edit Data Karyawan ✏️</h3>
                    <p class="text-muted small mb-0">Perbarui informasi profil dan status kepegawaian.</p>
                </div>
                <button onclick="window.history.back()" class="btn btn-light border shadow-sm rounded-pill px-4 fw-medium text-muted">
                    <i class="bx bx-arrow-back me-1"></i> Kembali
                </button>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger bg-danger bg-opacity-10 border-0 rounded-3 mb-4 p-3 d-flex align-items-center">
                    <i class='bx bx-error-circle fs-3 text-danger me-3'></i>
                    <div>
                        <span class="fw-bold text-danger d-block mb-1">Terjadi Kesalahan:</span>
                        <ul class="mb-0 text-danger small ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="card-form">
                <form id="employeeForm" action="{{ route('employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('POST') <div class="card-body p-4 p-md-5">
                        
                        <div class="section-title text-primary">
                            <i class='bx bx-user-circle fs-4'></i> Informasi Pribadi
                        </div>
                        <div class="row g-4 mb-5">
                            
                            <div class="col-md-12 d-flex gap-4 align-items-start">
                                <div>
                                    <div class="photo-preview-wrapper shadow-sm">
                                        @if($employee->photo)
                                            <img src="{{ asset('storage/' . $employee->photo) }}" alt="Foto">
                                        @else
                                            <i class='bx bx-user text-muted' style="font-size: 3rem;"></i>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="flex-grow-1">
                                    <label for="photo" class="form-label">Ubah Foto Profil (Opsional)</label>
                                    <input id="photo" class="form-control" type="file" name="photo" accept="image/*" value="">
                                    <small class="text-muted mt-1 d-block"><i class="bx bx-info-circle"></i> Biarkan kosong jika tidak ingin mengubah foto. Format: JPG/PNG, Maks: 2MB.</small>
                                    {{-- <input id="photo" class="form-control" type="text" name="photo" accept="image/*" value="{{ $employee->photo}}"> --}}
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input id="name" class="form-control" type="text" name="name" value="{{ old('name', $employee->name) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                <input id="tempat_lahir" class="form-control" type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $employee->tempat_lahir) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="DOB" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input id="DOB" class="form-control" type="date" name="DOB" value="{{ old('DOB', $employee->DOB) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                                    <option value="1" {{ old('jenis_kelamin', $employee->jenis_kelamin) == 1 ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="0" {{ old('jenis_kelamin', $employee->jenis_kelamin) == 0 ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="no_telp" class="form-label">No. Handphone <span class="text-danger">*</span></label>
                                <input id="no_telp" class="form-control" type="text" name="no_telp" value="{{ old('no_telp', $employee->no_telp) }}" required>
                            </div>

                            <div class="col-md-12">
                                <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea id="alamat" name="alamat" class="form-control" rows="2" required>{{ old('alamat', $employee->alamat) }}</textarea>
                            </div>

                        </div>

                        <div class="section-title text-success mt-2">
                            <i class='bx bx-briefcase fs-4'></i> Data Kepegawaian
                        </div>
                        <div class="row g-4 mb-2">
                            
                            <div class="col-md-12" hidden>
                                <input id="uuid" class="form-control" type="text" name="uuid" value="{{ $employee->uuid }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="id_unit" class="form-label">Unit / Divisi Kerja <span class="text-danger">*</span></label>
                                <select name="id_unit" id="id_unit" class="form-select" required @disabled(!$bolehKelola)>
                                    <option value="" disabled>Pilih Unit...</option>
                                    @foreach($units ?? [] as $u)
                                        <option value="{{ $u->id }}" {{ old('id_unit', $employee->id_unit) == $u->id ? 'selected' : '' }}>
                                            {{ $u->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="jatah_cuti" class="form-label">Jatah Cuti Tersedia <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input id="jatah_cuti" class="form-control" type="number" name="jatah_cuti" value="{{ old('jatah_cuti', $employee->jatah_cuti) }}" required @disabled(!$bolehKelola)>
                                    <span class="input-group-text bg-light text-muted border-start-0" style="border-radius: 0 10px 10px 0;">Hari</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="is_wfa" class="form-label">Sistem Kerja</label>
                                <select id="is_wfa" name="is_wfa" class="form-select" @disabled(!$bolehKelola)>
                                    <option value="0" {{ old('is_wfa', $employee->is_wfa) == 0 ? 'selected' : '' }}>WFO (Work From Office)</option>
                                    <option value="1" {{ old('is_wfa', $employee->is_wfa) == 1 ? 'selected' : '' }}>WFA (Work From Anywhere)</option>
                                </select>
                            </div>

                        </div>

                    </div> <div class="card-footer bg-light border-top-0 p-4 p-md-5 d-flex justify-content-end gap-3" style="border-radius: 0 0 16px 16px;">
                        <button type="button" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm" onclick="triggerConfirmation()">
                            <i class="bx bx-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
            
        </div>
    </div>

    @section('js')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            // Mengganti Modal Bootstrap bawaan Anda dengan SweetAlert yang lebih elegan
            function triggerConfirmation() {
                // Lakukan validasi HTML5 bawaan sebelum memunculkan popup
                let form = document.getElementById('employeeForm');
                if(!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }

                Swal.fire({
                    title: 'Konfirmasi Perubahan',
                    text: "Apakah Anda yakin ingin memperbarui data karyawan ini?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#94a3b8',
                    confirmButtonText: 'Ya, Simpan!',
                    cancelButtonText: 'Batal',
                    borderRadius: '16px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Ubah tombol jadi loading state (opsional)
                        Swal.fire({
                            title: 'Menyimpan...',
                            allowOutsideClick: false,
                            didOpen: () => { Swal.showLoading(); }
                        });
                        // Submit form
                        form.submit();
                    }
                });
            }
        </script>
    @endsection
</x-main-layout>
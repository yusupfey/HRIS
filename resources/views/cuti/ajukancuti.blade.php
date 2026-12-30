<x-main-layout>
    @section('css')
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                text-transform: capitalize;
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

            .form-control::placeholder {
                color: #94a3b8;
            }

            /* --- Section Title --- */
            .section-title {
                font-size: 1rem;
                font-weight: 700;
                color: #0f172a;
                margin-bottom: 1rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            /* --- Error State --- */
            .error-text {
                font-size: 0.75rem;
                color: #ef4444;
                margin-top: 0.3rem;
                font-weight: 500;
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            /* --- Approval Box --- */
            .approval-box {
                background-color: #f8fafc;
                border: 1px dashed #cbd5e1;
                border-radius: 12px;
                padding: 1.5rem;
            }
        </style>
    @endsection

    <div class="py-4 form-wrapper">
        <div class="container-fluid" style="max-width: 900px; margin: 0 auto;">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Pengajuan Cuti 🏖️</h3>
                    <p class="text-muted small mb-0">Lengkapi formulir di bawah ini untuk mengajukan cuti.</p>
                </div>
                <button onclick="window.location='{{ route('cuti.index') }}'" class="btn btn-light border shadow-sm rounded-pill px-4 fw-medium text-muted">
                    <i class="bx bx-arrow-back me-1"></i> Kembali
                </button>
            </div>

            <div class="card-form">
                <form id="cutiForm" action="{{ route('cuti.store') }}" method="POST">
                    @csrf
                    
                    <input type="hidden" name="uuid_karyawan" value="{{ Auth::user()->name }}">

                    <div class="card-body p-4 p-md-5">
                        
                        <div class="section-title">
                            <i class='bx bx-notepad text-primary fs-4'></i> Rincian Cuti
                        </div>
                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label for="jenis_cuti" class="form-label">Jenis Cuti <span class="text-danger">*</span></label>
                                <select name="jenis_cuti" id="jenis_cuti" class="form-select" required>
                                    <option value="" disabled selected>Pilih jenis cuti...</option>
                                    @foreach($reference as $rf)
                                        <option value="{{ $rf->val }}" {{ $rf->val == old('jenis_cuti') ? 'selected' : '' }}>
                                            {{ $rf->val_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('jenis_cuti'))
                                    <div class="error-text"><i class='bx bx-error-circle'></i> {{ $errors->first('jenis_cuti') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="tanggal" class="form-label">Tanggal Pengajuan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                                @if ($errors->has('tanggal'))
                                    <div class="error-text"><i class='bx bx-error-circle'></i> {{ $errors->first('tanggal') }}</div>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <label for="jumlah" class="form-label">Jumlah Hari <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" placeholder="Contoh: 3" min="1" required>
                                    <span class="input-group-text bg-light text-muted border-start-0" style="border-radius: 0 10px 10px 0;">Hari</span>
                                </div>
                                @if ($errors->has('jumlah'))
                                    <div class="error-text"><i class='bx bx-error-circle'></i> {{ $errors->first('jumlah') }}</div>
                                @endif
                            </div>

                            <div class="col-md-8">
                                <label for="keterangan" class="form-label">Alasan / Keterangan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="2" placeholder="Tuliskan alasan cuti Anda secara singkat..." required>{{ old('keterangan') }}</textarea>
                                @if ($errors->has('keterangan'))
                                    <div class="error-text"><i class='bx bx-error-circle'></i> {{ $errors->first('keterangan') }}</div>
                                @endif
                            </div>
                        </div>

                        <hr class="border-light-subtle my-4">

                        <div class="section-title">
                            <i class='bx bx-calendar-star text-primary fs-4'></i> Jadwal & Pengganti
                        </div>
                        <div class="row g-4 mb-5">
                            
                            <div class="col-12">
                                <label class="form-label mb-2">Pilih Tanggal Pelaksanaan Cuti</label>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <input type="date" name="tanggal_cuti[]" class="form-control" aria-label="Tanggal Cuti 1">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="date" name="tanggal_cuti[]" class="form-control" aria-label="Tanggal Cuti 2">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="date" name="tanggal_cuti[]" class="form-control" aria-label="Tanggal Cuti 3">
                                    </div>
                                </div>
                                <small class="text-muted mt-2 d-block"><i class="bx bx-info-circle"></i> Kosongkan kotak ke-2 dan ke-3 jika Anda hanya mengambil cuti 1 hari.</small>
                            </div>

                            <div class="col-md-12">
                                <label for="karyawan_pengganti" class="form-label">Karyawan Pengganti (Opsional)</label>
                                <select name="karyawan_pengganti" id="karyawan_pengganti" class="form-select">
                                    <option value="" disabled selected>Pilih karyawan yang akan menggantikan tugas Anda...</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->uuid }}">{{ $employee->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="approval-box mb-4">
                            <div class="section-title mb-3">
                                <i class='bx bx-check-shield text-primary fs-4'></i> Alur Persetujuan
                            </div>
                            <p class="text-muted small mb-3">Pengajuan ini akan diteruskan ke atasan berikut untuk disetujui:</p>
                            
                            <div class="row g-3">
                                @foreach ($units as $item)
                                    <div class="col-md-6">
                                        <label class="form-label text-primary">{{ $item->nama_unit }}</label>
                                        <select name="persetujuan[]" class="form-select bg-white fw-semibold" style="pointer-events: none;" readonly>
                                            <option value="{{ $item->kepala_unit }}">{{ $item->nama_karyawan }}</option>
                                        </select>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    </div> <div class="card-footer bg-light border-top-0 p-4 p-md-5 d-flex justify-content-end gap-3" style="border-radius: 0 0 16px 16px;">
                        <button type="button" onclick="window.location='{{ route('cuti.index') }}'" class="btn btn-light border rounded-pill px-4 fw-medium text-muted shadow-sm">
                            Batal
                        </button>
                        <button type="submit" name="submit" id="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                            <i class="bx bx-paper-plane me-1"></i> Ajukan Cuti
                        </button>
                    </div>

                </form>
            </div>
            
        </div>
    </div>
</x-main-layout>

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // SweetAlert Notifications
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                confirmButtonColor: '#3b82f6',
                borderRadius: '16px'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session("error") }}',
                confirmButtonColor: '#ef4444',
                borderRadius: '16px'
            });
        @endif

        // Opsional: Validasi sederhana sebelum form dikirim untuk mencegah double click
        $('#cutiForm').on('submit', function() {
            let btn = $('#submit');
            btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Memproses...');
            btn.prop('disabled', true);
        });
    </script>
@endsection
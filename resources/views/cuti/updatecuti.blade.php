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

            .form-control:read-only {
                background-color: #f1f5f9;
                color: #64748b;
                cursor: not-allowed;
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
        </style>
    @endsection

    <div class="py-4 form-wrapper">
        <div class="container-fluid" style="max-width: 900px; margin: 0 auto;">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Perbarui Pengajuan Cuti 📝</h3>
                    <p class="text-muted small mb-0">Edit rincian cuti yang telah Anda ajukan sebelumnya.</p>
                </div>
                <button onclick="window.location='{{ route('cuti.index') }}'" class="btn btn-light border shadow-sm rounded-pill px-4 fw-medium text-muted">
                    <i class="bx bx-arrow-back me-1"></i> Kembali
                </button>
            </div>

            <div class="card-form">
                <form action="{{ route('cuti.update', ['id' => $cuti->id]) }}" method="POST" id="formUpdateCuti">
                    @csrf
                    
                    <div class="card-body p-4 p-md-5">
                        
                        <div class="section-title">
                            <i class='bx bx-notepad text-primary fs-4'></i> Rincian Cuti
                        </div>
                        <div class="row g-4 mb-5">
                            
                            <div class="col-md-12">
                                <label for="uuid_karyawan" class="form-label">Nama Pemohon</label>
                                <input type="text" class="form-control" id="uuid_karyawan" name="uuid_karyawan" value="{{ Auth::user()->name }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="jenis_cuti" class="form-label">Jenis Cuti <span class="text-danger">*</span></label>
                                <select name="jenis_cuti" id="jenis_cuti" class="form-select" required>
                                    <option value="" disabled>Pilih Jenis Cuti</option>
                                    @foreach($reference as $rf)
                                        <option value="{{ $rf->val }}" {{ $cuti->jenis_cuti == $rf->val ? 'selected' : '' }}>
                                            {{ $rf->val_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="tanggal" class="form-label">Tanggal Pengajuan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $cuti->tanggal }}" required>
                            </div>

                            <div class="col-md-4">
                                <label for="jumlah" class="form-label">Jumlah Hari <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="jumlah" name="jumlah" value="{{ $cuti->jumlah }}" required min="1">
                                    <span class="input-group-text bg-light text-muted border-start-0" style="border-radius: 0 10px 10px 0;">Hari</span>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <label for="keterangan" class="form-label">Alasan / Keterangan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="2" required>{{ $cuti->keterangan }}</textarea>
                            </div>
                        </div>

                        <hr class="border-light-subtle my-4">

                        <div class="section-title">
                            <i class='bx bx-calendar-star text-primary fs-4'></i> Jadwal & Pengganti
                        </div>
                        <div class="row g-4 mb-2">
                            
                            <div class="col-12">
                                <label class="form-label mb-2">Pilih Tanggal Pelaksanaan Cuti</label>
                                <div class="row g-3">
                                    
                                    @foreach($d_cuti as $index => $cuti_detail)
                                        <div class="col-md-4">
                                            <input type="date" name="tanggal_cuti[{{ $cuti_detail->id }}]" value="{{ old('tanggal_cuti.'.$index, $cuti_detail->tanggal_cuti) }}" class="form-control" aria-label="Pilih Tanggal Cuti">
                                        </div>
                                    @endforeach
                                    
                                    @if(count($d_cuti) < 3)
                                        @for($i = count($d_cuti); $i < 3; $i++)
                                            <div class="col-md-4">
                                                <input type="date" name="tanggal_cuti[]" class="form-control" aria-label="Pilih Tanggal Cuti Tambahan">
                                            </div>
                                        @endfor
                                    @endif
                                    
                                </div>
                            </div>

                            <div class="col-md-12 mt-4">
                                <label for="karyawan_pengganti" class="form-label">Karyawan Pengganti (Opsional)</label>
                                <select class="form-select" name="karyawan_pengganti" id="karyawan_pengganti">
                                    <option value="" disabled selected>Pilih karyawan pengganti...</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->uuid }}" data-unit="{{ $employee->id_unit }}" 
                                            {{ $employee->uuid == $cuti->karyawan_pengganti ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                    </div> <div class="card-footer bg-light border-top-0 p-4 p-md-5 d-flex justify-content-end gap-3" style="border-radius: 0 0 16px 16px;">
                        <button type="button" onclick="window.location='{{ route('cuti.index') }}'" class="btn btn-light border rounded-pill px-4 fw-medium text-muted shadow-sm">
                            Batal
                        </button>
                        <button type="submit" id="btnUpdate" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                            <i class="bx bx-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
            
        </div>
    </div>
</x-main-layout>

@section('js')
<script>
    // UX Enhancement: Animasi tombol loading saat di-submit
    $('#formUpdateCuti').on('submit', function() {
        let btn = $('#btnUpdate');
        btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...');
        btn.prop('disabled', true);
    });
</script>
@endsection
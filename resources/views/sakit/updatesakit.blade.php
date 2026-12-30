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

            /* --- Custom File Upload --- */
            .file-upload-wrapper {
                position: relative;
                border: 2px dashed #cbd5e1;
                border-radius: 12px;
                padding: 1.5rem;
                text-align: center;
                background-color: #f8fafc;
                transition: all 0.3s ease;
            }
            .file-upload-wrapper:hover {
                border-color: #3b82f6;
                background-color: #eff6ff;
            }
            .file-upload-wrapper input[type="file"] {
                position: absolute;
                top: 0; left: 0; width: 100%; height: 100%;
                opacity: 0; cursor: pointer;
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
                    <h3 class="fw-bold text-dark mb-1">Perbarui Data Sakit 🤒</h3>
                    <p class="text-muted small mb-0">Edit rincian atau perbarui surat keterangan dokter Anda.</p>
                </div>
                <button onclick="window.location='{{ route('sakit.index') }}'" class="btn btn-light border shadow-sm rounded-pill px-4 fw-medium text-muted">
                    <i class="bx bx-arrow-back me-1"></i> Kembali
                </button>
            </div>

            <div class="card-form">
                <form action="{{ route('sakit.update', ['id' => $sakit->id]) }}" method="POST" enctype="multipart/form-data" id="formUpdateSakit">
                    @csrf
                    
                    <input type="hidden" name="uuid_karyawan" value="{{ Auth::user()->uuid }}">
                    <input type="hidden" name="path_upload" value="{{ $sakit->path }}">

                    <div class="card-body p-4 p-md-5">
                        
                        <div class="section-title">
                            <i class='bx bx-plus-medical text-danger fs-4'></i> Rincian Sakit
                        </div>
                        <div class="row g-4 mb-5">
                            
                            <div class="col-md-6">
                                <label for="tanggal" class="form-label">Tanggal Mulai Sakit <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $sakit->tanggal }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="days" class="form-label">Total Hari Beristirahat <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="days" name="days" value="{{ $sakit->days }}" min="1" required>
                                    <span class="input-group-text bg-light text-muted border-start-0" style="border-radius: 0 10px 10px 0;">Hari</span>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label for="keterangan" class="form-label">Keterangan / Gejala <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="2" required>{{ $sakit->keterangan }}</textarea>
                            </div>
                        </div>

                        <hr class="border-light-subtle my-4">

                        <div class="section-title">
                            <i class='bx bx-file text-primary fs-4'></i> Lampiran Pendukung
                        </div>
                        <div class="row g-4 mb-2">
                            <div class="col-md-12">
                                
                                @if($sakit->path)
                                    <div class="alert alert-primary bg-primary bg-opacity-10 border-0 p-3 rounded-3 d-flex align-items-center mb-3">
                                        <i class="bx bx-check-shield fs-4 text-primary me-2"></i>
                                        <div>
                                            <p class="text-primary small mb-0 fw-bold">Dokumen sudah terlampir sebelumnya.</p>
                                            <p class="text-primary small mb-0" style="opacity: 0.8; font-size: 0.75rem;">Anda tidak perlu mengunggah ulang kecuali ingin menggantinya.</p>
                                        </div>
                                    </div>
                                @endif

                                <label class="form-label">Update Surat Dokter (Opsional)</label>
                                
                                <div class="file-upload-wrapper">
                                    <input type="file" id="path" name="path" accept="image/*,.pdf" onchange="updateFileName(this)">
                                    <i class='bx bx-cloud-upload text-primary mb-2' style="font-size: 3rem;"></i>
                                    <h6 class="fw-bold text-dark mb-1">Pilih File Baru untuk Mengganti</h6>
                                    <p class="text-muted small mb-0">Abaikan jika tidak ingin mengubah dokumen (Maks. 2MB)</p>
                                    
                                    <div id="fileNameDisplay" class="mt-3 text-success fw-medium small d-none">
                                        <i class="bx bx-check-circle me-1"></i> File dipilih: <span id="fileNameText"></span>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div> <div class="card-footer bg-light border-top-0 p-4 p-md-5 d-flex justify-content-end gap-3" style="border-radius: 0 0 16px 16px;">
                        <button type="button" onclick="window.location='{{ route('sakit.index') }}'" class="btn btn-light border rounded-pill px-4 fw-medium text-muted shadow-sm">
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
    // JS untuk memunculkan nama file jika user memilih file baru
    function updateFileName(input) {
        if (input.files && input.files[0]) {
            let fileName = input.files[0].name;
            document.getElementById('fileNameText').innerText = fileName;
            document.getElementById('fileNameDisplay').classList.remove('d-none');
        }
    }

    // UX Enhancement: Animasi tombol loading saat disubmit
    $('#formUpdateSakit').on('submit', function() {
        let btn = $('#btnUpdate');
        btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...');
        btn.prop('disabled', true);
    });
</script>
@endsection
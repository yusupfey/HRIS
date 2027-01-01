<x-main-layout>
    <div class="py-4 dashboard-wrapper">
        <div class="container-fluid" style="max-width: 1100px; margin: 0 auto;">
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 mb-2 fw-semibold">TUKAR DINAS / SHIFT</span>
                    <h3 class="fw-bold text-dark mb-1">Ajukan Tukar Shift</h3>
                    <p class="text-muted small mb-0">Ajukan pertukaran jadwal kerja dengan rekan satu unit. Persetujuan berjalan bertahap (kepala unit → SDM).</p>
                </div>
                <a href="{{ url('/ubahjadwal/'.Auth::user()->uuid) }}" class="btn btn-outline-secondary rounded-pill">
                    <i class="bx bx-arrow-back me-1"></i> Daftar Pengajuan
                </a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Harap perbaiki:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form id="ubahForm" action="{{ route('ubahjadwal.store') }}" method="post">
                @csrf

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card-clean p-4 h-100">
                            <h6 class="fw-bold text-dark mb-3"><i class="bx bx-user me-1 text-primary"></i> Informasi Pemohon</h6>
                            <table class="table table-borderless mb-0 small">
                                <tr><td class="text-muted" style="width:140px;">Nama</td><td class="fw-semibold">{{ $employeess->name }}</td></tr>
                                <tr><td class="text-muted">Unit / Divisi</td><td class="fw-semibold">{{ $unitName ?? '-' }}</td></tr>
                            </table>
                            <hr>
                            <label for="tanggal_perubahan" class="form-label fw-semibold small">Tanggal Pertukaran <span class="text-danger">*</span></label>
                            <select class="form-select" id="tanggal_perubahan" name="tanggal_perubahan" required>
                                <option value="" disabled selected>Pilih tanggal</option>
                                @foreach ($workSchedules as $workschedule)
                                    <option value="{{ $workschedule->tanggal }}"
                                        data-shift-id="{{ $workschedule->shift_id }}"
                                        data-shift-name="{{ optional($workschedule->shift)->name }}">
                                        {{ $workschedule->tanggal }}
                                    </option>
                                @endforeach
                            </select>

                            <label class="form-label fw-semibold small mt-3">Shift Awal</label>
                            <div id="shiftDisplay" class="form-control bg-light" style="height:auto;">Pilih tanggal terlebih dahulu</div>
                            <input type="hidden" id="shift_awal" name="shift_awal">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card-clean p-4 h-100">
                            <h6 class="fw-bold text-dark mb-3"><i class="bx bx-repeat me-1 text-primary"></i> Karyawan Pengganti</h6>

                            <label for="uuid_pengganti" class="form-label fw-semibold small">Pilih Karyawan <span class="text-danger">*</span></label>
                            <select id="uuid_pengganti" class="form-select" required>
                                <option value="" disabled selected>Pilih karyawan pengganti</option>
                                @foreach ($karyawan_pengganti as $penggantiKaryawan)
                                    <option value="{{ $penggantiKaryawan->uuid }}">{{ $penggantiKaryawan->name }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" id="uuid_pengganti_hidden" name="uuid_pengganti">

                            <label for="shift_pengganti" class="form-label fw-semibold small mt-3">Shift Pengganti <span class="text-danger">*</span></label>
                            <select class="form-select" id="shift_pengganti" name="shift_pengganti" required>
                                <option value="" disabled selected>Pilih tanggal & karyawan terlebih dahulu</option>
                            </select>

                            <label for="alasan" class="form-label fw-semibold small mt-3">Alasan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="alasan" name="alasan" rows="3" required placeholder="Tuliskan alasan pertukaran shift..."></textarea>
                        </div>
                    </div>
                </div>

                @if ($role === 'karyawan' && count($units))
                    <div class="card-clean p-4 mt-4">
                        <h6 class="fw-bold text-dark mb-1"><i class="bx bx-check-shield me-1 text-primary"></i> Persetujuan Kepala Unit</h6>
                        <p class="text-muted small mb-3">Pilih atasan yang mengetahui pertukaran ini. Setelah disetujui kepala unit, pengajuan dilanjutkan ke SDM.</p>
                        <div class="row">
                            @foreach ($units as $unit)
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="persetujuan[]" id="persetujuan-{{ $unit->id }}" value="{{ $unit->kepala_unit }}" checked>
                                        <label class="form-check-label small" for="persetujuan-{{ $unit->id }}">
                                            {{ $unit->nama_karyawan }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ url('/ubahjadwal/'.Auth::user()->uuid) }}" class="btn btn-light rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold"><i class="bx bx-send me-1"></i> Ajukan Tukar Shift</button>
                </div>
            </form>
        </div>
    </div>

    @push('css')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush

    @section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            var jadwalPengganti = @json($pengganti);

            $('#uuid_pengganti').select2({
                placeholder: 'Pilih karyawan pengganti',
                allowClear: true
            });

            function isiShiftPengganti() {
                var tanggal = $('#tanggal_perubahan').val();
                var uuid = $('#uuid_pengganti').val();
                var $target = $('#shift_pengganti');

                $target.empty();
                if (!tanggal || !uuid) {
                    $target.append('<option value="" disabled selected>Pilih tanggal & karyawan terlebih dahulu</option>');
                    return;
                }

                $target.append('<option value="" disabled selected>Pilih shift pengganti</option>');
                var ditemukan = false;
                jadwalPengganti.forEach(function(s) {
                    if (s.tanggal === tanggal && s.uuid_employees === uuid && s.shift) {
                        $target.append($('<option>', { value: s.shift_id, text: s.shift.name }));
                        ditemukan = true;
                    }
                });
                if (!ditemukan) {
                    $target.append('<option value="" disabled>Tidak ada jadwal pada tanggal ini</option>');
                }
            }

            $('#tanggal_perubahan').on('change', function() {
                var shiftId = $(this).find(':selected').data('shift-id');
                var shiftName = $(this).find(':selected').data('shift-name');
                $('#shiftDisplay').text(shiftName || 'Pilih tanggal terlebih dahulu');
                $('#shift_awal').val(shiftId || '');
                isiShiftPengganti();
            });

            $('#uuid_pengganti').on('change', function() {
                $('#uuid_pengganti_hidden').val($(this).val() || '');
                isiShiftPengganti();
            });
        });
    </script>
    @endsection
</x-main-layout>

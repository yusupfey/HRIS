<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ganti Password</title>
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 420px;">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold">Ganti password dulu</h5>
                <p class="text-muted small">Akun Anda masih memakai password bawaan. Buat password baru (minimal 8 karakter) agar akun Anda aman.</p>

                <div id="pesan" class="alert alert-danger small d-none"></div>

                <form id="formGanti">
                    <label class="form-label small" for="old_password">Password lama</label>
                    <input type="password" class="form-control mb-3" id="old_password" name="old_password" required autocomplete="current-password">

                    <label class="form-label small" for="new_password">Password baru</label>
                    <input type="password" class="form-control mb-3" id="new_password" name="new_password" required minlength="8" autocomplete="new-password">

                    <label class="form-label small" for="new_password_confirmation">Ulangi password baru</label>
                    <input type="password" class="form-control mb-4" id="new_password_confirmation" name="new_password_confirmation" required minlength="8" autocomplete="new-password">

                    <button type="submit" class="btn btn-primary w-100" id="tombol">Simpan Password</button>
                </form>

                <form method="POST" action="{{ route('password.lewati') }}" class="text-center mt-3">
                    @csrf
                    <button type="submit" class="btn btn-link btn-sm text-muted">Lewati</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('formGanti').addEventListener('submit', async function (e) {
            e.preventDefault();
            const pesan = document.getElementById('pesan');
            const tombol = document.getElementById('tombol');
            pesan.classList.add('d-none');
            tombol.disabled = true;

            try {
                const res = await fetch('{{ url('/change-password') }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: new FormData(this)
                });
                const data = await res.json();

                if (res.ok) {
                    window.location.href = '{{ route('dashboard') }}';
                    return;
                }
                pesan.textContent = data.message || 'Gagal mengganti password.';
            } catch (err) {
                pesan.textContent = 'Gagal menghubungi server. Coba muat ulang halaman.';
            }

            pesan.classList.remove('d-none');
            tombol.disabled = false;
        });
    </script>
</body>
</html>

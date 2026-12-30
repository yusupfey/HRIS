<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Login - RS Kenari Graha Medika</title>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #333;
            overflow-x: hidden;
        }

        /* Animasi form masuk dari kanan */
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Sisi Kiri: Gambar Full */
        .left-side {
            /* Ganti URL ini dengan {{ asset('assets/img/login.webp') }} jika ingin memakai gambar lokal */
            background-image: url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }

        /* Overlay gelap opsional di atas gambar agar lebih elegan */
        .left-side::before {
            content: '';
            position: absolute;
            top: 0; right: 0; bottom: 0; left: 0;
            background: linear-gradient(to right, rgba(13, 110, 253, 0.2), rgba(0, 0, 0, 0.4));
        }

        /* Sisi Kanan: Form */
        .right-side {
            background-color: #ffffff;
            animation: slideInRight 0.8s ease-out forwards;
        }

        .login-wrapper {
            width: 100%;
            max-width: 480px; /* Lebar maksimal area form agar tidak terlalu memanjang */
            padding: 2rem;
        }

        .form-control {
            border-radius: 12px;
            padding: 0.85rem 1.25rem;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }

        .btn-primary-custom {
            background-color: #0d6efd;
            border: none;
            border-radius: 12px; 
            padding: 0.85rem;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-primary-custom:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
        }

        .text-muted-custom {
            color: #64748b !important;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            color: #334155;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100">
            
            <div class="col-lg-6 d-none d-lg-block left-side">
                </div>

            <div class="col-lg-6 d-flex align-items-center justify-content-center right-side p-4">
                <div class="login-wrapper">
                    
                    <div class="mb-5">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="bg-primary rounded p-2 text-white" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                <span class="fw-bold">RS</span>
                            </div>
                            <h4 class="fw-bold text-primary mb-0" style="font-size: 1.2rem;">KENARI GRAHA MEDIKA</h4>
                        </div>
                        
                        <h2 class="fw-bold text-dark mb-2">Log In To Your Account</h2>
                        <p class="text-muted-custom fs-6">Welcome Back! Human Resource System</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror" placeholder="Enter your username" required autofocus>
                            @if ($errors->has('username'))
                                <div class="invalid-feedback fw-medium mt-1">
                                    {{ $errors->first('username') }}
                                </div>
                            @endif
                        </div>

                        <div class="mb-5">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password" required>
                            @if ($errors->has('password'))
                                <div class="invalid-feedback fw-medium mt-1">
                                    {{ $errors->first('password') }}
                                </div>
                            @endif
                        </div>

                        <div>
                            <button type="submit" class="btn btn-primary-custom w-100 fs-6 text-white">Log In</button>
                        </div>
                    </form>
                    
                </div>
            </div>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: '{{ session('error') }}',
                confirmButtonColor: '#0d6efd',
                borderRadius: '12px'
            });
        @endif
    </script>
</body>
</html>
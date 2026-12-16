<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login - CV SATTVA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F7F3EE;
            /* Cream Background */
            background-image: radial-gradient(rgba(200, 161, 101, 0.15) 1px, transparent 0);
            background-size: 24px 24px;
        }

        .login-card {
            border: 1px solid rgba(200, 161, 101, 0.2);
            border-radius: 12px;
            /* Subtle rounded corners */
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(60, 41, 34, 0.05);
        }

        .login-header {
            background-color: #3C2922;
            /* Deep Brown */
            border-bottom: 3px solid #C8A165;
            /* Gold Accent line */
            padding: 2.5rem 2rem 2rem 2rem;
        }

        .brand-badge {
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            color: #C8A165;
            /* Gold */
            font-weight: 800;
            text-transform: uppercase;
            display: block;
            margin-bottom: 0.5rem;
        }

        .form-label {
            color: #3C2922;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .input-group-text {
            background-color: #F7F3EE;
            border-color: #E2DCD5;
            color: #3C2922;
            border-radius: 8px 0 0 8px;
        }

        .form-control {
            border-color: #E2DCD5;
            border-radius: 0 8px 8px 0;
            font-size: 0.9rem;
            padding: 0.6rem 0.75rem;
        }

        .form-control:focus {
            border-color: #C8A165;
            box-shadow: 0 0 0 0.25rem rgba(200, 161, 101, 0.15);
        }

        .btn-sattva {
            background-color: #3C2922;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            border: 1px solid #3C2922;
            border-radius: 8px;
            padding: 0.75rem;
            transition: all 0.3s ease;
        }

        .btn-sattva:hover {
            background-color: #C8A165;
            border-color: #C8A165;
            color: #3C2922;
            transform: translateY(-1px);
        }

        .login-footer {
            background-color: #F7F3EE;
            border-top: 1px solid rgba(200, 161, 101, 0.1);
            color: #7A6A63;
            font-size: 0.75rem;
            font-weight: 500;
        }
    </style>
</head>

<body class="d-flex align-items-center" style="min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card">

                    <div class="login-header text-center">
                        <span class="brand-badge">CV SATTVA ARCHITECTURE</span>
                        <h4 class="text-white fw-bold mb-0 uppercase tracking-wide">LOG IN ADMIN</h4>
                    </div>

                    <div class="card-body p-4">

                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 text-xs" role="alert" style="background-color: #FDF2F2; color: #9B1C1C; font-size: 0.8rem;">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> {{ $errors->first() }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" style="font-size: 0.7rem;"></button>
                        </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf <div class="mb-3">
                                <label for="email" class="form-label">Alamat Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                        name="email" value="{{ old('email') }}" placeholder="nama@cvsattva.com" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" name="password" placeholder="••••••••" required>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-sattva shadow-sm">
                                    <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Ke Dashboard
                                </button>
                            </div>

                        </form>

                    </div>

                    <div class="login-footer text-center py-3">
                        <span>&copy; 2026 CV SATTVA. All Rights Reserved.</span>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Merchant LPG') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/GAS_LPG-removebg-preview.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
        /* Gaya khusus untuk akurasi presisi 1000% */
        body {
            /* Latar belakang abu-abu kehijauan terang yang tepat */
            background-color: #E2E4DC;
            font-family: 'Roboto', 'Arial', sans-serif;
            color: #4A564A; /* Warna teks default gelap kehijauan */
        }

        /* Meratakan kontainer utama di tengah layar */
        .page-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Kontainer formulir dengan lebar terbatas agar terlihat sama */
        .form-column-width {
            max-width: 440px; /* Diperlebar sedikit untuk ruang padding card */
        }

        /* Gaya Card Transparan Modern */
        .login-card {
            background-color: rgba(255, 255, 255, 0.25); /* Transparan putih tipis */
            backdrop-filter: blur(10px); /* Efek blur kaca modern di belakang card */
            -webkit-backdrop-filter: blur(10px);
            border: 2px solid rgba(188, 190, 182, 0.6); /* Border solid semi-transparan warna #BCBEB6 */
            border-radius: 16px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.05); /* Shadow halus */
        }

        /* Gaya judul LOGIN besar */
        .login-title {
            font-weight: 700;
            font-size: 2.8rem;
            color: #334433; /* Warna gelap kehijauan yang kuat */
            margin-bottom: 1.5rem;
            text-align: center;
            letter-spacing: 1px;
        }

        /* Menyesuaikan label agar kecil dan tebal seperti gambar */
        .form-label {
            font-weight: 600;
            font-size: 0.8rem;
            color: #334433;
            margin-bottom: 0.2rem;
        }

        /* Gaya input field agar serasi dengan gambar */
        .lpg-input {
            background-color: rgba(211, 214, 201, 0.8); /* D3D6C9 dengan opasitas agar mendukung transparansi card */
            border-color: #BEC2B8; /* Warna border input */
            color: #4A564A;
            border-radius: 6px;
            font-size: 0.85rem;
            height: 42px;
        }
        .lpg-input::placeholder {
            color: #7D887D; /* Warna placeholder */
        }
        .lpg-input:focus {
            background-color: rgba(211, 214, 201, 0.95);
            border-color: #6A7E55;
            box-shadow: 0 0 0 0.25rem rgba(106, 126, 85, 0.25);
            color: #4A564A;
        }

        /* Gaya Tombol Login yang Sangat Akurat */
        .btn-lpg-login {
            background-color: #6A7E55; /* Warna hijau tombol */
            border-color: #6A7E55;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 1rem;
            transition: background-color 0.2s, box-shadow 0.2s;
            /* Efek drop shadow lembut yang khas dari gambar */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .btn-lpg-login:hover {
            background-color: #5C6E48;
            border-color: #5C6E48;
            color: white;
            box-shadow: 0 6px 10px -2px rgba(0, 0, 0, 0.15), 0 3px 6px -2px rgba(0, 0, 0, 0.1);
        }

        /* Menyembunyikan tautan 'Lupa Kata Sandi' dan 'Ingat Saya' agar serasi dengan gambar yang minimalis */
        .forgot-password-link, .remember-me-block {
            display: none !important;
        }

        /* Penyesuaian margin agar jarak antar elemen presisi */
        .form-group-custom {
            margin-bottom: 1rem;
        }

        /* Responsivitas - susun secara vertikal di layar kecil */
        @media (max-width: 991.98px) {
            .row > div {
                text-align: center;
                margin-bottom: 1.5rem;
            }
            .image-column img {
                max-width: 200px; /* Sedikit lebih kecil di ponsel */
                margin-top: 1rem;
            }
            .form-column-width {
                max-width: 100%;
                padding: 0 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="page-container">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success mb-4" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <div class="row align-items-center justify-content-center">
                <div class="col-lg-5 text-center image-column">
                    <img
                        src="{{ asset('images/GAS_LPG-removebg-preview.png') }}"
                        alt="Tumpukan Tabung Gas LPG"
                        class="img-fluid"
                        style="max-width: 320px;"
                    >
                </div>

                <div class="col-lg-5 d-flex flex-column align-items-center">
                    <div class="form-column-width w-100">
                        
                        <div class="card login-card p-4 p-sm-5">
                            <div class="login-title">LOGIN</div>

                            <form method="POST" action="{{ route('login') }}" class="w-100">
                                @csrf

                                <div class="form-group-custom">
                                    <label for="email" class="form-label">{{ __('Email') }}</label>
                                    <input id="email" class="form-control lpg-input" type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('Masukkan Username') }}" required autofocus autocomplete="username" />
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>

                                <div class="form-group-custom mt-3">
                                    <label for="password" class="form-label">{{ __('Password') }}</label>
                                    <input id="password" class="form-control lpg-input" type="password" name="password" placeholder="{{ __('Masukkan Password') }}" required autocomplete="current-password" />
                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                </div>

                                <div class="remember-me-block">
                                    <input id="remember_me" type="checkbox" name="remember" checked>
                                </div>

                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" class="btn btn-lpg-login btn-block">
                                        {{ __('Login') }}
                                    </button>
                                </div>
                            </form>
                        </div> </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
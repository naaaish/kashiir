
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Sistem Kasir Warung Makan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --cream: #F8F5EE;
            --beige: #ECE6D8;
            --beige-dark: #DFD8C8;
            --brown: #5C3A21;
            --brown-primary: #6F422A;
            --brown-light: #8C5A32;
            --brown-hover: #472C1B;
            --white: #FFFFFF;
            --text-muted: #81766A;
            --border: #E3DACA;
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--cream);
        }

        .login-window {
            width: 100%;
            max-width: 900px;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: var(--white);
            box-shadow: 0 16px 45px rgba(92, 58, 33, 0.12);
        }

        .login-titlebar {
            padding: 15px 25px;
            background: var(--brown);
            color: var(--white);
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .login-body {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 470px;
        }

        /* Panel logo */

        .login-illustration {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 30px;
            text-align: center;
            background: var(--beige);
        }

        .login-logo {
            display: block;
            width: 100%;
            max-width: 250px;
            max-height: 250px;
            object-fit: contain;
        }

        .brand-title {
            margin: 22px 0 8px;
            color: var(--brown);
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.8px;
        }

        .brand-description {
            max-width: 280px;
            margin: 0;
            color: var(--brown-light);
            font-size: 13px;
            line-height: 1.7;
        }

        .brand-accent {
            width: 45px;
            height: 4px;
            margin-top: 22px;
            border-radius: 10px;
            background: var(--brown-light);
        }

        /* Panel login */

        .login-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 42px;
            background: var(--white);
        }

        .login-form-card {
            width: 100%;
            max-width: 330px;
        }

        .form-eyebrow {
            margin-bottom: 10px;
            color: var(--brown-light);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .form-heading {
            margin: 0;
            color: var(--brown);
            font-size: 29px;
            font-weight: 700;
        }

        .form-description {
            margin: 12px 0 28px;
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--brown);
            font-size: 13px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            background: #FFFEFC;
            color: var(--brown);
            font-size: 13px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus {
            border-color: var(--brown-light);
            box-shadow: 0 0 0 3px rgba(111, 66, 42, 0.10);
        }

        .form-group input::placeholder {
            color: #AAA195;
        }

        .btn-masuk {
            width: 100%;
            margin-top: 7px;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: var(--brown);
            color: var(--white);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        .btn-masuk:hover {
            background: var(--brown-hover);
        }

        .btn-masuk:active {
            transform: scale(0.99);
        }

        .error-alert {
            margin-bottom: 18px;
            padding: 11px 13px;
            border: 1px solid #E8BDB8;
            border-radius: 8px;
            background: #FFF1EF;
            color: #A52828;
            font-size: 12px;
            line-height: 1.6;
        }

        .field-error {
            margin-top: 6px;
            color: #B42318;
            font-size: 12px;
        }

        .login-note {
            margin: 22px 0 0;
            color: var(--text-muted);
            font-size: 11px;
            line-height: 1.7;
            text-align: center;
        }

        .login-footer {
            padding: 15px;
            border-top: 1px solid var(--border);
            background: #FFFEFC;
            color: var(--text-muted);
            font-size: 11px;
            text-align: center;
        }

        /* Tampilan HP */

        @media (max-width: 650px) {
            body {
                padding: 16px;
            }

            .login-window {
                max-width: 420px;
                border-radius: 14px;
            }

            .login-body {
                grid-template-columns: 1fr;
            }

            .login-illustration {
                padding: 25px 20px;
            }

            .login-logo {
                max-width: 115px;
                max-height: 115px;
            }

            .brand-title {
                margin-top: 12px;
                font-size: 21px;
            }

            .brand-description {
                font-size: 12px;
            }

            .brand-accent {
                margin-top: 15px;
            }

            .login-form-panel {
                padding: 32px 25px;
            }

            .form-heading {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>
    <main class="login-window">

        <header class="login-titlebar">
            Sistem Informasi Warung Makan
        </header>

        <div class="login-body">

            <!-- Panel logo -->
            <section class="login-illustration">

                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo Warung Makan"
                    class="login-logo"
                >

                <h2 class="brand-title">WARUNG MAKAN RAMESAN</h2>

                <div class="brand-accent"></div>

            </section>

            <!-- Panel login -->
            <section class="login-form-panel">
                <div class="login-form-card">

                    <div class="form-eyebrow">
                        Login Pengguna
                    </div>

                    <h1 class="form-heading">
                        Selamat Datang
                    </h1>

                    <p class="form-description">
                        Masukkan username dan password
                        untuk masuk ke sistem.
                    </p>

                    @if ($errors->any())
                        <div class="error-alert" role="alert">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="error-alert" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-group">
                            <label for="username">Username</label>

                            <input
                                type="text"
                                name="username"
                                id="username"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username"
                                autocomplete="username"
                                required
                                autofocus
                            >

                            @error('username')
                                <div class="field-error">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                            @error('password')
                                <div class="field-error">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn-masuk">
                            Masuk
                        </button>
                    </form>

                    <p class="login-note">
                        Gunakan akun yang telah terdaftar
                        untuk mengakses sistem.
                    </p>

                </div>
            </section>

        </div>

        <footer class="login-footer">
            Sistem Informasi Point of Sale &middot; Warung Makan Ramesan
        </footer>

    </main>
</body>
</html>

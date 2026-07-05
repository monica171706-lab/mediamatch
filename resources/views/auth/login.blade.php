<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediaMatch - Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-utama: #E8EEF7;
            --ungu-utama: #7C3AED; /* Lebih gelap biar jelas */
            --ungu-terang: #8B5CF6;
            --teks-jelas: #1E293B; /* Teks gelap pekat */
            --teks-samar: #475569; /* Teks samar tapi tetap jelas */
            --bayang-terang: #FFFFFF;
            --bayang-gelap: #CBD5E1;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{
            background: var(--bg-utama);
            height: 100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        .card{
            width:420px;
            border-radius:24px;
            padding:40px 35px;
            background: var(--bg-utama);
            border: none;
            box-shadow:  12px 12px 24px var(--bayang-gelap),
                        -12px -12px 24px var(--bayang-terang);
        }

        .logo{
            font-size:32px;
            font-weight: 800; /* Lebih tebal */
            color: var(--ungu-utama);
            margin-bottom: 8px;
        }

        .sub-judul {
            color: var(--teks-samar);
            font-size: 15px;
            margin-bottom: 30px;
        }

        .form-label {
            color: var(--teks-jelas) !important; /* Label jelas */
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-control {
            background: var(--bg-utama);
            border: none;
            border-radius: 12px;
            box-shadow: inset 4px 4px 8px var(--bayang-gelap),
                        inset -4px -4px 8px var(--bayang-terang);
            padding: 14px 18px;
            color: var(--teks-jelas); /* Teks di dalam input jelas */
            font-size: 15px;
        }
        .form-control::placeholder {
            color: var(--teks-samar);
        }
        .form-control:focus {
            background: var(--bg-utama);
            box-shadow: inset 4px 4px 8px var(--bayang-gelap),
                        inset -4px -4px 8px var(--bayang-terang);
            border-color: transparent;
            outline: none;
            color: var(--teks-jelas);
        }

        .btn{
            width:100%;
            border-radius:12px;
            background: linear-gradient(135deg, var(--ungu-utama), var(--ungu-terang));
            border: none;
            padding: 14px;
            font-weight: 700;
            font-size: 16px;
            color: white !important; /* Teks tombol putih jelas */
            box-shadow:  6px 6px 12px var(--bayang-gelap),
                        -6px -6px 12px var(--bayang-terang);
            transition: all 0.2s ease;
        }
        .btn:active {
            box-shadow: inset 6px 6px 12px var(--bayang-gelap),
                        inset -6px -6px 12px var(--bayang-terang);
            transform: scale(0.98);
        }

        .link-kembali {
            color: var(--teks-samar) !important;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
        }
        .link-kembali:hover {
            color: var(--ungu-utama) !important;
        }
    </style>
</head>
<body>

<div class="card">

    <h2 class="text-center logo">MediaMatch</h2>
    <p class="text-center sub-judul">Login Admin & Pengguna</p>

    @if(session('error'))
        <div class="alert alert-danger rounded-3 py-2 text-center mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('post.login') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control" placeholder="Masukkan alamat email" required>
        </div>

        <div class="mb-5">
            <label class="form-label">Kata sandi</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
        </div>

        <button class="btn">
            Login
        </button>

    </form>

    <div class="text-center mt-4">
        <a href="{{ route('beranda') }}" class="link-kembali">← Kembali ke Halaman Utama</a>
    </div>

</div>

</body>
</html>
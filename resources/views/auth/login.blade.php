<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SPK BK SMP Xaverius Metro</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #1B365D 0%, #2B6CB0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #1A202C;
        }
        .login-card {
            background: #fff;
            border-radius: 12px;
            padding: 28px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        h1 { font-size: 20px; color: #1B365D; margin: 0 0 4px; }
        .sub { font-size: 13px; color: #64748B; margin-bottom: 20px; }
        label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 4px; color: #334155; }
        input[type="email"], input[type="password"] {
            width: 100%;
            box-sizing: border-box;
            padding: 9px 11px;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            margin-bottom: 14px;
            font-size: 14px;
        }
        .btn {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 6px;
            background: #1B365D;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn:hover { background: #2B6CB0; }
        .err {
            background: #FEE2E2;
            color: #B91C1C;
            padding: 9px 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 14px;
        }
        .demo-box {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #E2E8F0;
            font-size: 12px;
        }
        .demo-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-top: 8px; }
        .demo-btn {
            padding: 6px 8px;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            background: #F8FAFC;
            cursor: pointer;
            font-size: 12px;
            text-align: left;
        }
        .demo-btn:hover { background: #EBF4FF; border-color: #2B6CB0; }
    </style>
</head>
<body>
<div class="login-card">
    <h1>SPK Permasalahan Siswa (SAW)</h1>
    <div class="sub">SMP Xaverius Metro — Layanan Bimbingan &amp; Konseling</div>

    @if($errors->any())
        <div class="err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Kata Sandi</label>
        <input id="password" type="password" name="password" required>

        <button type="submit" class="btn">Masuk ke Sistem</button>
    </form>

    <div class="demo-box">
        <strong>Akun Demo Cepat</strong> (password: <code>password</code>)
        <div class="demo-grid">
            <button type="button" class="demo-btn" onclick="fillLogin('bk@xaverius.sch.id')">
                <strong>Guru BK</strong><br>bk@xaverius.sch.id
            </button>
            <button type="button" class="demo-btn" onclick="fillLogin('walikelas8c@xaverius.sch.id')">
                <strong>Wali Kelas VIII C</strong><br>walikelas8c@...
            </button>
            <button type="button" class="demo-btn" onclick="fillLogin('wali@xaverius.sch.id')">
                <strong>Wali Siswa</strong><br>wali@xaverius.sch.id
            </button>
            <button type="button" class="demo-btn" onclick="fillLogin('siswa@xaverius.sch.id')">
                <strong>Siswa</strong><br>siswa@xaverius.sch.id
            </button>
        </div>
    </div>
</div>
<script>
function fillLogin(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password';
}
</script>
</body>
</html>

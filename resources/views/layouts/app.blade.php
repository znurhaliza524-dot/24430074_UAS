<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPK BK SMP Xaverius Metro')</title>
    <style>
        :root {
            --navy: #1B365D;
            --navy-dark: #122643;
            --blue: #2B6CB0;
            --blue-soft: #EBF4FF;
            --bg: #F4F6F9;
            --surface: #FFFFFF;
            --border: #E2E8F0;
            --text: #1A202C;
            --muted: #64748B;
            --green: #15803D;
            --green-bg: #DCFCE7;
            --amber: #B45309;
            --amber-bg: #FEF3C7;
            --red: #B91C1C;
            --red-bg: #FEE2E2;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 14px;
            line-height: 1.5;
        }
        a { color: var(--blue); text-decoration: none; }
        a:hover { text-decoration: underline; }

        .app-shell { display: flex; min-height: 100vh; }
        .sidebar {
            width: 260px;
            background: var(--navy);
            color: #fff;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }
        .brand {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }
        .brand-title { font-size: 16px; font-weight: 700; letter-spacing: .2px; }
        .brand-sub { font-size: 12px; color: #CBD5E1; margin-top: 2px; }

        .nav { padding: 14px 12px; flex: 1; }
        .nav-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: #94A3B8;
            padding: 10px 10px 4px;
            font-weight: 600;
        }
        .nav a {
            display: block;
            color: #E2E8F0;
            padding: 9px 12px;
            border-radius: 8px;
            margin-bottom: 3px;
            font-weight: 500;
            text-decoration: none;
        }
        .nav a:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .nav a.active { background: var(--blue); color: #fff; font-weight: 600; }

        .sidebar-foot {
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,0.12);
            font-size: 12px;
            background: var(--navy-dark);
        }
        .main-wrap { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .page-title { font-size: 18px; font-weight: 700; color: var(--navy); margin: 0; }
        .content { padding: 24px; max-width: 1320px; width: 100%; margin: 0 auto; }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 18px 20px;
            margin-bottom: 18px;
            box-shadow: 0 1px 2px rgba(15,23,42,0.04);
        }
        .card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--navy);
            margin: 0 0 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border);
        }

        .grid { display: grid; gap: 16px; }
        .grid-2 { grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); }
        .grid-4 { grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); }

        .stat-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-left: 4px solid var(--blue);
            border-radius: 10px;
            padding: 14px 16px;
        }
        .stat-label { font-size: 12px; color: var(--muted); font-weight: 600; }
        .stat-val { font-size: 26px; font-weight: 700; color: var(--navy); margin-top: 4px; }

        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td {
            padding: 9px 10px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #F8FAFC;
            color: var(--navy);
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .3px;
        }
        tr:hover td { background: #FAFBFD; }
        .table-wrap { overflow-x: auto; }

        .badge {
            display: inline-block;
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-green { background: var(--green-bg); color: var(--green); }
        .badge-amber { background: var(--amber-bg); color: var(--amber); }
        .badge-red { background: var(--red-bg); color: var(--red); }
        .badge-blue { background: var(--blue-soft); color: var(--blue); }
        .badge-gray { background: #E2E8F0; color: #334155; }

        .form-group { margin-bottom: 12px; }
        label { display: block; font-weight: 600; font-size: 12px; margin-bottom: 4px; color: #334155; }
        input[type="text"], input[type="email"], input[type="password"], input[type="date"],
        input[type="datetime-local"], input[type="number"], select, textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            font-size: 13px;
            font-family: inherit;
            background: #fff;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 2px rgba(43,108,176,0.15);
        }

        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover { text-decoration: none; opacity: .92; }
        .btn-primary { background: var(--blue); color: #fff; }
        .btn-navy { background: var(--navy); color: #fff; }
        .btn-success { background: var(--green); color: #fff; }
        .btn-danger { background: var(--red); color: #fff; }
        .btn-outline { background: #fff; border-color: #CBD5E1; color: var(--text); }
        .btn-sm { padding: 5px 10px; font-size: 12px; }

        .alert {
            padding: 11px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 13px;
            font-weight: 500;
        }
        .alert-success { background: var(--green-bg); color: var(--green); border: 1px solid #86EFAC; }
        .alert-error { background: var(--red-bg); color: var(--red); border: 1px solid #FCA5A5; }

        @media (max-width: 860px) {
            .app-shell { flex-direction: column; }
            .sidebar { width: 100%; }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-title">SPK BK — SMP Xaverius</div>
            <div class="brand-sub">Klasifikasi Masalah Siswa (SAW)</div>
        </div>
        <nav class="nav">
            <div class="nav-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>

            @if(auth()->user()->hasRole(['guru_bk', 'wali_kelas', 'siswa']))
                <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">Laporan Permasalahan</a>
            @endif

            @if(auth()->user()->role === 'wali_siswa')
                <a href="{{ route('wali.index') }}" class="{{ request()->routeIs('wali.*') ? 'active' : '' }}">Pantauan Anak & Surat</a>
            @endif

            @if(auth()->user()->role === 'guru_bk')
                <div class="nav-label">SPK Metode SAW</div>
                <a href="{{ route('saw.kriteria') }}" class="{{ request()->routeIs('saw.kriteria') ? 'active' : '' }}">Kriteria, Bobot & Kategori</a>
                <a href="{{ route('saw.penilaian') }}" class="{{ request()->routeIs('saw.penilaian') ? 'active' : '' }}">Input Penilaian Siswa</a>
                <a href="{{ route('saw.hasil') }}" class="{{ request()->routeIs('saw.hasil') ? 'active' : '' }}">Perhitungan & Hasil SAW</a>

                <div class="nav-label">Master Data (Kelas VIII)</div>
                <a href="{{ route('master.akademik') }}" class="{{ request()->routeIs('master.akademik') ? 'active' : '' }}">Semester & Wali Kelas</a>
                <a href="{{ route('master.siswa') }}" class="{{ request()->routeIs('master.siswa') ? 'active' : '' }}">Data Siswa & Wali Siswa</a>
                <a href="{{ route('master.jenis') }}" class="{{ request()->routeIs('master.jenis') ? 'active' : '' }}">Jenis Permasalahan</a>
            @endif
        </nav>
        <div class="sidebar-foot">
            <div style="font-weight: 700;">{{ auth()->user()->name }}</div>
            <div style="color: #CBD5E1; margin-bottom: 8px;">{{ auth()->user()->role_label }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm" style="width: 100%;">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="main-wrap">
        <header class="topbar">
            <h1 class="page-title">@yield('header', 'Dashboard')</h1>
            <div style="font-size: 12px; color: var(--muted);">
                Database MySQL: <strong>projek_uas</strong> (3NF)
            </div>
        </header>

        <main class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <strong>Perhatian:</strong>
                    <ul style="margin: 4px 0 0 18px; padding: 0;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>

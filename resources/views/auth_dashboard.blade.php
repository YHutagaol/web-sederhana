<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Portal Akademik</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .box { max-width: 650px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .badge { padding: 4px 10px; border-radius: 12px; color: white; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .bg-admin { background: #e67e22; }
        .bg-mhs { background: #27ae60; }
        .menu-box { margin-top: 20px; padding: 15px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 6px; }
        .btn { display: inline-block; padding: 8px 14px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px; font-size: 14px; }
        .btn-logout { background: #e74c3c; color: white; border: none; padding: 9px 16px; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
        <p>
            Email Aktif: <b>{{ Auth::user()->email }}</b> <br>
            Status Role Kamu:
            @if (Auth::user()->role === 'admin')
                <span class="badge bg-admin">Administrator</span>
            @else
                <span class="badge bg-mhs">Mahasiswa</span>
            @endif
        </p>

        <div class="menu-box">
            <h4>Menu Hak Akses Role:</h4>
            @if (Auth::user()->role === 'admin')
                <div style="margin-bottom: 12px;">
                    <span style="color: #27ae60; font-weight: bold; font-size: 14px;">✓ Hak Akses Anda (Admin):</span><br>
                    <a href="{{ url('/panel-admin') }}" class="btn" style="background: #e67e22; margin-top: 6px; font-weight: bold;">Buka Panel Ruang Server Admin</a>
                </div>
                <div style="margin-top: 15px; border-top: 1px dashed #ccc; padding-top: 10px;">
                    <span style="color: #7f8c8d; font-size: 13px;">Uji Proteksi Role (Akses akan DITOLAK / 403):</span><br>
                    <a href="{{ url('/krs-mahasiswa') }}" class="btn" style="background: #95a5a6; font-size: 13px; margin-top: 6px;">Coba Buka Halaman KRS Mahasiswa</a>
                </div>
            @elseif (Auth::user()->role === 'mahasiswa')
                <div style="margin-bottom: 12px;">
                    <span style="color: #27ae60; font-weight: bold; font-size: 14px;">✓ Hak Akses Anda (Mahasiswa):</span><br>
                    <a href="{{ url('/krs-mahasiswa') }}" class="btn" style="background: #27ae60; margin-top: 6px; font-weight: bold;">Buka Halaman KRS Mahasiswa</a>
                </div>
                <div style="margin-top: 15px; border-top: 1px dashed #ccc; padding-top: 10px;">
                    <span style="color: #7f8c8d; font-size: 13px;">Uji Proteksi Role (Akses akan DITOLAK / 403):</span><br>
                    <a href="{{ url('/panel-admin') }}" class="btn" style="background: #95a5a6; font-size: 13px; margin-top: 6px;">Coba Buka Panel Server Admin</a>
                </div>
            @else
                <p style="color: #e74c3c;">Role Anda saat ini: <b>{{ Auth::user()->role }}</b></p>
            @endif
        </div>

        <form method="POST" action="{{ url('/logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Keluar (Logout)</button>
        </form>
    </div>
</body>
</html>
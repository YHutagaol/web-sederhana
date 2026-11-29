<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; padding: 40px; }
        .box { max-width: 650px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .badge { padding: 4px 10px; border-radius: 12px; color: white; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .bg-pustakawan { background: #7c3aed; }
        .bg-anggota { background: #059669; }
        .menu-box { margin-top: 20px; padding: 15px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 6px; }
        .btn { display: inline-block; padding: 8px 14px; background: #1e3a8a; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px; font-size: 14px; }
        .btn-logout { background: #dc2626; color: white; border: none; padding: 9px 16px; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Portal E-Perpustakaan Kampus</h2>
        <p>
            Halo, <b>{{ Auth::user()->name }}</b>! ({{ Auth::user()->email }})<br>
            Role Aktif:
            @if (Auth::user()->role === 'pustakawan')
                <span class="badge bg-pustakawan">Pustakawan</span>
            @elseif (Auth::user()->role === 'anggota')
                <span class="badge bg-anggota">Anggota</span>
            @else
                <span class="badge" style="background: #64748b;">{{ strtoupper(Auth::user()->role) }}</span>
            @endif
        </p>

        <div class="menu-box">
            <h4>Navigasi Menu Perpustakaan:</h4>
            @if (Auth::user()->role === 'pustakawan')
                <div style="margin-bottom: 12px;">
                    <span style="color: #059669; font-weight: bold; font-size: 14px;">✓ Hak Akses Anda (Pustakawan):</span><br>
                    <a href="{{ url('/perpus/kelola-buku') }}" class="btn" style="background: #7c3aed; margin-top: 6px; font-weight: bold;">Kelola Buku (Khusus Pustakawan)</a>
                </div>
                <div style="margin-top: 15px; border-top: 1px dashed #ccc; padding-top: 10px;">
                    <span style="color: #6b7280; font-size: 13px;">Uji Proteksi Role (Akses akan DITOLAK / 403):</span><br>
                    <a href="{{ url('/perpus/pinjam-buku') }}" class="btn" style="background: #9ca3af; font-size: 13px; margin-top: 6px;">Coba Buka Pinjam Buku</a>
                </div>
            @elseif (Auth::user()->role === 'anggota')
                <div style="margin-bottom: 12px;">
                    <span style="color: #059669; font-weight: bold; font-size: 14px;">✓ Hak Akses Anda (Anggota):</span><br>
                    <a href="{{ url('/perpus/pinjam-buku') }}" class="btn" style="background: #059669; margin-top: 6px; font-weight: bold;">Pinjam Buku (Khusus Anggota)</a>
                </div>
                <div style="margin-top: 15px; border-top: 1px dashed #ccc; padding-top: 10px;">
                    <span style="color: #6b7280; font-size: 13px;">Uji Proteksi Role (Akses akan DITOLAK / 403):</span><br>
                    <a href="{{ url('/perpus/kelola-buku') }}" class="btn" style="background: #9ca3af; font-size: 13px; margin-top: 6px;">Coba Buka Kelola Buku</a>
                </div>
            @else
                <p style="color: #dc2626;">Role akun Anda saat ini (<b>{{ Auth::user()->role }}</b>) tidak memiliki akses ke fitur E-Perpustakaan.</p>
            @endif
        </div>

        <form method="POST" action="{{ url('/perpus/logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</body>
</html>
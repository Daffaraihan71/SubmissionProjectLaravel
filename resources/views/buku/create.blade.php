<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Buku</title>
</head>
<body>
    <h2>Form Tambah Buku</h2>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/buku" method="POST">
        @csrf

        <div>
            <label for="kode_buku">Kode Buku</label><br>
            <input type="text" id="kode_buku" name="kode_buku" value="{{ old('kode_buku') }}" placeholder="BK-001" required>
        </div>
        <br>

        <div>
            <label for="judul_buku">Judul Buku</label><br>
            <input type="text" id="judul_buku" name="judul_buku" value="{{ old('judul_buku') }}" required>
        </div>
        <br>

        <div>
            <label for="kategori">Kategori</label><br>
            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat }}" {{ old('kategori') == $kat ? 'selected' : '' }}>
                        {{ $kat }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <button type="submit">Simpan</button>
        <a href="/buku">Kembali</a>
    </form>
</body>
</html>
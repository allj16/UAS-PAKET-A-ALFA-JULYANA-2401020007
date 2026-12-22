<!DOCTYPE html>
<html>
<head><title>Detail Permintaan {{ $permintaan->kode }}</title></head>
<body>
    <a href="/permintaan">&larr; Kembali ke Daftar</a>
    <h2>Detail Permintaan: {{ $permintaan->kode }}</h2>
    <p><b>Pemohon:</b> {{ $permintaan->user->name }}</p>
    <p><b>Ruang:</b> {{ $permintaan->ruang->kode }} - {{ $permintaan->ruang->nama }}</p>
    <p><b>Catatan Pemohon:</b> {{ $permintaan->catatan }}</p>
    <p><b>Status:</b> {{ $permintaan->status }}</p>
    <p><b>Catatan Admin:</b> {{ $permintaan->catatan_admin ?? '-' }}</p>

    @if(auth()->user()->role === 'admin' && $permintaan->status === 'menunggu')
        <hr>
        <h3>Keputusan Admin</h3>
        @if($errors->any())
            <p style="color:red">{{ $errors->first() }}</p>
        @endif
        <form method="POST" action="/permintaan/{{ $permintaan->id }}/putusan">
            @csrf
            <p>Status Putusan:
                <select name="status" required>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </p>
            <p>Catatan Keputusan (maks 200 karakter):<br>
                <textarea name="catatan_admin" rows="3" cols="40" required></textarea>
            </p>
            <button type="submit">Simpan Putusan</button>
        </form>
    @endif
</body>
</html>
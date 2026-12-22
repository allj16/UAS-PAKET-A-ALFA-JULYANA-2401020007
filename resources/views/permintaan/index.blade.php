<!DOCTYPE html>
<html>
<head><title>Daftar Permintaan Ruang</title></head>
<body>
    <p>Halo, <b>{{ auth()->user()->name }}</b> ({{ auth()->user()->role }})
        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </p>
    <hr>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif
    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    @endif

    @if(auth()->user()->role === 'pemohon')
        <h3>Ajukan Reservasi Ruang Baru</h3>
        <form method="POST" action="/permintaan">
            @csrf
            <p>Pilih Ruang:
                <select name="ruang_id" required>
                    @foreach($ruangs as $r)
                        <option value="{{ $r->id }}">{{ $r->kode }} - {{ $r->nama }}</option>
                    @endforeach
                </select>
            </p>
            <p>Catatan Keperluan (maks 200 karakter):<br>
                <textarea name="catatan" rows="3" cols="40" required></textarea>
            </p>
            <button type="submit">Kirim Permintaan</button>
        </form>
        <hr>
    @endif

    <h3>Daftar Permintaan Ruang</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Kode</th>
            @if(auth()->user()->role === 'admin') <th>Pemohon</th> @endif
            <th>Ruang</th>
            <th>Catatan</th>
            <th>Status</th>
            <th>Catatan Admin</th>
            <th>Aksi</th>
        </tr>
        @foreach($permintaans as $item)
        <tr>
            <td>{{ $item->kode }}</td>
            @if(auth()->user()->role === 'admin') <td>{{ $item->user->name }}</td> @endif
            <td>{{ $item->ruang->kode }} - {{ $item->ruang->nama }}</td>
            <td>{{ $item->catatan }}</td>
            <td><b>{{ $item->status }}</b></td>
            <td>{{ $item->catatan_admin ?? '-' }}</td>
            <td>
                <a href="/permintaan/{{ $item->id }}">Detail</a>
                @if(auth()->user()->role === 'pemohon' && $item->status === 'menunggu')
                    <form method="POST" action="/permintaan/{{ $item->id }}/batal" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Batalkan permintaan ini?')">Batalkan</button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
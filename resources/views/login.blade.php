<!DOCTYPE html>
<html>
<head><title>Login - Reservasi Ruang (Paket A)</title></head>
<body>
    <h2>Login Sistem Reservasi Ruang Kampus</h2>
    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif
    <form method="POST" action="/login">
        @csrf
        <p>Email: <input type="email" name="email" required></p>
        <p>Password: <input type="password" name="password" required></p>
        <button type="submit">Login</button>
    </form>
    <hr>
    <small>Akun uji (password: <b>password</b>): admin@kampus.ac.id | pemohon1@kampus.ac.id | pemohon2@kampus.ac.id</small>
</body>
</html>
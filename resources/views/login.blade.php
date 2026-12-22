<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Login</title></head>
<body>
<h1>Login Layanan Surat Akademik</h1>
@if ($errors->any())
<ul>
@foreach ($errors->all() as $pesan)
<li>{{ $pesan }}</li>
@endforeach
</ul>
@endif
<form method="POST" action="{{ route('login.proses') }}">
@csrf
<p>Email <input type="email" name="email" value="{{ old('email') }}"></p>
<p>Kata sandi <input type="password" name="password"></p>
<button type="submit">Masuk</button>
</form>
</body>
</html>

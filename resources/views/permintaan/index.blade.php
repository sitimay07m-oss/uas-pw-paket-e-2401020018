<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Permintaan Surat</title></head>
<body>
<h1>Permintaan Surat Akademik</h1>
<p>Masuk sebagai {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
<form method="POST" action="{{ route('logout') }}">
@csrf
<button type="submit">Keluar</button>
</form>
@if (session('status'))
<p>{{ session('status') }}</p>
@endif
@if ($errors->any())
<ul>
@foreach ($errors->all() as $pesan)
<li>{{ $pesan }}</li>
@endforeach
</ul>
@endif
@unless (auth()->user()->isAdmin())
<p><a href="{{ route('permintaan.create') }}">Ajukan Surat</a></p>
@endunless
<table border="1">
<tr>
<th>Kode</th>
@if (auth()->user()->isAdmin())
<th>Pemohon</th>
@endif
<th>Jenis Surat</th>
<th>Catatan</th>
<th>Status</th>
<th>Aksi</th>
</tr>
@forelse ($permintaans as $p)
<tr>
<td>{{ $p->kode }}</td>
@if (auth()->user()->isAdmin())
<td>{{ $p->user->name }}</td>
@endif
<td>{{ $p->jenisSurat->nama }}</td>
<td>{{ $p->catatan }}</td>
<td>{{ $p->status }}</td>
<td>
<a href="{{ route('permintaan.show', $p) }}">Detail</a>
@if ($p->user_id === auth()->id() && $p->status === 'menunggu')
<form method="POST" action="{{ route('permintaan.batal', $p) }}">
@csrf
<button type="submit">Batalkan</button>
</form>
@endif
</td>
</tr>
@empty
<tr><td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}">Belum ada permintaan.</td></tr>
@endforelse
</table>
</body>
</html>

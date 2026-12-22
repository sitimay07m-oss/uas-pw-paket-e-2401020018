<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Detail Permintaan</title></head>
<body>
<h1>Detail Permintaan {{ $permintaan->kode }}</h1>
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
<table border="1">
<tr><th>Kode</th><td>{{ $permintaan->kode }}</td></tr>
<tr><th>Pemohon</th><td>{{ $permintaan->user->name }}</td></tr>
<tr><th>Jenis surat</th><td>{{ $permintaan->jenisSurat->nama }}</td></tr>
<tr><th>Catatan</th><td>{{ $permintaan->catatan }}</td></tr>
<tr><th>Status</th><td>{{ $permintaan->status }}</td></tr>
<tr><th>Catatan keputusan</th><td>{{ $permintaan->catatan_admin ?? '-' }}</td></tr>
</table>

@can('putus-permintaan')
@if ($permintaan->status === 'menunggu')
<h2>Putuskan permintaan</h2>
<form method="POST" action="{{ route('permintaan.putusan', $permintaan) }}">
@csrf
<p>Status
<select name="status">
<option value="disetujui">disetujui</option>
<option value="ditolak">ditolak</option>
</select></p>
<p>Catatan keputusan <input type="text" name="catatan_admin" maxlength="200"></p>
<button type="submit">Simpan putusan</button>
</form>
@endif
@endcan

@if ($permintaan->user_id === auth()->id() && $permintaan->status === 'menunggu')
<form method="POST" action="{{ route('permintaan.batal', $permintaan) }}">
@csrf
<button type="submit">Batalkan permintaan</button>
</form>
@endif
<p><a href="{{ route('permintaan.index') }}">Kembali</a></p>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Ajukan Surat</title></head>
<body>
<h1>Ajukan Surat</h1>
@if ($errors->any())
<ul>
@foreach ($errors->all() as $pesan)
<li>{{ $pesan }}</li>
@endforeach
</ul>
@endif
<form method="POST" action="{{ route('permintaan.store') }}">
@csrf
<p>Jenis surat
<select name="jenis_surat_id">
<option value="">-- pilih --</option>
@foreach ($jenisSurats as $js)
<option value="{{ $js->id }}" @selected((string) old('jenis_surat_id') === (string) $js->id)>{{ $js->kode }} - {{ $js->nama }}</option>
@endforeach
</select></p>
<p>Catatan <input type="text" name="catatan" maxlength="200" value="{{ old('catatan') }}"></p>
<button type="submit">Kirim</button>
</form>
<p><a href="{{ route('permintaan.index') }}">Kembali</a></p>
</body>
</html>

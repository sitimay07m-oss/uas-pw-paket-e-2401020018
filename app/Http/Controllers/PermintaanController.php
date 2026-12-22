<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Models\Permintaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PermintaanController extends Controller
{
    /** Daftar: admin melihat semua, pemohon hanya miliknya sendiri. */
    public function index(Request $request): View
    {
        $user = $request->user();

        $permintaans = Permintaan::with(['user', 'jenisSurat'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('id')
            ->get();

        return view('permintaan.index', compact('permintaans'));
    }

    public function create(Request $request): View
    {
        abort_if($request->user()->isAdmin(), 403);

        return view('permintaan.create', ['jenisSurats' => JenisSurat::orderBy('kode')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_if($request->user()->isAdmin(), 403);

        // Hanya dua field dari form yang dipercaya; user_id dan status ditetapkan di server.
        $data = $request->validate([
            'jenis_surat_id' => ['required', 'integer', 'exists:jenis_surats,id'],
            'catatan' => ['required', 'string', 'max:200'],
        ], [
            'jenis_surat_id.required' => 'Jenis surat wajib dipilih.',
            'jenis_surat_id.integer' => 'Jenis surat tidak valid.',
            'jenis_surat_id.exists' => 'Jenis surat yang dipilih tidak tersedia.',
            'catatan.required' => 'Catatan wajib diisi.',
            'catatan.max' => 'Catatan maksimal 200 karakter.',
        ]);

        $request->user()->permintaans()->create([
            'kode' => Permintaan::buatKode(),
            'jenis_surat_id' => $data['jenis_surat_id'],
            'catatan' => $data['catatan'],
            'status' => 'menunggu',
        ]);

        return redirect()->route('permintaan.index')->with('status', 'Permintaan berhasil dikirim.');
    }

    public function show(Permintaan $permintaan): View
    {
        Gate::authorize('view', $permintaan);

        $permintaan->load(['user', 'jenisSurat']);

        return view('permintaan.show', compact('permintaan'));
    }

    /** Pemohon membatalkan permintaan miliknya yang masih menunggu. */
    public function batal(Permintaan $permintaan): RedirectResponse
    {
        Gate::authorize('batal', $permintaan);

        if ($permintaan->status !== 'menunggu') {
            return back()->withErrors(['batal' => 'Hanya permintaan berstatus menunggu yang dapat dibatalkan.']);
        }

        $permintaan->update(['status' => 'dibatalkan']);

        return redirect()->route('permintaan.index')->with('status', 'Permintaan dibatalkan.');
    }
}
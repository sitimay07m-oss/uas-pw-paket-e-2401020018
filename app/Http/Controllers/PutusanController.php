<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PutusanController extends Controller
{
    /** Admin memutuskan permintaan menunggu menjadi disetujui atau ditolak. */
    public function store(Request $request, Permintaan $permintaan): RedirectResponse
    {
        // Putusan final tidak boleh diproses ulang.
        if ($permintaan->status !== 'menunggu') {
            return back()->withErrors(['putusan' => 'Permintaan sudah final dan tidak dapat diputuskan ulang.']);
        }

        $data = $request->validate([
            'status' => ['required', Rule::in(['disetujui', 'ditolak'])],
            'catatan_admin' => ['required', 'string', 'max:200'],
        ]);

        $permintaan->update([
            'status' => $data['status'],
            'catatan_admin' => $data['catatan_admin'],
        ]);

        return redirect()->route('permintaan.show', $permintaan)->with('status', 'Putusan disimpan.');
    }
}

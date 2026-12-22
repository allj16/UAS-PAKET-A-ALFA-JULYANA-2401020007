<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use App\Models\Ruang;
use Illuminate\Http\Request;

class PermintaanController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $ruangs = Ruang::all();

        if ($user->role === 'admin') {
            $permintaans = Permintaan::with(['user', 'ruang'])->latest()->get();
        } else {
            $permintaans = Permintaan::with(['ruang'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('permintaan.index', compact('permintaans', 'ruangs'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role === 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'ruang_id' => 'required|exists:ruangs,id',
            'catatan'  => 'required|string|max:200',
        ]);

        $nextNumber = (Permintaan::max('id') ?? 0) + 1;
        $kode = 'RS' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);

        Permintaan::create([
            'kode'     => $kode,
            'user_id'  => auth()->id(),
            'ruang_id' => $validated['ruang_id'],
            'catatan'  => $validated['catatan'],
            'status'   => 'menunggu',
        ]);

        return redirect('/permintaan')->with('success', 'Permintaan berhasil dibuat.');
    }

    public function show(Permintaan $permintaan)
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && $permintaan->user_id !== $user->id) {
            abort(403);
        }

        return view('permintaan.show', compact('permintaan'));
    }

    public function batal(Permintaan $permintaan)
    {
        if ($permintaan->user_id !== auth()->id() || $permintaan->status !== 'menunggu') {
            abort(403);
        }

        $permintaan->delete();
        return redirect('/permintaan')->with('success', 'Permintaan berhasil dibatalkan.');
    }

    public function putusan(Request $request, Permintaan $permintaan)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        if ($permintaan->status !== 'menunggu') {
            abort(403, 'Putusan yang sudah final tidak dapat diubah ulang.');
        }

        $validated = $request->validate([
            'status'        => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'required|string|max:200',
        ]);

        $permintaan->update([
            'status'        => $validated['status'],
            'catatan_admin' => $validated['catatan_admin'],
        ]);

        return redirect('/permintaan')->with('success', 'Keputusan berhasil disimpan.');
    }
}
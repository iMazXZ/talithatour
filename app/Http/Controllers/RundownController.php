<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

use App\Models\Rundown;
use App\Models\Paket;
use Illuminate\Http\Request;

class RundownController extends Controller
{
 

public function downloadPdf(Paket $paket)
{
    $rundowns = $paket->rundowns()->orderBy('hari')->orderBy('tanggal')->get();
    $pdf = Pdf::loadView('rundown.pdf', compact('rundowns', 'paket'));
    return $pdf->download('rundown_' . Str::slug($paket->judul) . '.pdf');
}

    public function index()
    {
        $rundowns = Rundown::with('paket')->orderBy('hari')->get();
        return view('rundown.index', compact('rundowns'));
    }

    public function create()
    {
        $pakets = Paket::all();
        return view('rundown.create', compact('pakets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'paket_id'   => 'required|exists:paket,id', // pakai nama tabel 'paket'
            'hari'       => 'required|string',
            'tanggal'    => 'required|date',
            'jam'        => 'required|string',
            'kegiatan'   => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        Rundown::create($request->all());

        return redirect()->route('rundown.index')->with('success', 'Rundown berhasil ditambahkan');
    }

    public function showByPaket(Paket $paket)
    {
        $rundowns = $paket->rundowns()->orderBy('hari')->get();
        return view('rundown.index', compact('rundowns', 'paket'));
    }

    public function edit(Rundown $rundown)
    {
        $pakets = Paket::all();
        return view('rundown._form', compact('rundown', 'pakets'));
    }

    public function update(Request $request, Rundown $rundown)
    {
        $request->validate([
            'paket_id'   => 'required|exists:paket,id', // pakai nama tabel 'paket'
            'hari'       => 'required|string',
            'tanggal'    => 'required|date',
            'jam'        => 'required|string',
            'kegiatan'   => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $rundown->update($request->all());

        return redirect()->route('rundown.index')->with('success', 'Rundown berhasil diubah');
    }

    public function userBlank()
{
    return view('rundown.user'); // hanya tampilkan form pilih paket
}


public function userView(Paket $paket)
{
    $rundowns = $paket->rundowns()->orderBy('hari')->orderBy('tanggal')->get();
    return view('rundown.user', compact('rundowns', 'paket'));
}


    public function storeMultiple(Request $request)
{
    $request->validate([
        'paket_id' => 'required|exists:paket,id',
        'rundowns.*.hari' => 'required|string',
        'rundowns.*.tanggal' => 'required|date',
        'rundowns.*.jam' => 'required|string',
        'rundowns.*.kegiatan' => 'required|string',
        'rundowns.*.keterangan' => 'nullable|string',
    ]);

    foreach ($request->rundowns as $rundown) {
        Rundown::create([
            'paket_id'   => $request->paket_id,
            'hari'       => $rundown['hari'],
            'tanggal'    => $rundown['tanggal'],
            'jam'        => $rundown['jam'],
            'kegiatan'   => $rundown['kegiatan'],
            'keterangan' => $rundown['keterangan'] ?? null,
        ]);
    }

    return redirect()->route('rundown.index')->with('success', 'Semua rundown berhasil disimpan.');
}







    public function destroy(Rundown $rundown)
    {
        $rundown->delete();

        return redirect()->route('rundown.index')->with('success', 'Rundown berhasil dihapus');
    }
}

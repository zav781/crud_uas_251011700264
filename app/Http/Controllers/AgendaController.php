<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function home()
    {
        $agendas = Agenda::orderBy('tanggal_kegiatan', 'desc')->get();
        return view('frontend.home', compact('agendas'));
    }

    public function index()
    {
        $agendas = Agenda::orderBy('id_agenda', 'desc')->get();
        return view('admin.agenda.index', compact('agendas'));
    }

    public function create()
    {
        return view('admin.agenda.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar'           => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_kegiatan'    => 'required|string|max:255',
            'tanggal_kegiatan' => 'required|date',
            'lokasi'           => 'required|string|max:255',
            'penyelenggara'    => 'required|string|max:255',
        ], [
            'gambar.required'           => 'Gambar kegiatan wajib diunggah.',
            'gambar.image'              => 'File harus berupa gambar (jpg, jpeg, png, webp).',
            'gambar.max'                => 'Ukuran gambar maksimal 2 MB.',
            'nama_kegiatan.required'    => 'Nama kegiatan wajib diisi.',
            'tanggal_kegiatan.required' => 'Tanggal kegiatan wajib diisi.',
            'lokasi.required'           => 'Lokasi kegiatan wajib diisi.',
            'penyelenggara.required'    => 'Penyelenggara wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $mime = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $validated['gambar'] = 'data:' . $mime . ';base64,' . $base64;
        }

        Agenda::create($validated);

        return redirect()->route('agenda.index')->with('success', 'Data agenda kegiatan berhasil ditambahkan.');
    }

    public function show(Agenda $agenda)
    {
        return view('admin.agenda.show', compact('agenda'));
    }

    public function edit(Agenda $agenda)
    {
        return view('admin.agenda.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $validated = $request->validate([
            'gambar'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_kegiatan'    => 'required|string|max:255',
            'tanggal_kegiatan' => 'required|date',
            'lokasi'           => 'required|string|max:255',
            'penyelenggara'    => 'required|string|max:255',
        ], [
            'gambar.image'              => 'File harus berupa gambar (jpg, jpeg, png, webp).',
            'gambar.max'                => 'Ukuran gambar maksimal 2 MB.',
            'nama_kegiatan.required'    => 'Nama kegiatan wajib diisi.',
            'tanggal_kegiatan.required' => 'Tanggal kegiatan wajib diisi.',
            'lokasi.required'           => 'Lokasi kegiatan wajib diisi.',
            'penyelenggara.required'    => 'Penyelenggara wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $mime = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $validated['gambar'] = 'data:' . $mime . ';base64,' . $base64;
        }

        $agenda->update($validated);

        return redirect()->route('agenda.index')->with('success', 'Data agenda kegiatan berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        $agenda->delete();

        return redirect()->route('agenda.index')->with('success', 'Data agenda kegiatan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $agendas = Agenda::orderBy('tanggal_kegiatan', 'desc')->get();
        return view('admin.agenda.pdf', compact('agendas'));
    }
}

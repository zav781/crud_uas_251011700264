<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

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
            $dir = public_path('uploads/agenda');
            File::ensureDirectoryExists($dir);
            $filename = time() . '_' . uniqid() . '.' . $request->file('gambar')->getClientOriginalExtension();
            $request->file('gambar')->move($dir, $filename);
            $validated['gambar'] = 'uploads/agenda/' . $filename;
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
            if ($agenda->gambar && File::exists(public_path($agenda->gambar))) {
                File::delete(public_path($agenda->gambar));
            }
            $dir = public_path('uploads/agenda');
            File::ensureDirectoryExists($dir);
            $filename = time() . '_' . uniqid() . '.' . $request->file('gambar')->getClientOriginalExtension();
            $request->file('gambar')->move($dir, $filename);
            $validated['gambar'] = 'uploads/agenda/' . $filename;
        }

        $agenda->update($validated);

        return redirect()->route('agenda.index')->with('success', 'Data agenda kegiatan berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        if ($agenda->gambar && File::exists(public_path($agenda->gambar))) {
            File::delete(public_path($agenda->gambar));
        }
        $agenda->delete();

        return redirect()->route('agenda.index')->with('success', 'Data agenda kegiatan berhasil dihapus.');
    }

        public function exportPdf()
    {
        $agendas = Agenda::orderBy('tanggal_kegiatan', 'desc')->get();
        return view('admin.agenda.pdf', compact('agendas'));
    }

}

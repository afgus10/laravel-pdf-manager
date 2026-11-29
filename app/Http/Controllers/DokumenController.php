<?php
 
namespace App\Http\Controllers;
 
use App\Models\Dokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
 
class DokumenController extends Controller
{
    public function index()
    {
        $dokumens = Dokumen::latest()->get();
 
        return view('dokumen.index', compact('dokumens'));
    }
 
    public function store(Request $request)
    {
        $request->validate([
            'file_docs' => 'required|file|mimes:pdf|mimetypes:application/pdf|max:2048',
        ], [
            'file_docs.required' => 'Pilih dokumen PDF terlebih dahulu.',
            'file_docs.mimes' => 'File harus berformat PDF.',
            'file_docs.mimetypes' => 'Tipe file harus PDF.',
            'file_docs.max' => 'Ukuran file maksimal 2 MB.',
        ]);
 
        $file = $request->file('file_docs');
        $namaAsli = $file->getClientOriginalName();
        $path = $file->store('dokumen', 'public');
 
        Dokumen::create([
            'nama_asli' => $namaAsli,
            'nama_file' => basename($path),
            'path_file' => $path,
            'ukuran' => $file->getSize(),
        ]);
 
        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil diunggah.');
    }
 
    public function show(Dokumen $dokumen)
    {
        abort_unless(
            Storage::disk('public')->exists($dokumen->path_file),
            404
        );
 
        return response()->file(
            Storage::disk('public')->path($dokumen->path_file),
            ['Content-Type' => 'application/pdf']
        );
    }
 
    public function download(Dokumen $dokumen)
    {
        abort_unless(
            Storage::disk('public')->exists($dokumen->path_file),
            404
        );
 
        return Storage::disk('public')->download(
            $dokumen->path_file,
            $dokumen->nama_asli
        );
    }
}

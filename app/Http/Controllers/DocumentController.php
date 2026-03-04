<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Mengambil data dokumen beserta relasi kategori dan usernya
        $documents = Document::with(['category', 'user'])->latest()->paginate(10);

        return view('documents.index', compact('documents'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::all();
        
        return view('documents.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // 1. Validasi Input (File wajib ada, maksimal 5MB)
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:5120', // Maks 5MB (5120 KB)
        ]);

        // 2. Simpan File ke folder storage/app/public/documents
        // File akan otomatis diberi nama acak (hash) oleh Laravel agar tidak bentrok
        $filePath = $request->file('file')->store('documents', 'public');

        // 3. Simpan data ke Database
        Document::create([
            'user_id' => auth()->id(), // Admin yang sedang login
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
        ]);

        // 4. Redirect kembali dengan pesan sukses
        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil diunggah!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $document = Document::findOrFail($id);
        $categories = Category::all();
        
        return view('documents.edit', compact('document', 'categories'));
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $document = Document::findOrFail($id);

        // 1. Validasi Input (File bersifat 'nullable' alias boleh kosong)
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        $filePath = $document->file_path; // Simpan path lama sebagai default

        // 2. Jika Admin mengunggah file baru
        if ($request->hasFile('file')) {
            // Hapus file fisik lama dari server
            if ($document->file_path) {
                Storage::disk('public')->delete($document->file_path);
            }
            // Simpan file yang baru
            $filePath = $request->file('file')->store('documents', 'public');
        }

        // 3. Update data di database
        $document->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
        ]);

        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $document = Document::findOrFail($id);

        // Hapus file fisik dari server
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
        
        // Hapus data dari database
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil dihapus!');
    }
}

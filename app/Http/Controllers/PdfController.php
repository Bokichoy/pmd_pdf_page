<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PdfFile;

class PdfController extends Controller
{
    // Show all files
    public function index($category = null)
{
    if ($category && $category !== 'All') {
        $files = PdfFile::where('category', $category)->orderBy('created_at', 'desc')->get();
    } else {
        $files = PdfFile::orderBy('created_at', 'desc')->get();
    }

    return view('dashboard', compact('files', 'category'));
}


    // Show upload form
    public function create()
    {
        return view('upload');
    }

    // Store file
    public function store(Request $request)
    {
        // Validate (20 MB max)
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'pdf' => 'required|mimes:pdf|max:20480', // 20 MB
        ]);

        // Save file physically
        $path = $request->file('pdf')->store('pdfs', 'public');

        // Save record in database
        PdfFile::create([
            'title' => $request->title,
            'category' => $request->category,
            'file_path' => $path,
        ]);

        return redirect()->route('dashboard')->with('success', 'PDF Uploaded Successfully.');
    }

    // View file
         public function show($id)
            {
                $file = PdfFile::findOrFail($id);
                return view('view', compact('file'));
            }

}

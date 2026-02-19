<?php

namespace App\Http\Controllers\Provider;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProviderGallery;
use App\Models\ProviderDocument;
class ProviderGalleryController extends Controller
{
  
    public function index()
    {
        $provider = auth()->user();
        return view('provider.gallery.index', compact('provider'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gallery.*' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        foreach ($request->file('gallery') as $image) {
            $path = $image->store('provider_gallery', 'public');

            ProviderGallery::create([
                'user_id' => auth()->id(),
                'image' => $path,
            ]);
        }

        return back()->with('success', 'Images uploaded successfully.');
    }

    public function destroy($id)
    {
        $gallery = ProviderGallery::findOrFail($id);

        if ($gallery->user_id != auth()->id()) {
            abort(403);
        }

        $gallery->delete();

        return back()->with('success', 'Image deleted.');
    }

    public function documents()
    {
        $provider = auth()->user();
        // dd($provider->documents);
        $documents = $provider->documents;
        return view('provider.gallery.documents', compact('documents'));
    }

    public function documentsstore(Request $request)
    {
        
        $request->validate([
            'document_type' => 'required',
            'document_file' => 'required|file|mimes:jpg,png,pdf|max:2048',
        ]);

        $path = $request->file('document_file')->store('documents', 'public');
    // dd($path);
        ProviderDocument::create([
            'user_id' => auth()->id(),
            'document_type' => $request->document_type,
            'document_file' => $path,
        ]);

        return back()->with('success', 'Document uploaded successfully');
    }
}

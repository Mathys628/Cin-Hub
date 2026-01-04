<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    const  MEDIA_PATH = 'medias';
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,mp4,mp3,mov,avi,pdf|max:20480',
            'description' => 'nullable|string',
            'film_id' => 'required|exists:films,id',
        ]);

        $file = $request->file('file');
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        // IMPORTANT : disque public
        $path = $file->storeAs(self::MEDIA_PATH, $filename, 'public');

        Media::create([
            'type' => $file->getMimeType(),
            'url' => $path,
            'description' => $request->input('description', ''),
            'film_id' => $request->film_id,
        ]);

        return back()->with('success', 'Média ajouté avec succès.');
    }


    public function delete($id) {
        $media = Media::findOrFail($id);
        $filename = $media->filename;
        $path = $media->url;
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
        $media->delete();

        return redirect()->back()
            ->with('alert.type', 'success')
            ->with('alert.message', 'Le fichier a été supprimé avec succès.');
    }
}

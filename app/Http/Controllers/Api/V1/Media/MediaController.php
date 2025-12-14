<?php

namespace App\Http\Controllers\Api\V1\Media;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Filesystem\FilesystemAdapter;

class MediaController extends Controller {
    public function store(Request $r){
        $r->validate(['file'=>'required|image|max:5120']);
        $path = $r->file('file')->store('ecoparques','public');
        return response()->json([
            'disk' => 'public',
            'path' => $path,
            //'url'  => Storage::disk('public')->url($path),
            
            $url = asset('storage/'.$path),

        ]);
    }
    public function destroy(string $disk, string $path){
        Storage::disk($disk)->delete($path);
        return response()->json(['deleted'=>true]);
    }
}

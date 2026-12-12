<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audio;

class AudioController extends Controller
{
    public function index()
    {
        return view('upload');
    }

    public function upload(Request $request)
{
    $request->validate([
        'audio' => 'required|file|mimetypes:audio/webm,audio/wav,audio/mp3|max:10240',
    ]);

    $file = $request->file('audio');
    $filename = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('uploads'), $filename);

    // بإمكانك هنا الآن تمرر الملف لتحليله

    Audio::create([
        'filename' => $filename,
        'original_name' => $file->getClientOriginalName(),
    ]);

    return redirect()->back()->with('success', 'تم تسجيل الصوت بنجاح!');
}

}

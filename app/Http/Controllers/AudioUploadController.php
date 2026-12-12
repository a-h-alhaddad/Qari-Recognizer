<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class AudioUploadController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'audio' => 'required|file|mimes:mp3,wav,webm,mp4,mov|max:20480',
        ]);

        $file = $request->file('audio');
        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $filePath = public_path('uploads/' . $fileName);
        $file->move(public_path('uploads'), $fileName);

        $extension = strtolower($file->getClientOriginalExtension());
        $finalPath = $filePath;

        if ($extension !== 'wav') {
            $wavName = Str::uuid() . '.wav';
            $wavPath = public_path('uploads/' . $wavName);

            $ffmpeg = 'D:\\ffmpeg-2025-06-28-git-cfd1f81e7d-essentials_build\\bin\\ffmpeg.exe';
            $convertCommand = "\"$ffmpeg\" -i \"$filePath\" -ac 1 -ar 16000 \"$wavPath\" 2>&1";
            exec($convertCommand, $convertOutput, $convertStatus);

            if ($convertStatus !== 0) {
                return back()->with('qari_name', 'فشل التحويل.');
            }

            unlink($filePath);

            $finalPath = $wavPath;
        }

        $python = 'C:\\Users\\azxda\\AppData\\Local\\Programs\\Python\\Python310\\python.exe';
        $script = base_path('qari_ai/predict_qari.py');
        $command = "\"{$python}\" \"{$script}\" \"{$finalPath}\" 2>&1";

        exec($command, $output, $status);

        if ($status !== 0 || empty($output)) {
            return back()->with('qari_name', 'لم يتم التعرف على القارئ.');
        }

        return back()->with('qari_name', trim($output[count($output) - 1] ?? 'لم يتم التعرف على القارئ.'));
    }
}

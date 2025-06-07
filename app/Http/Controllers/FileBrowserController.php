<?php

namespace App\Http\Controllers;

use App\Models\MenuAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FileBrowserController extends Controller
{
    public function browse($token, $path = null)
    {

  $basePath = public_path();
        $fullPath = $path ? $basePath . '/' . $path : $basePath;

        if (!File::exists($fullPath)) {
            abort(404);
        }

        $folders = collect(File::directories($fullPath))->map(function ($item) use ($basePath) {
            return str_replace($basePath . '/', '', $item);
        });

        $files = collect(File::files($fullPath))->map(function ($file) use ($basePath) {
            $relativePath = str_replace($basePath . '/', '', $file->getRealPath());
            return [
                'name' => $file->getFilename(),
                'path' => $relativePath,
                'ext' => $file->getExtension(),
                'url' => asset($relativePath),
            ];
        });


        $menus = MenuAdmin::get();


        return view('admin.file_browser', [
            'folders' => $folders,
            'files' => $files,
            'currentPath' => $path,
            'menus' => $menus
        ]);

    }

    public function upload(Request $request, $path = null)
    {
        $request->validate([
            'file' => 'required|file|max:51200'
        ]);

        $baseDir = public_path('files');
        $uploadPath = $baseDir . ($path ? '/' . $path : '');

        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $file = $request->file('file');
        $file->move($uploadPath, $file->getClientOriginalName());

        return redirect()->back()->with('success', 'فایل با موفقیت آپلود شد.');
    }
}

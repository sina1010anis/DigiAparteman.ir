<?php

namespace App\Repo\System;

use App\Repo\Delete\DeleteForId;
use Illuminate\Http\Request;

class UploadFile
{

    public static function upload(Request $request, $name_file, $folder = '')
    {

        return ($request->file($name_file) != null) ? $request->file($name_file)->store($folder) : null;

    }

    public static function update(Request $request, $name_file, $path, $folder = '')
    {

        if ($request->file($name_file) != null) {

            (new DeleteForId())->deleteFile($path);

            return $request->file($name_file)->store($folder);

        }

        return $path;

    }

    public static function move($name_file, $folder)
    {

        return self::moveFromTemp($name_file, $folder);

    }

    public static function moveFromTemp($fileName, $finalFolder)
    {
        if (!$fileName) return null;

        $tempPath = storage_path("app/public/temp/{$fileName}");

        $finalPath = storage_path("app/public/{$finalFolder}/{$fileName}");

        if (file_exists($tempPath)) {

            rename($tempPath, $finalPath);

            return "{$finalFolder}/{$fileName}";

        }

        return null;
    }

}

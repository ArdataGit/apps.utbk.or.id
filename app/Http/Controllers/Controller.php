<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected function storeUploadedFile($file, string $destinationPath, string $prefix, array $allowedExtensions, int $maxBytes = 5242880): string
    {
        if (!$file || !$file->isValid()) {
            abort(response()->json(['status' => false, 'message' => 'File tidak valid'], 422));
        }

        if ($file->getSize() > $maxBytes) {
            abort(response()->json(['status' => false, 'message' => 'Ukuran file terlalu besar'], 422));
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $allowedExtensions = array_map('strtolower', $allowedExtensions);
        if (!in_array($extension, $allowedExtensions, true)) {
            abort(response()->json(['status' => false, 'message' => 'Jenis file tidak diizinkan'], 422));
        }

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true) && !@getimagesize($file->getRealPath())) {
            abort(response()->json(['status' => false, 'message' => 'File gambar tidak valid'], 422));
        }

        if ($extension === 'pdf') {
            $handle = @fopen($file->getRealPath(), 'rb');
            $signature = $handle ? fread($handle, 4) : '';
            if ($handle) {
                fclose($handle);
            }
            if ($signature !== '%PDF') {
                abort(response()->json(['status' => false, 'message' => 'File PDF tidak valid'], 422));
            }
        }

        if (!is_dir($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $fileName = $prefix . '_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $extension;
        $file->move($destinationPath, $fileName);

        return $destinationPath . $fileName;
    }
}

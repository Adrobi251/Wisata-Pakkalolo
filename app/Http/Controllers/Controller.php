<?php

namespace App\Http\Controllers;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Throwable;

abstract class Controller
{
    /**
     * Simpan berkas unggahan ke disk upload aktif atau lempar galat validasi jika gagal.
     */
    protected function storeUpload(UploadedFile $file, string $directory, string $errorKey, string $errorMessage): string
    {
        try {
            $path = $file->store($directory, config('filesystems.uploads'));
        } catch (Throwable $exception) {
            report($exception);
            $path = false;
        }

        if (! is_string($path) || $path === '' || $path === '0') {
            throw ValidationException::withMessages([$errorKey => $errorMessage]);
        }

        return $path;
    }
}

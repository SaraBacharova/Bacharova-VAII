<?php

// Vytvorené s pomocou AI

namespace App\Helpers;

use App\Configuration;
use Framework\Http\UploadedFile;

/** Kontrola, ukladanie a mazanie obálok kníh. */
class CoverStorage
{
    private const MAX_SIZE = 2 * 1024 * 1024; // 2 MB
    private const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    private const SUBDIR = 'covers';

    /** Vráti text chyby alebo null, ak je súbor v poriadku. */
    public static function validate(UploadedFile $file): ?string
    {
        if (!$file->isOk()) {
            return 'Obrázok sa nepodarilo nahrať (súbor môže byť príliš veľký).';
        }
        if ($file->getSize() > self::MAX_SIZE) {
            return 'Obrázok môže mať najviac 2 MB.';
        }
        if (self::detectMime($file->getFileTempPath()) === null) {
            return 'Povolené formáty sú JPG, PNG a WebP.';
        }
        return null;
    }

    /** Uloží súbor s náhodným názvom a vráti cestu (napr. covers/abc.jpg) alebo null pri chybe. */
    public static function store(UploadedFile $file, string $subdir = self::SUBDIR): ?string
    {
        $mime = self::detectMime($file->getFileTempPath());
        if ($mime === null) {
            return null;
        }

        $dir = self::directory($subdir);
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            return null;
        }

        $name = bin2hex(random_bytes(16)) . '.' . self::TYPES[$mime];
        return $file->store($dir . $name) ? $subdir. '/' . $name : null;
    }

    /** Zmaže súbor obálky z disku (ak existuje). */
    public static function delete(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }
        $subdir = dirname($path) === 'avatars' ? 'avatars' : self::SUBDIR;
        $full = self::directory($subdir) . basename($path); // basename bráni úniku z priečinka
        if (is_file($full)) {
            unlink($full);
        }
    }

    /** Typ súboru zisťujeme z jeho obsahu, nie z názvu ani z údaja od prehliadača. */
    private static function detectMime(string $path): ?string
    {
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        if ($mime === false || !isset(self::TYPES[$mime]) || @getimagesize($path) === false) {
            return null;
        }
        return $mime;
    }

    private static function directory(string $subdir): string
    {
        return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR
            . Configuration::UPLOAD_DIR . $subdir . DIRECTORY_SEPARATOR;
    }
}
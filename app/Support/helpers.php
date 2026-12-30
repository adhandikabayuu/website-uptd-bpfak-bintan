<?php

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

if (! function_exists('berkas')) {
    /** URL berkas unggahan di storage/app/public/uploads. */
    function berkas(?string $path): ?string
    {
        return $path ? asset('storage/uploads/'.$path) : null;
    }
}

if (! function_exists('bersih')) {
    /** Membersihkan HTML dari CKEditor sebelum disimpan (mencegah XSS). */
    function bersih(?string $html): ?string
    {
        if (blank($html)) {
            return null;
        }
        $config = (new HtmlSanitizerConfig())
            ->allowSafeElements()
            ->allowRelativeLinks()
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->withMaxInputLength(200000);

        return trim((new HtmlSanitizer($config))->sanitize($html)) ?: null;
    }
}

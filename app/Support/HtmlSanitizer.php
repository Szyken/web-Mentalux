<?php

namespace App\Support;

class HtmlSanitizer
{
    /**
     * Tag HTML yang diizinkan dalam konten artikel.
     */
    private const ALLOWED_TAGS = '<p><br><b><strong><i><em><u><h2><h3><h4><ul><ol><li><blockquote><a><img><figure><figcaption><table><thead><tbody><tr><th><td><hr><span><div>';

    /**
     * Bersihkan HTML dari tag/atribut berbahaya:
     * - Buang <script>, <iframe>, <object>, <embed>, <form>, <style> dan isinya.
     * - Buang semua atribut event (onclick, onerror, dst.) dan javascript:/vbscript:/data: URI.
     * - Sisakan hanya tag pada allowlist di atas.
     */
    public static function clean(string $html): string
    {
        // 1. Buang elemen berbahaya beserta isinya
        $html = preg_replace('#<(script|iframe|object|embed|form|style)\b[^>]*>.*?</\1>#is', '', $html);

        // 2. Buang elemen berbahaya self-closing / tanpa pasangan
        $html = preg_replace('#<(script|iframe|object|embed|form|style)\b[^>]*/?>#is', '', $html);

        // 3. Buang semua atribut event handler (on*)
        $html = preg_replace('/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);

        // 4. Buang atribut dengan URI berbahaya (javascript:, vbscript:, data: kecuali data:image)
        $html = preg_replace_callback(
            '/(href|src|action|xlink:href)\s*=\s*("([^"]*)"|\'([^\']*)\'|([^\s>]+))/i',
            function ($m) {
                $value = $m[3] ?? $m[4] ?? $m[5] ?? '';
                $trimmed = trim(preg_replace('/[\s\x00-\x1F]/', '', $value));
                if (preg_match('/^(javascript|vbscript|data):/i', $trimmed)
                    && !preg_match('/^data:image\//i', $trimmed)) {
                    return '';
                }
                return $m[0];
            },
            $html
        );

        // 5. Buang atribut style yang mengandung expression/url() (vektor lama, tetap disaring)
        $html = preg_replace('/\sstyle\s*=\s*("[^"]*(expression|url)\s*\([^"]*")/i', '', $html);

        // 6. Terapkan allowlist tag
        return strip_tags($html, self::ALLOWED_TAGS);
    }
}

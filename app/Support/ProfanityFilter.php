<?php

namespace App\Support;

class ProfanityFilter
{
    /**
     * Daftar kata umpatan/kasar (Indonesia & Inggris) yang otomatis disensor di chat.
     *
     * @return array<int, string>
     */
    public static function words(): array
    {
        return [
            // Indonesia
            'anjing', 'anjir', 'anjrit', 'bangsat', 'bajingan', 'bego', 'tolol',
            'goblok', 'goblog', 'kontol', 'memek', 'ngentot', 'entot', 'jancok',
            'jancuk', 'dancok', 'asu', 'kampret', 'keparat', 'brengsek', 'bangke',
            'sialan', 'taik', 'tai', 'lonte', 'perek', 'pelacur', 'kimak', 'pukimak',
            'bacot', 'bgst', 'ajg', 'njing', 'sundal', 'cibai', 'pantek', 'pecun',
            // English
            'motherfucker', 'bullshit', 'asshole', 'fucking', 'fucker', 'fuck',
            'bitch', 'bastard', 'shit', 'whore', 'slut', 'cunt', 'dick', 'pussy',
        ];
    }

    /**
     * Ubah kata menjadi bentuk sensor (contoh: "anjing" -> "a****g", "asu" -> "a*u").
     */
    public static function maskWord(string $word): string
    {
        $len = mb_strlen($word);
        if ($len <= 2) {
            return str_repeat('*', $len);
        }

        return mb_substr($word, 0, 1)
            . str_repeat('*', $len - 2)
            . mb_substr($word, -1);
    }

    /**
     * Escape pesan (aman dari XSS), konversi newline, dan bungkus kata kasar
     * dengan span yang bisa diklik untuk melihat/menyembunyikan kata aslinya.
     */
    public static function formatHtml(string $text): string
    {
        $escaped = e($text);
        $escapedWords = array_map(fn($w) => preg_quote($w, '/'), self::words());
        $pattern = '/\b(' . implode('|', $escapedWords) . ')\b/iu';

        $formatted = preg_replace_callback($pattern, function ($matches) {
            $original = $matches[0];
            $masked = self::maskWord($original);

            return '<span class="censored-word" role="button" tabindex="0"'
                . ' data-original="' . $original . '"'
                . ' data-masked="' . $masked . '"'
                . ' data-revealed="0"'
                . ' title="Kata disensor — klik untuk lihat/sembunyikan">'
                . $masked
                . '</span>';
        }, $escaped);

        return nl2br($formatted ?? $escaped);
    }
}

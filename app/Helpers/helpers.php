<?php

// in app/Helpers/helpers.php

use Illuminate\Support\Facades\App;

if (! function_exists('makePersianSlug')) {
    function makePersianSlug($string)
    {
        if (empty($string)) {
            return '';
        }

        // Make sure we're working with UTF-8 encoding
        $string = mb_convert_encoding($string, 'UTF-8', 'UTF-8');

        // Replace spaces with dashes
        $string = str_replace(' ', '-', $string);

        // Replace Persian/Arabic specific punctuation with dashes
        $string = str_replace(['،', '؛', '.', ',', ';', ':', '!', '?', '؟'], '-', $string);

        // Replace all illegal URL characters with dashes
        $string = str_replace([
            // Persian punctuation
            '،',
            '؛',
            '؟',
            '٪',
            '٫',
            '٬',
            // Common punctuation
            '.',
            ',',
            ';',
            ':',
            '|',
            ')',
            '(',
            '[',
            ']',
            '{',
            '}',
            // Special characters
            '#',
            '$',
            '%',
            '^',
            '&',
            '*',
            '<',
            '>',
            '!',
            '?',
            '@',
            // Quotes and apostrophes
            '"',
            "'",
            '`',
            // Slashes and backslashes (FIXED)
            '/',
            '\\',
            // Other symbols
            '~',
            '=',
            '+',
            '_',
            '°',
            '§',
            '¶',
            '•',
            '©',
            '®',
            '™',
            // Space-like characters (FIXED)
            "\t",
            "\n",
            "\r",
            // Mathematical symbols
            '×',
            '÷',
            '±',
            '≤',
            '≥',
            '≠',
            '∞',
            '∑',
            '∆',
            '∏',
            // Currency symbols
            '€',
            '£',
            '¥',
            '₹',
            '₽',
            '₩',
            '₪',
            '₨',
            '₦',
            '₡',
            // Additional Persian/Arabic characters that might cause issues
            '٠',
            '١',
            '٢',
            '٣',
            '٤',
            '٥',
            '٦',
            '٧',
            '٨',
            '٩',
            // Other problematic characters
            '¡',
            '¿',
            '«',
            '»',
            '‹',
            '›',
            '„',
            '‚',
            '…',
            '–',
            '—',
        ], '-', $string);

        // Replace multiple dashes with a single dash
        while (strpos($string, '--') !== false) {
            $string = str_replace('--', '-', $string);
        }

        // Remove dashes from beginning and end
        $string = trim($string, '-');

        // Truncate if too long (optional)
        if (mb_strlen($string) > 100) {
            $string = mb_substr($string, 0, 100, 'UTF-8');
            // Ensure we don't cut in the middle of a character
            $string = trim($string, '-');
        }

        return $string;
    }
}

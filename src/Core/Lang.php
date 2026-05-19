<?php
// src/Core/Lang.php

class Lang {
    private static $translations = [];
    private static $currentLang = 'fr';

    public static function init($lang = 'fr') {
        self::$currentLang = $lang;
        $file = dirname(__DIR__, 2) . "/lang/{$lang}.php";
        if (file_exists($file)) {
            self::$translations = require $file;
        } else {
            // fallback to fr
            self::$translations = require dirname(__DIR__, 2) . "/lang/fr.php";
        }
    }

    public static function get($key, $replacements = []) {
        $str = self::$translations[$key] ?? $key;
        foreach ($replacements as $search => $replace) {
            $str = str_replace(':' . $search, $replace, $str);
        }
        return $str;
    }

    public static function current() {
        return self::$currentLang;
    }
}

// Global helper for views
function t($key, $replacements = []) {
    return Lang::get($key, $replacements);
}

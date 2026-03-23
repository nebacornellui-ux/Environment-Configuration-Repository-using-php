<?php
class Env {
    private static $vars = [];

    public static function load($file) {
        if (!file_exists($file)) {
            throw new Exception("Environment file not found.");
        }

        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) continue; 
            list($key, $value) = explode('=', $line, 2);
            self::$vars[trim($key)] = trim($value);
        }
    }

    public static function get($key, $default = null) {
        return self::$vars[$key] ?? $default;
    }
}
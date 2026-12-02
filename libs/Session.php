<?php

class Session
{
    public static function init() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set(string $key, string $value) {
        self::init();
        $_SESSION[$key] = $value;
    }

    public static function get(string $key) {
        self::init();
        return $_SESSION[$key] ?? null;
    }

    public static function reset(string $key, string $value) {
        self::init();
        $_SESSION[$key] = $value;
    }

    public static function destroy() {
        self::init();
        $_SESSION = [];
        session_destroy();
    }
}

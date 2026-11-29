<?php

class Session
{
    public static function initialize() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set(string $key, string $value) {
        self::initialize();
        $_SESSION[$key] = $value;
    }

    public static function get(string $key) {
        self::initialize();
        return $_SESSION[$key] ?? null;
    }

    public static function reset(string $key, string $value) {
        self::initialize();
        $_SESSION[$key] = $value;
    }

    public static function destroy() {
        self::initialize();
        $_SESSION = [];
        session_destroy();
    }
}

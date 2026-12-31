<?php
class Auth {
    public static function check() { return !empty($_SESSION['user']); }
    public static function admin() { return ($_SESSION['user']['role'] ?? '') === 'admin'; }
    public static function token() { return $_SESSION['csrf_token'] ?? ($_SESSION['csrf_token'] = bin2hex(random_bytes(32))); }
    public static function field() { return '<input type="hidden" name="csrf" value="' . self::token() . '">'; }
}

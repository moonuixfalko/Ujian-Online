<?php

namespace Core;

class Auth
{
    public static function login(int $userId, string $username, string $role): void
    {
        Session::set('user_id', $userId);
        Session::set('username', $username);
        Session::set('role', $role);
        Session::set('logged_in', true);
    }
    
    public static function logout(): void
    {
        Session::destroy();
    }
    
    public static function check(): bool
    {
        return Session::has('logged_in') && Session::get('logged_in') === true;
    }
    
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        
        return [
            'id' => Session::get('user_id'),
            'username' => Session::get('username'),
            'role' => Session::get('role')
        ];
    }
    
    public static function isAdmin(): bool
    {
        return self::check() && Session::get('role') === 'admin';
    }
    
    public static function isStudent(): bool
    {
        return self::check() && Session::get('role') === 'student';
    }
    
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /ujian-online/index.php?page=login');
            exit;
        }
    }
    
    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            header('Location: /ujian-online/index.php?page=dashboard');
            exit;
        }
    }
}

<?php

namespace Controllers;

use Core\Auth;
use Core\Session;
use Models\User;

class AuthController
{
    private User $userModel;
    
    public function __construct()
    {
        $this->userModel = new User();
    }
    
    public function showLogin(): void
    {
        if (Auth::check()) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        require __DIR__ . '/../views/auth/login.php';
    }
    
    public function login(): void
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            Session::set('error', 'Username dan password harus diisi');
            header('Location: index.php?page=login');
            exit;
        }
        
        $user = $this->userModel->findByUsername($username);
        
        if (!$user || !password_verify($password, $user['password'])) {
            Session::set('error', 'Username atau password salah');
            header('Location: index.php?page=login');
            exit;
        }
        
        Auth::login((int)$user['id'], $user['username'], $user['role']);
        Session::remove('error');
        
        header('Location: index.php?page=dashboard');
        exit;
    }
    
    public function logout(): void
    {
        Auth::logout();
        header('Location: index.php?page=login');
        exit;
    }
    
    public function showRegister(): void
    {
        if (Auth::check()) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        require __DIR__ . '/../views/auth/register.php';
    }
    
    public function register(): void
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $email = $_POST['email'] ?? '';
        $fullName = $_POST['full_name'] ?? '';
        
        if (empty($username) || empty($password)) {
            Session::set('error', 'Username dan password harus diisi');
            header('Location: index.php?page=register');
            exit;
        }
        
        if ($password !== $confirmPassword) {
            Session::set('error', 'Password tidak cocok');
            header('Location: index.php?page=register');
            exit;
        }
        
        // Check if username exists
        $existingUser = $this->userModel->findByUsername($username);
        if ($existingUser) {
            Session::set('error', 'Username sudah digunakan');
            header('Location: index.php?page=register');
            exit;
        }
        
        $userId = $this->userModel->create([
            'username' => $username,
            'password' => $password,
            'email' => $email,
            'full_name' => $fullName,
            'role' => 'student'
        ]);
        
        if ($userId) {
            Session::set('success', 'Registrasi berhasil, silakan login');
            header('Location: index.php?page=login');
        } else {
            Session::set('error', 'Registrasi gagal');
            header('Location: index.php?page=register');
        }
        exit;
    }
}

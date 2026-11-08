<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Customer;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->view('auth/login', ['pageTitle' => 'Sign In']);
    }

    public function login(): void
    {
        $this->requireCsrf();

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');

        if ($email === '' || $password === '') {
            set_flash('error', 'Email and password are required.');
            $this->redirect('/auth/login');
        }

        if ($this->isRateLimited($email, $ip)) {
            set_flash('error', 'Too many failed login attempts. Please try again in 15 minutes.');
            $this->redirect('/auth/login');
        }

        $user = User::findByEmail($email);

        if (!$user || !password_verify($password, (string) $user['password_hash'])) {
            $this->recordFailedLogin($email, $ip);
            set_flash('error', 'Invalid email or password.');
            $this->redirect('/auth/login');
        }

        if (!User::isActive($user)) {
            set_flash('error', 'This account has been deactivated. Please contact the administrator.');
            $this->redirect('/auth/login');
        }

        $this->clearLoginAttempts($email, $ip);

        $user = User::withRole((int) $user['id']);
        login_user($user);

        $intended = $_SESSION['intended'] ?? null;
        unset($_SESSION['intended']);

        if ($intended && str_starts_with($intended, '/') && !str_starts_with($intended, '//')) {
            $base = base_path();
            if ($base !== '' && str_starts_with($intended, $base)) {
                $intended = substr($intended, strlen($base));
            }
            $this->redirect($intended);
        }

        $this->redirect($this->homeForRole($user['role_name']));
    }

    private function isRateLimited(string $identifier, string $ip): bool
    {
        $db = \App\Core\Database::instance();
        $row = $db->fetch(
            "SELECT COUNT(*) AS c 
             FROM login_attempts 
             WHERE identifier = ? AND ip_address = ? AND attempted_at > (NOW() - INTERVAL 15 MINUTE)",
            [$identifier, $ip]
        );

        return ((int) ($row['c'] ?? 0)) >= 5;
    }

    private function recordFailedLogin(string $identifier, string $ip): void
    {
        $db = \App\Core\Database::instance();
        $db->execute(
            "INSERT INTO login_attempts (identifier, ip_address, attempted_at) VALUES (?, ?, NOW())",
            [$identifier, $ip]
        );
    }

    private function clearLoginAttempts(string $identifier, string $ip): void
    {
        $db = \App\Core\Database::instance();
        $db->execute(
            "DELETE FROM login_attempts WHERE identifier = ? AND ip_address = ?",
            [$identifier, $ip]
        );
    }

    public function showRegister(): void
    {
        $this->view('auth/register', ['pageTitle' => 'Create Account']);
    }

    public function register(): void
    {
        $this->requireCsrf();

        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $nationality = trim((string) ($_POST['nationality'] ?? ''));
        $passport = trim((string) ($_POST['passport_number'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirmation'] ?? '');

        $errors = [];

        if (mb_strlen($name) < 3) {
            $errors[] = 'Full name must be at least 3 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email address is required.';
        }
        if (mb_strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Password confirmation does not match.';
        }
        if (User::findByEmail($email)) {
            $errors[] = 'An account with this email already exists.';
        }

        if ($errors !== []) {
            set_old(array_diff_key($_POST, ['password' => true, 'password_confirmation' => true]));
            foreach ($errors as $error) {
                set_flash('error', $error);
            }
            $this->redirect('/auth/register');
        }

        $userId = User::create([
            'full_name' => $name,
            'email' => $email,
            'phone' => $phone === '' ? null : $phone,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'role_id' => 1,
        ]);

        Customer::create([
            'user_id' => $userId,
            'nationality' => $nationality === '' ? null : $nationality,
            'passport_number' => $passport === '' ? null : $passport,
        ]);

        $user = User::withRole($userId);
        login_user($user);
        set_flash('success', 'Welcome! Your account has been created.');

        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        $this->requireCsrf();
        logout_user();
        $this->redirect('/');
    }

    private function homeForRole(string $roleName): string
    {
        switch ($roleName) {
            case 'System Administrator':
                return '/admin';
            case 'Front Office Officer':
                return '/staff/front_office';
            case 'Operations Coordinator':
                return '/staff/operations_coordinator';
            case 'Finance Officer':
                return '/staff/finance';
            default:
                return '/dashboard';
        }
    }
}
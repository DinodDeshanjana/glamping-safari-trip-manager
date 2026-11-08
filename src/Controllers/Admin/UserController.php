<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Role;
use App\Models\User;

class UserController extends Controller
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $roleId = isset($_GET['role']) && is_numeric($_GET['role']) ? (int) $_GET['role'] : null;
        $roles = Role::all('id ASC');
        $validRoleIds = array_column($roles, 'id');

        if ($roleId !== null && !in_array($roleId, $validRoleIds, true)) {
            $roleId = null;
        }

        $this->view('admin/users/index', [
            'pageTitle' => 'Users',
            'items' => User::allWithRoles('u.id ASC', $q, $roleId),
            'roles' => $roles,
            'roleCounts' => User::countByRole(),
            'currentQ' => $q,
            'currentRole' => $roleId,
        ]);
    }

    public function create(): void
    {
        $this->view('admin/users/form', [
            'pageTitle' => 'New User',
            'item' => null,
            'roles' => Role::all('id ASC'),
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $roleId = (int) ($_POST['role_id'] ?? 1);
        $password = (string) ($_POST['password'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            set_flash('error', 'Name and a valid email are required.');
            $this->redirect('/admin/users/create');
        }

        if (mb_strlen($password) < 8) {
            set_flash('error', 'Password must be at least 8 characters.');
            $this->redirect('/admin/users/create');
        }

        if (User::findByEmail($email)) {
            set_flash('error', 'An account with this email already exists.');
            $this->redirect('/admin/users/create');
        }

        User::create([
            'full_name' => $name,
            'email' => $email,
            'phone' => $phone === '' ? null : $phone,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'role_id' => $roleId,
        ]);

        set_flash('success', 'User created.');
        $this->redirect('/admin/users');
    }

    public function edit(int $id): void
    {
        $item = User::find($id);

        if (!$item) {
            set_flash('error', 'User not found.');
            $this->redirect('/admin/users');
        }

        $this->view('admin/users/form', [
            'pageTitle' => 'Edit ' . $item['full_name'],
            'item' => $item,
            'roles' => Role::all('id ASC'),
        ]);
    }

    public function update(int $id): void
    {
        $this->requireCsrf();

        $user = User::find($id);

        if (!$user) {
            set_flash('error', 'User not found.');
            $this->redirect('/admin/users');
        }

        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $roleId = (int) ($_POST['role_id'] ?? 1);
        $password = (string) ($_POST['password'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            set_flash('error', 'Name and a valid email are required.');
            $this->redirect('/admin/users/' . $id . '/edit');
        }

        $existing = User::findByEmail($email);
        if ($existing && (int) $existing['id'] !== $id) {
            set_flash('error', 'An account with this email already exists.');
            $this->redirect('/admin/users/' . $id . '/edit');
        }

        // Never leave the system without an active administrator.
        $adminRoleId = User::roleIdByName('System Administrator');
        if ($adminRoleId > 0
            && (int) $user['role_id'] === $adminRoleId
            && $roleId !== $adminRoleId
            && User::activeCountForRole($adminRoleId, $id) === 0
        ) {
            set_flash('error', 'The last active System Administrator cannot be moved to another role.');
            $this->redirect('/admin/users/' . $id . '/edit');
        }

        $data = [
            'full_name' => $name,
            'email' => $email,
            'phone' => $phone === '' ? null : $phone,
            'role_id' => $roleId,
        ];

        if ($password !== '') {
            if (mb_strlen($password) < 8) {
                set_flash('error', 'New password must be at least 8 characters.');
                $this->redirect('/admin/users/' . $id . '/edit');
            }
            $data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
        }

        User::update($id, $data);
        set_flash('success', 'User updated.');
        $this->redirect('/admin/users');
    }

    public function destroy(int $id): void
    {
        $this->requireCsrf();

        if ($id === (int) auth_id()) {
            set_flash('error', 'You cannot deactivate your own account.');
            $this->redirect('/admin/users');
        }

        $user = User::find($id);

        if (!$user) {
            set_flash('error', 'User not found.');
            $this->redirect('/admin/users');
        }

        if (!User::isActive($user)) {
            set_flash('info', 'This account is already deactivated.');
            $this->redirect('/admin/users');
        }

        // Never leave the system without an active administrator.
        $adminRoleId = User::roleIdByName('System Administrator');
        if ($adminRoleId > 0
            && (int) $user['role_id'] === $adminRoleId
            && User::activeCountForRole($adminRoleId, $id) === 0
        ) {
            set_flash('error', 'The last active System Administrator cannot be deactivated.');
            $this->redirect('/admin/users');
        }

        // Soft delete: the account can no longer sign in, but bookings,
        // payments and invoices stay intact for reporting and audits.
        User::update($id, ['is_active' => 0]);
        set_flash('success', 'User account deactivated. Their bookings and payment history are preserved.');
        $this->redirect('/admin/users');
    }

    public function activate(int $id): void
    {
        $this->requireCsrf();

        $user = User::find($id);

        if (!$user) {
            set_flash('error', 'User not found.');
            $this->redirect('/admin/users');
        }

        if (User::isActive($user)) {
            set_flash('info', 'This account is already active.');
            $this->redirect('/admin/users');
        }

        User::update($id, ['is_active' => 1]);
        set_flash('success', 'User account reactivated.');
        $this->redirect('/admin/users');
    }
}
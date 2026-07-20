<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;

class Login extends BaseController
{
    /**
     * Login Page
     */
    public function index()
    {
        // Already Logged In
        if (session()->get('logged_in') === true) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    /**
     * Authenticate User
     */
    public function authenticate()
{
    $username = trim($this->request->getPost('username'));
    $password = $this->request->getPost('password');

    if ($username === '' || $password === '') {
        return redirect()->back()->with('error', 'Username and Password are required.');
    }

    $userModel = new \App\Models\UserModel();

    $user = $userModel->getUserByUsername($username);

    if (! $user) {
        return redirect()->back()->with('error', 'Invalid username or password.');
    }

    if ((int) $user['is_active'] !== 1) {
        return redirect()->back()->with('error', 'Your account is inactive.');
    }

    if ((int) $user['is_locked'] === 1) {
        return redirect()->back()->with('error', 'Your account is locked.');
    }

    if (! password_verify($password, $user['password_hash'])) {
        $userModel->update($user['user_id'], [
            'failed_attempt' => (int) $user['failed_attempt'] + 1,
        ]);

        return redirect()->back()->with('error', 'Invalid username or password.');
    }

    // Reset login counters
    $userModel->update($user['user_id'], [
        'failed_attempt' => 0,
        'last_login'     => date('Y-m-d H:i:s'),
    ]);

    session()->set([
        'logged_in'    => true,
        'user_id'      => $user['user_id'],
        'username'     => $user['username'],
        'full_name'    => $user['full_name'],
        'role_id'      => $user['role_id'],
        'employee_no'  => $user['employee_no'],
    ]);

    return redirect()->to('/dashboard');
}

    /**
     * Logout
     */
    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
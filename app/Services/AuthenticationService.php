<?php

namespace App\Services;

use App\Models\LoginHistoryModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;
use Config\Ims;

class AuthenticationService
{
    public function __construct(
        private readonly UserModel $userModel = new UserModel(),
        private readonly LoginHistoryModel $loginHistoryModel = new LoginHistoryModel(),
        private readonly Ims $imsConfig = new Ims(),
    ) {
    }

    /** @return array{success: bool, message: string} */
    public function attempt(array $credentials, IncomingRequest $request, Session $session): array
    {
        $username = trim((string) ($credentials['username'] ?? ''));
        $password = (string) ($credentials['password'] ?? '');

        if ($username === '' || $password === '') {
            return ['success' => false, 'message' => 'Username and password are required.'];
        }

        $user = $this->userModel->findActiveByUsername($username);

        if ($user === null || (int) $user['is_locked'] === 1) {
            $this->recordLoginAttempt($user['user_id'] ?? null, 'FAILED', 'Invalid credentials or locked account.', $request);

            return ['success' => false, 'message' => 'Invalid username or password.'];
        }

        if (! password_verify($password, $user['password_hash'])) {
            $failedAttempts = (int) $user['failed_attempt'] + 1;
            $isLocked = $failedAttempts >= $this->imsConfig->maximumFailedLoginAttempts;

            $this->userModel->update($user['user_id'], [
                'failed_attempt' => $failedAttempts,
                'is_locked' => $isLocked ? 1 : 0,
            ]);
            $this->recordLoginAttempt((int) $user['user_id'], 'FAILED', 'Invalid password.', $request);

            return ['success' => false, 'message' => 'Invalid username or password.'];
        }

        $this->userModel->update($user['user_id'], [
            'failed_attempt' => 0,
            'last_login' => date('Y-m-d H:i:s'),
        ]);
        $session->regenerate();
        $session->set($this->imsConfig->sessionUserKey, [
            'user_id' => (int) $user['user_id'],
            'role_id' => (int) $user['role_id'],
            'role_code' => $user['role_code'],
            'full_name' => $user['full_name'],
        ]);
        $this->recordLoginAttempt((int) $user['user_id'], 'SUCCESS', null, $request);

        return ['success' => true, 'message' => 'Login successful.'];
    }

    public function logout(IncomingRequest $request, Session $session): void
    {
        $user = $session->get($this->imsConfig->sessionUserKey);

        if (is_array($user) && isset($user['user_id'])) {
            $this->loginHistoryModel->closeActiveSession((int) $user['user_id']);
        }

        $session->remove($this->imsConfig->sessionUserKey);
        $session->regenerate(true);
    }

    private function recordLoginAttempt(?int $userId, string $status, ?string $remarks, IncomingRequest $request): void
    {
        $this->loginHistoryModel->recordAttempt(
            $userId,
            $status,
            $remarks,
            $request->getIPAddress(),
            (string) $request->getUserAgent(),
        );
    }
}

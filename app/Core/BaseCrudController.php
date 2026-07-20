<?php

declare(strict_types=1);

/**
 * ===========================================================
 * Incident Management System (IMS)
 * ===========================================================
 * File        : app/Core/BaseCrudController.php
 * Framework   : CodeIgniter 4.7.4
 * PHP         : 8.2+
 * Status      : Production Ready
 * ===========================================================
 */

namespace App\Core;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

abstract class BaseCrudController extends BaseController
{
    /**
     * Standard JSON Success Response
     */
    protected function success(
        string $message = 'Success',
        mixed $data = null,
        int $statusCode = ResponseInterface::HTTP_OK
    ) {
        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON([
                'success' => true,
                'message' => $message,
                'data'    => $data,
                'errors'  => [],
            ]);
    }

    /**
     * Standard JSON Error Response
     */
    protected function error(
        string $message = 'Error',
        array $errors = [],
        int $statusCode = ResponseInterface::HTTP_BAD_REQUEST
    ) {
        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON([
                'success' => false,
                'message' => $message,
                'data'    => null,
                'errors'  => $errors,
            ]);
    }

    /**
     * Validate incoming request.
     */
    protected function validateRequest(array $rules): bool
    {
        return $this->validate($rules);
    }

    /**
     * Return validation errors.
     */
    protected function validationErrors(): array
    {
        return $this->validator?->getErrors() ?? [];
    }

    /**
     * Check AJAX request.
     */
    protected function requireAjax()
    {
        if (! $this->request->isAJAX()) {

            return $this->error(
                'Invalid request.',
                [],
                ResponseInterface::HTTP_FORBIDDEN
            );
        }

        return null;
    }

    /**
     * Render module index page.
     */
    protected function renderIndex(
        string $view,
        array $data = []
    ) {
        return view($view, $data);
    }

    /**
     * Logged in user.
     */
    protected function currentUser(): ?array
    {
        $user = session(config('Ims')->sessionUserKey);

        return is_array($user)
            ? $user
            : null;
    }

    /**
     * Logged in User ID.
     */
    protected function currentUserId(): ?int
    {
        $user = $this->currentUser();

        return isset($user['id'])
            ? (int) $user['id']
            : null;
    }

    /**
     * Logged in Role ID.
     */
    protected function currentRoleId(): ?int
    {
        $user = $this->currentUser();

        return isset($user['role_id'])
            ? (int) $user['role_id']
            : null;
    }

    /**
     * Is User Logged In?
     */
    protected function isLoggedIn(): bool
    {
        return (bool) session()->get('logged_in');
    }

    /**
     * Return HTTP 404.
     */
    protected function notFound(string $message = 'Record not found.')
    {
        return $this->error(
            $message,
            [],
            ResponseInterface::HTTP_NOT_FOUND
        );
    }

    /**
     * Return HTTP 403.
     */
    protected function forbidden(string $message = 'Access denied.')
    {
        return $this->error(
            $message,
            [],
            ResponseInterface::HTTP_FORBIDDEN
        );
    }

    /**
     * Return HTTP 500.
     */
    protected function serverError(string $message = 'Internal server error.')
    {
        return $this->error(
            $message,
            [],
            ResponseInterface::HTTP_INTERNAL_SERVER_ERROR
        );
    }
}
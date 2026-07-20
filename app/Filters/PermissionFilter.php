<?php

namespace App\Filters;

use App\Services\AuthorizationService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PermissionFilter implements FilterInterface
{
    public function __construct(private readonly AuthorizationService $authorizationService = new AuthorizationService())
    {
    }

    public function before(RequestInterface $request, $arguments = null)
    {
        $permissionCode = $arguments[0] ?? null;
        $user = session(config('Ims')->sessionUserKey);

        if ($permissionCode === null || ! is_array($user) || ! isset($user['role_id'])) {
            return service('response')->setStatusCode(ResponseInterface::HTTP_FORBIDDEN);
        }

        if ($this->authorizationService->hasPermission((int) $user['role_id'], $permissionCode)) {
            return null;
        }

        if ($request instanceof IncomingRequest && $request->isAJAX()) {
            return service('response')->setStatusCode(ResponseInterface::HTTP_FORBIDDEN)
                ->setJSON(['message' => 'You do not have permission to perform this action.']);
        }

        return service('response')->setStatusCode(ResponseInterface::HTTP_FORBIDDEN)
            ->setBody(view('errors/html/error_403'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}

<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Obtener el usuario de la sesión
        $user = session()->get('user');

        // Si no hay un usuario en sesión, redirigir al login
        if (!$user) {
            return redirect()->to('/')->with('error', 'You must be logged in.');
        }

        // Si la ruta requiere roles específicos (por ejemplo: 'client' o 'admin')
        if ($arguments) {
            // Comprobar si el rol del usuario está en los roles permitidos para esta ruta
            if (!in_array($user['role'], $arguments)) {
                // Si el rol no está permitido, redirigir al login con mensaje de acceso denegado
                return redirect()->to('/')->with('error', 'Access denied.');
            }
        }

        // Si el rol es correcto, continuar con la solicitud
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No se requiere acción posterior
    }
}

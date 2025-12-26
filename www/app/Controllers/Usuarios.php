<?php

namespace App\Controllers;

use App\Models\UsuariosModel;

class Usuarios extends BaseController
{
    public function login()
    {
        // Instanciar el modelo de usuarios
        $model = new UsuariosModel();
    
        // Obtener datos del formulario
        $correo = $this->request->getPost('usuario');
        $password = $this->request->getPost('password');
    
        // Buscar usuario por correo
        $usuario = $model->where('correo', $correo)->first();
    
        if (!$usuario) {
            // Si el correo no existe
            return redirect()->back()->with('error', 'El usuario no está registrado.');
        }
    
        // Verificar la contraseña
        if (!password_verify($password, $usuario['contrasena'])) {
            // Si la contraseña no coincide
            return redirect()->back()->with('error', 'Contraseña incorrecta.');
        }
    
        // Guardar los datos del usuario en sesión (omitir la contraseña)
        session()->set([
            'id_usuario' => $usuario['id_usuario'],
            'nombre' => $usuario['nombre'],
            'correo' => $usuario['correo'],
            'isLoggedIn' => true,
        ]);
    
        // Redirigir al dashboard
        return redirect()->to('/cursos/index');
    }
    

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}

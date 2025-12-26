<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    // Muestra el formulario de login
    public function login()
    {
        return view('login');
    }

    // Muestra el formulario de registro
    public function register()
    {
        return view('register');
    }

    // Procesa el login
    public function loginPost()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        // Verificar si el usuario existe
        if ($user && password_verify($password, $user['password'])) {
            // Iniciar la sesión
            session()->set('user_id', $user['id']);
            session()->set('user_name', $user['nombre']);
            return redirect()->to('/dashboard');
        } else {
            return redirect()->to('/login')->with('error', 'Credenciales incorrectas');
        }
    }

    // Procesa el registro
    public function registerPost()
    {
        $nombre = $this->request->getPost('nombre');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirm_password = $this->request->getPost('confirm_password');

        // Validar si las contraseñas coinciden
        if ($password !== $confirm_password) {
            return redirect()->to('/register')->with('error', 'Las contraseñas no coinciden');
        }

        // Hash de la contraseña
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        $userModel = new UserModel();
        
        // Verificar si el email ya está registrado
        if ($userModel->where('email', $email)->first()) {
            return redirect()->to('/register')->with('error', 'El correo electrónico ya está registrado');
        }

        // Registrar el usuario
        $userModel->save([
            'nombre' => $nombre,
            'email' => $email,
            'password' => $passwordHash
        ]);

        return redirect()->to('/login')->with('message', 'Registro exitoso. Ahora puedes iniciar sesión');
    }

    // Cerrar sesión
    public function logout()
    {
        session()->remove('user_id');
        session()->remove('user_name');
        return redirect()->to('/login');
    }

    // Método para autenticar (reemplazando tu ejemplo anterior de `authenticate`)
    public function authenticate()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();

        // Verifica las credenciales del usuario
        if ($userModel->validateUser($username, $password)) {
            // Inicia la sesión si las credenciales son correctas
            $session = session();
            $session->set([
                'isLoggedIn' => true,
                'username' => $username
            ]);
            return redirect()->to('/dashboard'); // Redirige al panel de administración
        } else {
            return redirect()->to('/login')->with('error', 'Credenciales inválidas');
        }
    }
}

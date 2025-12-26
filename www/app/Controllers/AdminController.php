<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AdminController extends Controller
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Mostrar la lista de usuarios
    public function index()
    {
        // Obtener todos los usuarios
        $data['users'] = $this->userModel->findAll();
        return view('dashboard', $data);
    }

    public function register()
    {
        return view('register'); // Asegúrate de tener la vista 'register' creada
    }

}

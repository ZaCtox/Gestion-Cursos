<?php

namespace App\Controllers;

use App\Models\ProductoModel;
use CodeIgniter\Controller;

class Catalogo extends BaseController
{
    public function index()
    {
        $productoModel = new ProductoModel();
        $productos = $productoModel->findAll();  // Obtener todos los productos desde la base de datos

        // Pasar los productos a la vista
        return view('catalogo', ['title' => 'Catálogo', 'productos' => $productos]);
    }
}
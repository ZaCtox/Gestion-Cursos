<?php

namespace App\Controllers;

use App\Models\CursosModel;

class Cursos extends BaseController
{
    public function index()
    {
        $model = new CursosModel();
        $data['cursos'] = $model->findAll();
        return view('cursos/index', $data);
    }

    public function store()
    {
        $model = new CursosModel();
        $data = [
            'nombre_curso' => $this->request->getPost('nombre_curso'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio' => $this->request->getPost('precio'),
        ];
        $model->save($data);
        return redirect()->to('/cursos');
    }
}

<?php

namespace App\Controllers;

use App\Models\CourseModel;

class CourseController extends BaseController
{
    // Mostrar lista de cursos (accesible tanto para clientes como para admins)
    public function index()
    {
        // Obtener el usuario de la sesión
        $user = session()->get('user');

        // Si no hay usuario en sesión, redirigir a login
        if (!$user) {
            return redirect()->to('/login');
        }

        // Obtener todos los cursos
        $courseModel = new CourseModel();
        $courses = $courseModel->findAll();

        // Pasar los cursos y el usuario a la vista
        return view('courses/index', ['courses' => $courses, 'user' => $user]);
    }

    // Crear un curso (solo accesible para admins)
    public function create()
    {
        if (session()->get('user')['role'] !== 'admin') {
            return redirect()->to('/courses')->with('error', 'Acceso denegado.');
        }
        return view('courses/create');
    }

    // Guardar un curso (solo accesible para admins)
    public function store()
    {
        if (session()->get('user')['role'] !== 'admin') {
            return redirect()->to('/courses')->with('error', 'Acceso denegado.');
        }
    
        $model = new CourseModel();
        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'url' => $this->request->getPost('url')  // Guardar la URL del video
        ];
        $model->save($data);
        return redirect()->to('/courses')->with('success', 'Curso creado correctamente.');
    }
    

    // Editar un curso (solo accesible para admins)
    public function edit($id)
    {
        if (session()->get('user')['role'] !== 'admin') {
            return redirect()->to('/courses')->with('error', 'Acceso denegado.');
        }

        $model = new CourseModel();
        $data['course'] = $model->find($id);
        return view('courses/edit', $data);
    }

    // Actualizar un curso (solo accesible para admins)
    public function update($id)
    {
        if (session()->get('user')['role'] !== 'admin') {
            return redirect()->to('/courses')->with('error', 'Acceso denegado.');
        }
    
        $model = new CourseModel();
        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'url' => $this->request->getPost('url')  // Actualizar la URL del video
        ];
        $model->update($id, $data);
        return redirect()->to('/courses')->with('success', 'Curso actualizado correctamente.');
    }
    

    // Eliminar un curso (solo accesible para admins)
    public function delete($id)
    {
        if (session()->get('user')['role'] !== 'admin') {
            return redirect()->to('/courses')->with('error', 'Acceso denegado.');
        }

        $model = new CourseModel();
        $model->delete($id);
        return redirect()->to('/courses')->with('success', 'Curso eliminado correctamente.');
    }

    public function view($id)
{
    // Obtener el usuario de la sesión
    $user = session()->get('user');
    if (!$user) {
        return redirect()->to('/login');
    }

    // Verificar si el curso existe
    $model = new CourseModel();
    $course = $model->find($id);

    if (!$course) {
        return redirect()->to('/courses')->with('error', 'El curso no existe.');
    }

    // Pasar el curso a la vista
    return view('courses/view', ['course' => $course]);
}

}

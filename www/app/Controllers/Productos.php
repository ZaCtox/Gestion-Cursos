<?php
namespace App\Controllers;

use App\Models\ProductoModel;

class Productos extends BaseController {
    public function index() {
        $model = new ProductoModel();
        $data['productos'] = $model->findAll();
        // Verificar si los datos se envían a la vista
        if (empty($data['productos'])) {
            log_message('error', 'No se encontraron productos en la base de datos.');
        }        
        return view('ver', $data);
    }

    public function admin() {
        $model = new ProductoModel();
        $data['productos'] = $model->findAll();
        return view('admin', $data);
    }

    public function agregar() {
        $model = new ProductoModel();
        
        // Manejo del archivo de imagen
        $file = $this->request->getFile('imagen');
        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . '../public/productos', $newName); // Guardar en carpeta 'public/productos'
        } else {
            $newName = null; // Manejar caso sin imagen
        }

        $model->save([
            'nombre' => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio' => $this->request->getPost('precio'),
            'stock' => $this->request->getPost('stock'),
            'imagen' => $newName, // Guardar nombre de la imagen en la base de datos
        ]);
        return redirect()->to('/admin');
    }

    public function editar($id) {
        $model = new ProductoModel();
        $producto = $model->find($id);

        // Manejo del archivo de imagen
        $file = $this->request->getFile('imagen');
        if ($file->isValid() && !$file->hasMoved()) {
            // Eliminar imagen anterior si existe
            if ($producto['imagen'] && file_exists(WRITEPATH . '../public/productos/' . $producto['imagen'])) {
                unlink(WRITEPATH . '../public/productos/' . $producto['imagen']);
            }

            $newName = $file->getRandomName();
            $file->move(WRITEPATH . '../public/productos', $newName);
        } else {
            $newName = $producto['imagen']; // Mantener imagen anterior si no se sube una nueva
        }

        $model->update($id, [
            'nombre' => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio' => $this->request->getPost('precio'),
            'stock' => $this->request->getPost('stock'),
            'imagen' => $newName,
        ]);
        return redirect()->to('/admin');
    }

    public function eliminar($id) {
        $model = new ProductoModel();
        $producto = $model->find($id);

        // Eliminar imagen si existe
        if ($producto && $producto['imagen'] && file_exists(WRITEPATH . '../public/productos/' . $producto['imagen'])) {
            unlink(WRITEPATH . '../public/productos/' . $producto['imagen']);
        }

        $model->delete($id);
        return redirect()->to('/admin');
    }
}

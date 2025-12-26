<?php

namespace App\Controllers;

use App\Models\ProductoModel;
use App\Models\CompraModel;


class Carrito extends BaseController
{
    public function agregar()
    {
        $session = session();
        $productoId = $this->request->getPost('producto_id');
        $cantidad = $this->request->getPost('cantidad');

        // Obtén el carrito de la sesión
        $carrito = $session->get('carrito') ?? [];

        // Agrega o actualiza el producto en el carrito
        if (isset($carrito[$productoId])) {
            $carrito[$productoId]['cantidad'] += $cantidad;
        } else {
            // Consulta información del producto
            $productoModel = new ProductoModel();
            $producto = $productoModel->find($productoId);

            if ($producto) {
                $carrito[$productoId] = [
                    'id' => $producto['id'],
                    'nombre' => $producto['nombre'],
                    'precio' => $producto['precio'],
                    'cantidad' => $cantidad
                ];
            }
        }

        // Guarda el carrito en la sesión
        $session->set('carrito', $carrito);

        return redirect()->to('/ver')->with('message', 'Producto agregado al carrito');
    }

    public function mostrar()
    {
        $session = session();
        $carrito = $session->get('carrito') ?? [];
    
        // Calcular el total
        $total = array_reduce($carrito, function ($carry, $item) {
            return $carry + ($item['cantidad'] * $item['precio']);
        }, 0);
    
        // Pasar tanto el carrito como el total a la vista
        return view('carrito', ['carrito' => $carrito, 'total' => $total]);
    }
    
    public function eliminar($productoId)
    {
        $session = session();
        $carrito = $session->get('carrito') ?? [];

        if (isset($carrito[$productoId])) {
            unset($carrito[$productoId]);
            $session->set('carrito', $carrito);
        }

        return redirect()->to('/carrito')->with('message', 'Producto eliminado del carrito');
    }

    public function pagar()
    {
        $session = session();
        $carrito = $session->get('carrito') ?? [];
        
        // Calcular el total
        $total = array_reduce($carrito, function ($carry, $item) {
            return $carry + ($item['cantidad'] * $item['precio']);
        }, 0);
        
        // Crear el mensaje con los productos del carrito
        $mensaje = "Hola, quiero realizar un pago por transferencia para los siguientes productos:\n";
        foreach ($carrito as $item) {
            $mensaje .= "- Producto: {$item['nombre']}, Cantidad: {$item['cantidad']}, Precio unitario: {$item['precio']} CLP\n";
        }
        $mensaje .= "Total a pagar: {$total} CLP\n";
        $mensaje .= "Por favor, indícame los detalles de la cuenta para realizar la transferencia.";
    
        // Pasar el mensaje y el total a la vista
        return view('pago', [
            'carrito' => $carrito,
            'total' => $total,
            'mensaje' => urlencode($mensaje) // Enviar el mensaje URL codificado
        ]);
    }
    
    
    public function confirmarPago()
    {
        $session = session();
        $carrito = $session->get('carrito');
        
        if (empty($carrito)) {
            return redirect()->to('/carrito')->with('error', 'El carrito está vacío.');
        }
        
        // Calcular el total desde el carrito
        $total = array_reduce($carrito, function ($carry, $item) {
            return $carry + ($item['cantidad'] * $item['precio']);
        }, 0);
        
        // Capturar los datos del formulario de pago
        $nombre = $this->request->getPost('nombre');
        $direccion = $this->request->getPost('direccion');
        
        // Cargar los modelos necesarios
        $productoModel = new \App\Models\ProductoModel();
        $compraModel = new \App\Models\CompraModel();
        
        // Iniciar la transacción
        $db = \Config\Database::connect();
        $db->transStart();
        
        // Registrar la compra en la tabla "compras"
        $compraData = [
            'nombre_cliente' => $nombre,
            'direccion_cliente' => $direccion,
            'total' => $total
        ];
        $compraModel->insert($compraData);
        $compraId = $compraModel->getInsertID(); // Obtener el ID de la compra
        
        // Registrar los productos en la tabla "detalle_compras"
        foreach ($carrito as $item) {
            // Guardar cada producto en detalle_compras
            $detalleData = [
                'compra_id' => $compraId,
                'producto_id' => $item['id'],
                'cantidad' => $item['cantidad'],
                'precio' => $item['precio']
            ];
            $db->table('detalle_compras')->insert($detalleData);
        
            // Actualizar el stock del producto
            $producto = $productoModel->find($item['id']);
            $nuevoStock = $producto['stock'] - $item['cantidad'];
            $productoModel->update($item['id'], ['stock' => $nuevoStock]);
        }
        
        // Completar la transacción
        $db->transComplete();
        
        // Verificar si la transacción fue exitosa
        if ($db->transStatus() === false) {
            return redirect()->to('/carrito')->with('error', 'Hubo un problema al procesar el pago.');
        }
        
        // Limpiar el carrito y destruir la sesión
        $session->remove('carrito');
        $session->destroy();
        
        // Mostrar el total calculado
        return view('compra_exitosa', [
            'nombre' => $nombre,
            'direccion' => $direccion,
            'total' => $total
        ]);
    }
    
    public function getCarritoCount()
    {
        $session = session();
        $carrito = $session->get('carrito') ?? [];
    
        // Obtener la cantidad total de productos en el carrito
        $totalItems = array_reduce($carrito, function ($carry, $item) {
            return $carry + $item['cantidad'];
        }, 0);
    
        // Devolver como respuesta JSON
        return $this->response->setJSON(['count' => $totalItems]);
    }

    public function vaciarCarrito()
    {
        $session = session();
    
        // Limpiar el carrito y destruir la sesión
        $session->remove('carrito');
        $session->destroy();
        return redirect()->to('/carrito')->with('message', 'El carrito ha sido vacío.');
    }
    

    

    
    
    
}

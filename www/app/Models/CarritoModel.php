<?php
namespace App\Models;

use CodeIgniter\Model;

class CarritoModel extends Model {
    protected $table = 'carrito';
    protected $allowedFields = ['producto_id', 'cantidad'];
}

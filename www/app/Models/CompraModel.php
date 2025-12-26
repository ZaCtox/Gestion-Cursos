<?php

namespace App\Models;

use CodeIgniter\Model;

class CompraModel extends Model
{
    protected $table      = 'compras';
    protected $primaryKey = 'id';

    protected $allowedFields = ['nombre_cliente', 'direccion_cliente', 'total'];

    protected $useTimestamps = true;
}

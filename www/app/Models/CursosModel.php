<?php

namespace App\Models;

use CodeIgniter\Model;

class CursosModel extends Model
{
    protected $table = 'cursos';
    protected $primaryKey = 'id_curso';
    protected $allowedFields = ['nombre_curso', 'descripcion', 'precio'];
    protected $useTimestamps = false;
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuariosModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    protected $allowedFields = ['nombre', 'correo', 'contrasena', 'tipo_usuario', 'fecha_registro'];
    protected $useTimestamps = false; // Cambia a true si necesitas manejar created_at/updated_at
}

<?php
namespace App\Models;

use CodeIgniter\Model;

class AnswerModel extends Model
{
    protected $table = 'answers';  // Tabla donde se almacenan las respuestas
    protected $primaryKey = 'id';
    protected $allowedFields = ['questionnaire_id', 'question_id', 'answer'];
    protected $useTimestamps = false;  // Si deseas almacenar fechas de creación/actualización
}

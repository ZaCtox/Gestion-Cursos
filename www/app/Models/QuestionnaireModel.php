<?php
namespace App\Models;

use CodeIgniter\Model;

class QuestionnaireModel extends Model
{
    protected $table = 'questionnaires';
    protected $primaryKey = 'id';
    protected $allowedFields = ['course_id', 'title'];
    protected $useTimestamps = false;  // Desactiva el uso de created_at y updated_at

}

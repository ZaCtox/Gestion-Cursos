<?php
namespace App\Models;

use CodeIgniter\Model;

class QuestionModel extends Model
{
    protected $table = 'questions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['questionnaire_id', 'question_text', 'question_type', 'options'];
    
    protected $useTimestamps = false;  // Desactiva el uso de created_at y updated_at

}

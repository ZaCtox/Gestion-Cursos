<?php

namespace App\Controllers\Cuestionario;

use App\Models\CuestionarioModel; 
use CodeIgniter\Controller;

class CuestionarioController extends Controller
{

    protected $cuestionarioModel;

 
    public function __construct()
    {
  
        $this->cuestionarioModel = new CuestionarioModel();
    }

    public function mostrar()
    {

        return view('cuestionario/formulario');
    }


    public function enviar()
    {
       
        $respuestas = $this->request->getPost();

        if (empty($respuestas['pregunta_1']) || empty($respuestas['pregunta_2'])) {
       
            return redirect()->back()->with('error', 'Por favor, responde todas las preguntas.');
        }


        $this->cuestionarioModel->guardarRespuestas($respuestas);

        return redirect()->to('/cuestionario/agradecimiento');
    }

    public function agradecimiento()
    {
    
        return view('cuestionario/agradecimiento');
    }
}

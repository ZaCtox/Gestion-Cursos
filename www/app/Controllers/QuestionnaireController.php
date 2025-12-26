<?php

namespace App\Controllers;

use App\Models\QuestionnaireModel;
use App\Models\QuestionModel;
use App\Models\UserModel;
use App\Models\AnswerModel;

class QuestionnaireController extends BaseController
{
    public function create($courseId)
    {
        return view('questionnaires/create', ['courseId' => $courseId]);
    }

    public function store()
    {
        $questionnaireModel = new QuestionnaireModel();
        $questionModel = new QuestionModel();

        // Crear el cuestionario
        $data = [
            'course_id' => $this->request->getPost('course_id'),
            'title' => $this->request->getPost('title'),
        ];

        // Insertar el cuestionario y obtener su ID
        $questionnaireId = $questionnaireModel->insert($data);

        // Crear las preguntas
        $questions = $this->request->getPost('questions'); // Array de preguntas
        foreach ($questions as $question) {
            $question['questionnaire_id'] = $questionnaireId;
            $questionModel->insert($question);
        }

        return redirect()->to('/courses/' . $data['course_id'] . '/questionnaires');
    }

    public function view($id)
    {
        $questionnaireModel = new QuestionnaireModel();
        $questionModel = new QuestionModel();

        // Obtener el cuestionario y las preguntas
        $questionnaire = $questionnaireModel->find($id);
        if (!$questionnaire) {
            return redirect()->to('/courses')->with('error', 'Cuestionario no encontrado.');
        }

        $questions = $questionModel->where('questionnaire_id', $id)->findAll();

        return view('questionnaires/view', ['questionnaire' => $questionnaire, 'questions' => $questions]);
    }

    public function listByCourse($courseId)
    {
        $questionnaireModel = new QuestionnaireModel();

        // Obtener todos los cuestionarios de un curso
        $questionnaires = $questionnaireModel->where('course_id', $courseId)->findAll();

        return view('questionnaires/list', [
            'courseId' => $courseId,
            'questionnaires' => $questionnaires,
        ]);
    }

    // Si el curso tiene solo un cuestionario asociado
    public function viewByCourse($courseId)
    {
        $questionnaireModel = new QuestionnaireModel();
        $questionModel = new QuestionModel();

        // Buscar el cuestionario asociado al curso
        $questionnaire = $questionnaireModel->where('course_id', $courseId)->first();
        if (!$questionnaire) {
            return redirect()->to(site_url('courses/'.$courseId))
                ->with('error', 'No se encontró un cuestionario para este curso.');
        }

        // Obtener las preguntas del cuestionario
        $questions = $questionModel->where('questionnaire_id', $questionnaire['id'])->findAll();

        return view('questionnaires/view', [
            'questionnaire' => $questionnaire,
            'questions' => $questions
        ]);
    }
    public function submit($questionnaire_id)
    {
        $questionnaireModel = new \App\Models\QuestionnaireModel();
        $answerModel = new \App\Models\AnswerModel();
        $questionModel = new \App\Models\QuestionModel();
    
        $questionnaire = $questionnaireModel->find($questionnaire_id);
        if (!$questionnaire) {
            return redirect()->back()->with('error', 'El cuestionario no existe.');
        }
    
        $questions = $questionModel->where('questionnaire_id', $questionnaire_id)->findAll();
        if (empty($questions)) {
            return redirect()->back()->with('error', 'No hay preguntas para este cuestionario.');
        }
    
        foreach ($questions as $question) {
            $question_id = $question['id'];
            $answer = $this->request->getPost('answer_' . $question_id);
    
            if (!$answer) {
                return redirect()->back()->with('error', 'No se proporcionó respuesta para la pregunta: ' . $question['question_text']);
            }
    
            $data = [
                'questionnaire_id' => $questionnaire_id,
                'question_id' => $question_id,
                'answer' => $answer,
                'user_id' => session()->get('user')['id'],
            ];
    
            log_message('debug', 'Datos a insertar: ' . json_encode($data));
    
            if (!$answerModel->insert($data)) {
                $errors = $answerModel->errors();
                log_message('error', 'Error al guardar respuesta: ' . json_encode($errors));
                return redirect()->back()->with('error', 'Error al guardar la respuesta: ' . implode(', ', $errors));
            }
        }
    
        return redirect()->to('/success')->with('message', 'Respuestas enviadas con éxito.');
    }
    
    
}

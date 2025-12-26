<?php 
namespace App\Controllers\Evento;

use App\Controllers\BaseController;
use App\Libraries\Utilities;
use App\Models\AddressLocationModel;
use App\Models\EventModel;
use CodeIgniter\API\ResponseTrait;

class EventoController extends BaseController{
    use ResponseTrait;
    protected $utilities;
    protected $addressLocationModel;
    protected $eventModel;

    public function __construct()
    {
        $this->utilities = new Utilities();
        $this->addressLocationModel = new AddressLocationModel();
        $this->eventModel = new EventModel();
    }

    public function event_register(){
        return view('create_event');
    }

    public function create_event(){
        $files = $this->request->getFiles();
        //$file_client_name = "";

        $file_id = null;

        $location_id = $this->addressLocationModel->insert_address(
            $this->request->getVar('name'), 
            $this->request->getVar('latitud'), 
            $this->request->getVar('longitud')
        );

        foreach ($files as $key => $file) {
            //$file_client_name = $file->getClientName();
            $file_id = $this->utilities->keep_uploaded_file($file, 'events');
        }

        $event = $this->eventModel->insert_event(
            $this->request->getVar('name'), 
            $file_id, 
            $location_id
        );

        return $this->respond([
            'code' => 200,
            'data' => [
                'messg' => 'Registro exitoso '.$event,
                /* 'name' => $this->request->getVar('name'),
                'email' => $this->request->getVar('email'),
                'latitud' => $this->request->getVar('latitud'),
                'longitud' => $this->request->getVar('longitud'),
                'files' => $file_client_name */
                ]
        ]);
    }

}
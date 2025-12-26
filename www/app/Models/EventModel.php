<?php 
namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model{
    protected $table      = 'events';
    // Uncomment below if you want add primary key
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'object';
    protected $allowedFields = ['name','file','location'];

    public function insert_event($name, $file, $location){
        $data = [
            'name' => $name,
            'file' => $file,
            'location' => $location
        ];
        
        $this->insert($data);
        return $this->insertID();
    }

    public function get_all_events(){
        $sql = "SELECT "
                    ."events.id as event_id, "
                    ."events.name as event, "
                    ."address_location.latidud as lat, "
                    ."address_location.longitud as lon, "
                    ."uploaded_files.client_name as file_name, "
                    ."uploaded_files.client_extention as client_extention, "
                    ."uploaded_files.url_file as url_file, "
                    ."address_location.address as address "
                    ."FROM events "
                ."INNER JOIN address_location ON address_location.id = events.location "
                ."INNER JOIN uploaded_files ON uploaded_files.id = events.file "
                ."GROUP BY event_id";

        $sql .= ";";

        $parameters = [];

        $query = $this->query($sql, $parameters);

        return $query->getResult();
    }
    

}
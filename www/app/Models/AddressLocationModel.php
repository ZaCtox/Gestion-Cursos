<?php 
namespace App\Models;

use CodeIgniter\Model;

class AddressLocationModel extends Model{
    protected $table      = 'address_location';
    // Uncomment below if you want add primary key
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'object';
    protected $allowedFields = ['address','latidud','longitud','id_polit_div_city'];

    public function insert_address($address, $latidud, $longitud, $id_polit_div_city = null){
        $data = [
            'address' => $address,
            'latidud' => $latidud,
            'longitud' => $longitud,
            'id_polit_div_city' => $id_polit_div_city,
        ];
        
        $this->insert($data);
        return $this->insertID();
    }

    public function find_alike_address($address, $id_city){
        return $this->like('address',$address)
                    ->where('id_polit_div_city',$id_city)
                    ->findAll();
    }

    public function polar_coordinate_flat_earth_get_events_in_dist($lat1,$long1,$radio_scan,$id_city = null,$radio_tierra = 6367000){
        $dist_sql = "SQRT(pow((pi()/2 - radians(latidud)),2) + pow((pi()/2 - radians(:lat_1:)),2) - 2*((pi()/2 - radians(latidud))*(pi()/2 - radians(:lat_1:))*cos(radians(:long_1:)-radians(longitud))))*:radio_tierra: ";
        $sql = $this->base_select_get_events_in_dist($dist_sql);
        
        $parameters = [
            'lat_1'     => (float) $lat1,
            'long_1' => (float) $long1,
            'radio_scan'   => (int) $radio_scan,
            'radio_tierra' => (int) $radio_tierra
        ];

        if ($id_city !== null) {
            $sql .= "AND address_location.id_polit_div_city = :id_city:";
            $parameters['id_city'] = (int) $id_city;
        }
        
        $sql .= ";";

        $query = $this->query($sql, $parameters);

        return $query->getResult();
    }

    public function spherical_law_of_cosines_get_events_in_dist($lat1,$long1,$radio_scan,$id_city = null,$radio_tierra = 6367000){
        $dist_sql = ":radio_tierra: * acos(cos(radians(:lat_1:)) * cos(radians(latidud)) * cos(radians(longitud) - radians(:long_1:)) + sin(radians(:lat_1:)) * sin(radians(latidud))) ";
        
        $sql = $this->base_select_get_events_in_dist($dist_sql);
        
        $parameters = [
            'lat_1'     => (float) $lat1,
            'long_1' => (float) $long1,
            'radio_scan'   => (int) $radio_scan,
            'radio_tierra' => (int) $radio_tierra
        ];

        if ($id_city !== null) {
            $sql .= "AND address_location.id_polit_div_city = :id_city:";
            $parameters['id_city'] = (int) $id_city;
        }
        
        $sql .= ";";

        $query = $this->query($sql, $parameters);

        return $query->getResult();
    }

    public function haversine_get_events_in_dist(
                                                 $lat1
                                                ,$long1
                                                ,$radio_scan
                                                ,$radio_tierra = 6367000
                                                ,$id_city = null
                                                 ){
        $dist_sql = $radio_scan === null ? $radio_scan : "6371000*ACOS(COS(RADIANS(90 -1 * (:lat_1:)))*COS(RADIANS(90-latidud))+SIN(RADIANS(90 -1 *( :lat_1:)))*SIN(RADIANS(90 - latidud))*COS(RADIANS(:long_1: - longitud))) ";

        $sql = $this->base_select_get_events_in_dist($dist_sql);
        
        $parameters = [
            'lat_1'     => (float) $lat1,
            'long_1' => (float) $long1,
            'radio_scan'   => (int) $radio_scan,
            'radio_tierra' => (int) $radio_tierra
        ];

        if ($id_city !== null) {
            $sql .= "AND address_location.id_polit_div_city = :id_city:";
            $parameters['id_city'] = (int) $id_city;
        }
        
        $sql .= ";";

        /* echo $sql;
        var_dump($parameters);
        die; */

        $query = $this->query($sql, $parameters);

        return $query->getResult();
    }

    private function base_select_get_events_in_dist($formula_sql){
        return "SELECT "."events.id as event_id, "
                    ."events.name as event, "
                    ."address_location.latidud as lat, "
                    .":lat_1: as lat_i, "
                    ."address_location.longitud as lon, "
                    .":long_1: as lon_i, "
                    ."address_location.address, "
                    ."uploaded_files.client_name as file_name, "
                    ."uploaded_files.client_extention as client_extention, "
                    ."uploaded_files.url_file as url_file "
                    .$this->dist_radio_limit($formula_sql)
                    ."FROM address_location "
                ."INNER JOIN events ON address_location.id = events.location "
                ."INNER JOIN uploaded_files ON uploaded_files.id = events.file "
                .$this->scan_radio_limit($formula_sql)
                ."GROUP BY events.id"
                ;
    }

    private function dist_radio_limit($formula_sql){
        $return_sql = " " ;
        if($formula_sql !== null){
            $return_sql =  ", ".$formula_sql." as dist ";
        }
        return  $return_sql;
    }

    private function scan_radio_limit($formula_sql){
        return $formula_sql === null ? " " : "WHERE ".$formula_sql." < :radio_scan: ";
    }

}
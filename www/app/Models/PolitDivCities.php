<?php 
namespace App\Models;
use App\Libraries\Utilities;

use CodeIgniter\Model;

class PolitDivCities extends Model{
    protected $table      = 'political_div_cities';
    // Uncomment below if you want add primary key
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'object';
    protected $allowedFields = ['name','slug','gov_code','state_id','region_id'];

    public function get_all_cities_by_country($id_country){
        $this->select('political_div_cities.id as city_id,
                       political_div_cities.name as city_name,
                       political_div_states.id as state_id,
                       political_div_states.name as state_name,
                       political_div_regions.id as region_id,
                       political_div_regions.name as region_name');

        $this->join('political_div_states', 'political_div_states.id = political_div_cities.state_id');
        $this->join('political_div_regions', 'political_div_regions.id = political_div_cities.region_id');
        $this->join('political_div_countries', 'political_div_countries.id = political_div_states.country_id');
        $this->where('political_div_countries.id', $id_country);
        $this->orderBy('political_div_regions.id, political_div_states.id, political_div_cities.id');

        return $this->get()->getResult();
    }

    public function findStateRegion($name, $state_id, $region_id){
        return $this->select('id, name, gov_code, slug')
                    ->where('name', $name)
                    ->where('state_id', $state_id)
                    ->where('region_id', $region_id)
                    ->findAll();
                    
    }

    public function insertCity($name, $gov_code, $state_id, $region_id){
        $util = new Utilities();
        $data = [
            'name' => $name,
            'slug' => $util->cleanSlug($name),
            'gov_code' => $gov_code,
            'state_id'    => $state_id,
            'region_id'    => $region_id
        ];
        
        $this->insert($data);
        return $this->insertID();
    }
}
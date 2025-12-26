<?php 
namespace App\Models;

use CodeIgniter\Model;

class PolitDivCountries extends Model{
    protected $table      = 'political_div_countries';
    // Uncomment below if you want add primary key
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'object';
    protected $allowedFields = ['name'];

   /*  public function get_all_cities_by_country($id_country){
        $this->select('*');
        $this->join('political_div_states', 'political_div_states.id = political_div_cities.state_id');
        $this->join('political_div_regions', 'political_div_regions.id = political_div_cities.region_id');
        $this->join('political_div_cities', 'political_div_cities.country_id = political_div_countries.id'); 
        $this->where('political_div_countries.id', $id_country);
        return $this->get()->getResult();
    } */
}
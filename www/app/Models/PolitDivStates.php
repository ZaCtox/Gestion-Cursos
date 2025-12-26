<?php 
namespace App\Models;

use CodeIgniter\Model;
use App\Libraries\Utilities;

class PolitDivStates extends Model{
    protected $table      = 'political_div_states';
    // Uncomment below if you want add primary key
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'object';
    protected $allowedFields = ['name','slug','gov_code','country_id'];

    public function findStateCountry($name, $country_id){
        return $this->select('id, name, gov_code, slug')
                    ->where('name', $name)
                    ->where('country_id', $country_id)
                    ->findAll();

    }

    public function insertState($name, $country_id, $gov_code){
        $util = new Utilities();
        $data = [
            'name' => $name,
            'slug' => $util->cleanSlug($name),
            'gov_code' => $gov_code,
            'country_id'    => $country_id
        ];
        
        $this->insert($data);
        return $this->insertID();
    }
}
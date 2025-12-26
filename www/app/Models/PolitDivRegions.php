<?php 
namespace App\Models;
use App\Libraries\Utilities;

use CodeIgniter\Model;

class PolitDivRegions extends Model{
    protected $table      = 'political_div_regions';
    // Uncomment below if you want add primary key
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'object';
    protected $allowedFields = ['name','slug','country_id'];

    public function findRegionCountry($name, $country_id){
        return $this->select('id, name, slug')
                    ->where('name', $name)
                    ->where('country_id', $country_id)
                    ->findAll();
                    
    }

    public function insertRegion($name, $country_id){
        $util = new Utilities();
        $data = [
            'name' => $name,
            'slug' => $util->cleanSlug($name),
            'country_id'    => $country_id
        ];
        
        $this->insert($data);
        return $this->insertID();
    }
}
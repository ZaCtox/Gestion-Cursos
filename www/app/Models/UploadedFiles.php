<?php 
namespace App\Models;

use CodeIgniter\Model;

class UploadedFiles extends Model{
    protected $table      = 'uploaded_files';
    // Uncomment below if you want add primary key
    protected $primaryKey = 'id';
    protected $returnType     = 'object';
    protected $allowedFields = ['client_name','client_extention','real_name','url_file','dir_file'];

    public function insertUploadedFile($client_name, $client_extention, $real_name, $url_file, $dir_file){
        $data = [
            'client_name' => $client_name,
            'client_extention' => $client_extention,
            'real_name' => $real_name,
            'url_file'    => $url_file,
            'dir_file'    => $dir_file
        ];
        
        $this->insert($data);
        return $this->insertID();
    }

    public function removeUploadedFile($id_file){
        $this->delete($id_file, true);
    }

    public function getUploadedFile($id_file){
        return 
            $this->select('*')
                ->where('id',$id_file)
                ->get()
                ->getRow();
    }
}
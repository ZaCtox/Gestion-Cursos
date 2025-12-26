<?php

namespace App\Libraries;

use App\Models\UploadedFiles;

class Utilities{
    protected $upFiles;

    public function __construct(){
        $this->upFiles = new UploadedFiles();
    }

    public function random_str_generator ($len_of_gen_str){
        $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890";
        $var_size = strlen($chars);
        $random_str="";
        for( $x = 0; $x < $len_of_gen_str; $x++ ) {  
            $random_str .= $chars[ rand( 0, $var_size - 1 ) ];  

        }
        
        return $random_str;
    }

    public function cleanSlug($string_to_slug){
        $clean1 = implode("",explode(" -",strtolower($string_to_slug)));
        $clean1 = implode("_",explode(" ",$clean1));
        return $this->str_without_accents($clean1);
    }
    
    public function str_without_accents($str, $charset='utf-8')
    {
        $str = htmlentities($str, ENT_NOQUOTES, $charset);
        $str = preg_replace('#&([A-za-z])(?:acute|cedil|caron|circ|grave|orn|ring|slash|th|tilde|uml);#', '\1', $str);
        $str = preg_replace('#&([A-za-z]{2})(?:lig);#', '\1', $str); // pour les ligatures e.g. '&oelig;'
        $str = preg_replace('#&[^;]+;#', '', $str); // supprime les autres caractères

        return $str;   // or add this : mb_strtoupper($str); for uppercase :)
    }

    public function keep_uploaded_file($file, $uploaded_dir){
        $newName = $file->getRandomName();

        $id_file = $this->upFiles->insertUploadedFile(
            $file->getClientName(), 
            $file->guessExtension(), 
            $newName,
            '/uploads/'.$uploaded_dir."/".$newName,
            getcwd().'/uploads/'.$uploaded_dir."/".$newName
        );

        $file->move(getcwd()."/uploads/".$uploaded_dir, $newName);

        return $id_file;
    }

    public function delete_uploaded_file($id_file){
        $file = $this->upFiles->getUploadedFile($id_file);

        if(is_file($file->dir_file)) {
            unlink($file->dir_file);
        }
        
        $this->upFiles->removeUploadedFile($id_file);
    }

}
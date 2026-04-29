<?php
class Incidencias extends PDOConnection{
    /**
     *  funcion crea archivo log
     * 
     *
     */
    function crear(){
        
    }
    
    
    public function registrar($descripcion){
        $query = 'INSERT INTO incidencias(descripcion, estado) VALUES (?,?)';
        $result = $this->insert($query,[$descripcion, "0"]);
        if (is_numeric($result) && $result>0){
            return true;
        }else return false;
    }
    
}


?>
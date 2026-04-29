<?php 

/**
 * 
 */

//require '../config/db.php';
//require_once "jwt.php";
require_once "../src/class/mailer.php";
/**
 * 
 */
class Personal extends PDOConnection{
	private $response = array("error"=>true,"token"=>'',"message"=>"No se pudo procesar la solicitud","data"=>"");
	private function getResponse(){
		return $this->response;
	}

	public function nuevaSolicitud($data){
		$query = 'INSERT INTO personal(nombres, apellidos, numero_doc, celular, celular2, email, puestoLaboral, cv, adicionales) VALUES (?,?,?,?,?,?,?,?,?)';
        $result = $this->insert($query,[$data['nombres'],$data['apellidos'],$data['numeroDocumento'],$data['celular'],$data['telefono'],$data['email'],$data['puesto'],$data['doc'],$data['adicional']]);
        
        if (is_numeric($result) && $result>0 ){
            sendConfirm('aqupe.com@gmail.com','Solicitud de personal', ['nombres'=>$data['nombres'].' '.$data['apellidos'],'celular'=>$data['celular'].' - '.$data['telefono'],'puestoLaboral'=>$data['puesto'],'adicional'=>$data['adicional']]);
            //aqupe.com@gmail.com
            $this->response["error"] = false;
		    $this->response["message"] = "Solicitud registrada";
		    $this->response["data"] = array("id"=>$result, 'usuario'=>$data["email"], 'telefono'=>$data["celular"].'-'.$data["nombres"]);
        }else $this->response["message"] = "Error al registrar información";
        return $this->getResponse();
	}
	public function nuevo($data){
	    
		$query = 'INSERT INTO `personal2`( `nombres`, `email`, `celular`, `direccion`, `puesto`, `adicional`) VALUES (?,?,?,?,?,?)';
        $result = $this->insert($query,[$data['nombres'],$data['email'],$data['celular'],$data['direccion'],$data['puesto'],$data['adicional']]);
        
        if (is_numeric($result) && $result>0 ){
            //sendConfirm('aqupe.com@gmail.com','Solicitud de personal', ['nombres'=>$data['nombres'].' '.$data['apellidos'],'celular'=>$data['celular'].' - '.$data['telefono'],'puestoLaboral'=>$data['puesto'],'adicional'=>$data['adicional']]);
            //aqupe.com@gmail.com
            $this->response["error"] = false;
		    $this->response["message"] = "Solicitud registrada";
		    //$this->response["data"] = array("id"=>$result, 'usuario'=>$data["email"], 'telefono'=>$data["celular"].'-'.$data["nombres"]);
        }else $this->response["message"] = "Error al registrar información" .$result;
        return $this->getResponse();
	}
	
	public function nuevoTaxi($data){
	    
		$query = 'INSERT INTO `personal3`( `nombres`, `celular`, `brand`, `model`, `year`, `vehiculo`, `dni`) VALUES  (?,?,?,?,?,?,?)';
        $result = $this->insert($query,[$data['nombres'],$data['celular'],$data['brand'],$data['model'],$data['year'],$data['vehiculo'], $data['dni']]);
        
        if (is_numeric($result) && $result>0 ){
            $this->response["error"] = false;
		    $this->response["message"] = "Solicitud registrada";
        }else $this->response["message"] = "Error al registrar información" .$result;
        return $this->getResponse();
	}
}



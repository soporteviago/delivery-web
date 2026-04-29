<?php 
//require_once "jwt.php";
/**
 * 
 */
class UsuarioAdmin extends PDOConnection{
	
	private $response = array("error"=>true,"token"=>'',"message"=>"No se pudo procesar la solicitud","data"=>"");
	private function getResponse(){
		return $this->response;
	}
	
	
	public function login($dataLogin){
	    $keyEas = $this->getEas();
		$query = "SELECT p.idProveedor, p.razonSocial, p.ruc, p.nombreComercial, p.horarioApertura, p.horarioCierre, p.idCategoria, p.calificacion,p.idDireccion,'' as direccion, p.numeroCuenta, p.banco, p.img, '' as token, p.fondo, ca.categoria, us.idUsuario,us.correoElectronico,us.idTipoUsuario FROM proveedoresUsuarios pu INNER JOIN proveedores p on p.idProveedor = pu.idProveedor INNER JOIN usuarios us on us.idUsuario = pu.idUsuario INNER JOIN categorias ca on ca.idCategoria= p.idCategoria WHERE p.ruc = ? AND CAST(AES_DECRYPT(us.password, ?) AS CHAR) = ? AND us.correoElectronico = ? AND (p.estado is null or p.estado = 1) AND us.idTipoUsuario != 3 ";
		$dataLogin["password"] = sha1($dataLogin["password"]);
		$dataLogin["email"] = strtolower($dataLogin["email"]);
		$data = [$dataLogin["ruc"],$keyEas,$dataLogin["password"], $dataLogin["email"]];
		$result = $this->selectQuery($query, $data);
		if(!$result) $this->response["message"] = "Error";
		else{
	    	if (count($result)>0) {
	    	    $id = Auth::encript($result[0]["idUsuario"]);
	    	    //$jwt = array('id' => $id,'idUsuario' => $result[0]["idUsuario"],'usuario' => $dataLogin["email"]);
	    	    $jwt = array('id' => $id,'usuario' => $dataLogin["email"]);
				$token = Auth::SignIn($jwt);
	    	    $this->response["token"] = $token;
	    	    $direccion = $this->getDireccionById($result[0]["idDireccion"]);
				$result[0]["direccion"] = $direccion;
	    	    $this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = "logged";
	    	    
			}else $this->response["message"] = "Sin resultados";
		}
		//return "asdasd";
		//return $dataLogin;
    	return $this->getResponse();
	}

	private function getDireccionById($id){
	    $query = "SELECT `idDireccion`, `nombre`, `ubigeo`, `direccion`, `referencia`, `coordenadas`, `codigoPostal`, `idUsuario` FROM `direcciones` WHERE idDireccion = ?";
	    $result = $this->selectQuery($query,[$id]);
	    if(!$result){
	        return [];
	    }
	    return $result;
	}
}

 ?>

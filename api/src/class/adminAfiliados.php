<?php
class AdminAfiliados extends PDOConnection{
	private $response = array("error"=>true,"token"=>'',"message"=>"No se pudo procesar la solicitud","data"=>"");

	private function getResponse(){
		return $this->response;
	}
	private function setResponse($error=true,$token=null,$message=null,$data=null){
		$this->response["error"] = $error;
		if ($token != null) $this->response["token"] = $token;
		if ($message != null || $message!='') $this->response["message"] = $message;
		if ($data!=null ) $this->response["data"] = $data;
	}


	function getAfiliados($token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();	
			//return $resultToken;
		} //return $resultToken;
		$sql = "SELECT idProveedor, p.razonSocial, p.ruc, p.nombreComercial, p.horarioApertura, p.horarioCierre, p.idUsuario,us.correoElectronico as usuario, p.idCategoria, ca.categoria, p.estado, p.calificacion, p.numeroCuenta, p.banco, p.img, p.fondo, p.idDireccion, p.data, p.telefono2, p.telefono, p.fechaRegistro FROM proveedores p JOIN categorias ca on ca.idCategoria = p.idCategoria left join usuarios us on us.idUsuario= p.idUsuario ";
		$result = $this->select($sql);
		if(!$result) $this->response["message"] = "Error get";
		else{
	    	if (count($result)>0) {
	    	    //$this->response["message"] = "Sin resultados";
				$this->setResponse(false,$resultToken['token'],'Lista afiliados',$result);
			}else $this->response["message"] = "Sin resultados";
		}
    	return $this->getResponse();
	}
	
	
	
	function getAfiliadoMin($id,$token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();	
		}
		$sql = "SELECT idProveedor, p.razonSocial, p.ruc, p.nombreComercial, p.horarioApertura, p.horarioCierre, p.idUsuario,us.correoElectronico as usuario, p.idCategoria, ca.categoria, p.estado, p.calificacion, p.numeroCuenta, p.banco, p.img, p.fondo, p.idDireccion, p.data, p.telefono2, p.telefono, p.fechaRegistro FROM proveedores p JOIN categorias ca on ca.idCategoria = p.idCategoria left join usuarios us on us.idUsuario= p.idUsuario WHERE p.idProveedor = ? limit 1";
		$result = $this->selectQuery($sql, [$id]);
		if(!$result) $this->response["message"] = "Error get";
		else{
	    	if (count($result)>0) {
	    	    //$this->response["message"] = "Sin resultados";
				$this->setResponse(false,$resultToken['token'],'Lista afiliados',$result);
			}else $this->response["message"] = "Sin resultados";
		}
    	return $this->getResponse();
	}
	
	
	
	
	function getAfiliadosMin($token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();	
			//return $resultToken;
		}
		$sql = "SELECT idProveedor as idAfiliado, p.razonSocial, p.ruc, p.nombreComercial, p.idUsuario,us.correoElectronico as usuario FROM proveedores p JOIN categorias ca on ca.idCategoria = p.idCategoria left join usuarios us on us.idUsuario= p.idUsuario";
		$result = $this->select($sql);
		if(!$result) $this->response["message"] = "Error get";
		else{
	    	if (count($result)>0) {
	    	    //$this->response["message"] = "Sin resultados";
				$this->setResponse(false,$resultToken['token'],'Lista afiliados',$result);
			}else $this->response["message"] = "Sin resultados";
		}
    	return $this->getResponse();
	}

	function changeState($afiliado,$token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error']===true){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();	
		} 
		//return ($resultToken);
		/*if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();	
		}*/ 
		$sql = "UPDATE proveedores SET estado = ? WHERE idProveedor = ?;";
		$result = $this->update2($sql,[$afiliado["estado"],$afiliado["idAfiliado"]]);
		if ($result){
		    if($afiliado["estado"]==1){
		        
		    }
			$this->setResponse(false,$resultToken['token'],'Estado cambiado');
		}else $this->response["message"] = "Error al cambiar estado";
		return $this->getResponse();
	}
	
	
	function updateAff($afiliado,$token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();	
		}
		
		$sql = "UPDATE proveedores SET ruc=?, razonSocial=?, nombreComercial=?, horarioApertura=?, horarioCierre=?, numeroCuenta=?, banco=?, telefono2=?, telefono=? WHERE idProveedor = ?";
		$result = $this->update($sql,[$afiliado["ruc"],$afiliado["razonSocial"],$afiliado["nombreComercial"],$afiliado["horarioApertura"],$afiliado["horarioCierre"],$afiliado["numeroCuenta"],$afiliado["banco"],$afiliado["telefono2"],$afiliado["telefono"],$afiliado["idAfiliado"]]);
		if ($result===true) $this->setResponse(false,$resultToken['token'],'Modificado');
		else{
		    $this->response["message"] = "Error al modificar informacion";
		    $this->response["token"] = $resultToken['token'];
		} 
		return $this->getResponse();
	}
	
	public function updateAddress($dir,$token){
	    $resultToken = Auth::verify($token); 
	    //return $resultToken;
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();	
		}
		//return $resultToken;
		
	    $query = "UPDATE direcciones SET ubigeo=?, direccion=?, referencia=?, coordenadas = ? WHERE idDireccion = ?";
	    $data = [$dir["ubigeo"],$dir["direccion"],$dir["referencia"],$dir["coordenadas"],$dir["idDireccion"]];
	    
	    $result = $this->update2($query,$data);
	    //return $result;
	    if ($result){
			$this->setResponse(false,$resultToken['token'],'Direccion modificada');
		}else $this->response["message"] = "Error al modificar direccion";
		return $this->getResponse();
	}
	
	function getAfiliadosSolicitud($token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();	
		}
		$sql = "SELECT idProveedor, p.razonSocial, p.ruc, p.nombreComercial, p.horarioApertura, p.horarioCierre, p.idUsuario,us.correoElectronico as usuario, p.idCategoria, ca.categoria, p.estado, p.calificacion, p.numeroCuenta, p.banco, p.img, p.fondo, p.idDireccion, p.data, p.telefono2, p.telefono, p.fechaRegistro FROM proveedores_temp p JOIN categorias ca on ca.idCategoria = p.idCategoria left join usuarios us on us.idUsuario= p.idUsuario";
		$result = $this->select($sql);
		if(!$result) $this->response["message"] = "Error get";
		else{
	    	if (count($result)>0) {
				$this->setResponse(false,$resultToken['token'],'Lista afiliados',$result);
			}else $this->response["message"] = "Sin resultados";
		}
    	return $this->getResponse();
	}
	
	
	/**
	 * CONFIRMACION DE SOLICITUD DE AFILIADOS
	 */ 
	function confirmar($afiliado,$token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();	
		}
		//return $resultToken;
		$query = 'SELECT u.correoElectronico, u.idUsuario FROM usuarios u WHERE u.correoElectronico = (SELECT p.email FROM proveedores_temp p WHERE p.ruc = ?) LIMIT 1 ';
		$resSelect = $this->selectQuery($query,[$afiliado["ruc"]]);
		if(is_array($resSelect) && count($resSelect)>0){
		    $sql = "INSERT INTO proveedores(razonSocial, ruc, nombreComercial, idCategoria, estado, img, fondo, data, telefono, fechaRegistro, fechaConfirmacion,idDireccion) SELECT razonSocial, ruc, nombreComercial, idCategoria, '1' as estado,img,fondo,data,telefono,fechaRegistro, NOW() as fechaConfirmacion,idDireccion FROM proveedores_temp WHERE ruc = ? ";
		    $result = $this->insert($sql,[$afiliado["ruc"]]);
		    if (is_numeric($result) && $result>0){
		        $resUpAff = $this->update2('UPDATE proveedores SET horarioApertura=?, horarioCierre=? WHERE idProveedor =?',[$afiliado["apertura"],$afiliado["cierre"],$result]);
		        $resUpAdd = $this->update2('UPDATE direcciones SET coordenadas= ? WHERE idDireccion =?',[$afiliado["ubicacion"],$afiliado["addr"]]);
		        $resUpUse = $this->update2('UPDATE usuarios SET idTipoUsuario= ? WHERE idUsuario = ?',[2,$resSelect[0]["idUsuario"]]);
		        $resAd = $this->insert('INSERT INTO proveedoresUsuarios (idProveedor, idUsuario) VALUES (?,?)',[$result,$resSelect[0]["idUsuario"]]);
		        if ($resUpAff && $resUpAdd){
		            //$queryDelete = "DELETE FROM proveedores_temp WHERE ruc = ?";
		            //$this->delete($queryDelete,[$afiliado["ruc"]]);
			        $this->setResponse(false,$resultToken['token'],'Afiliado aceptado');
		        }else $this->response["message"] = "Afiliado aceptado, no se actualizo direccion, no se actualizo horarios";
		         
		        
		    }else $this->response["message"] = "Error al aceptar afiliado";
		    return $this->getResponse();
		}else{
		    $this->setResponse(true,$resultToken['token'],'El usuario aun no esta registrado');
		}
		return $this->getResponse();
	}
	
	
	
	
	/**
	 * recibe imagen en base64, extension afiliado y idafiliado
	 */
	function changeBanner($data,$token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();	
		}
	    $path = "/home/aqupecom/public_html/data/image/afiliados/";
	    $imagen64 = explode(',',$data['imagen']);
        $dataImg = $imagen64[1];
        $dataImg = str_replace(' ', '+', $dataImg);
        $dataImg = base64_decode($dataImg);
        $nuevoNombreImagen = $data['afiliado'] . ' aqupe banner.' . $data['extension'];
        $file = $path . $nuevoNombreImagen ;
        if (file_put_contents($file, $dataImg)){
            $query = 'UPDATE proveedores SET fondo = ? WHERE idProveedor = ?;';
            $resUpt = $this->update($query,[$nuevoNombreImagen,$data["idAfiliado"]]);
            if ($resUpt) $this->setResponse(false,$resultToken['token'],'Logo cambiado');
            else $this->response["message"] = "No se cambio el nombre del banner";
            
        }else{
            $this->response["message"] = "No se pudo cambiar el banner (imagen)";
            //$this->response["data"] = $data['imagen'];
            
        } 
	    return $this->getResponse();
	}
	
	function changeLogo($data,$token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();	
		}
		
        
	    $path = "/home/aqupecom/public_html/data/image/afiliados/";
	    
	    
	    //$file = $path . $nuevoNombreImagen;
	    $imagen64 = explode(',',$data['imagen']);
	    //$extension = mime_content_type($imagen64[0]);
        $dataImg = $imagen64[1];
        $dataImg = str_replace(' ', '+', $dataImg);
        $dataImg = base64_decode($dataImg);
        $nuevoNombreImagen = $data['afiliado'] . ' aqupe logo.' . $data['extension'];//$extension
        $file = $path . $nuevoNombreImagen ;
        if (file_put_contents($file, $dataImg)){
            $query = 'UPDATE proveedores SET img = ? WHERE idProveedor = ?;';
            $resUpt = $this->update($query,[$nuevoNombreImagen,$data["idAfiliado"]]);
            if ($resUpt) $this->setResponse(false,$resultToken['token'],'Logo cambiado');
            else $this->response["message"] = "No se cambio el nombre del logo";
            
        }else $this->response["message"] = "No se pudo cambiar el logo (imagen)";
	    
	    return $this->getResponse();
	    /*$data['image']
	    $imagen64 = explode(',',$reqData['imagenFile']);
        $data = $imagen64[1];
        $data = str_replace(' ', '+', $data);
        $data = base64_decode($data);
        $file = $path.$reqData["img"];
        $success = file_put_contents($file, $data);
        
        $folderPath = "images/";
        $image_parts = explode(";base64,", $img);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);
        $file = $folderPath . uniqid() . '.png';
        file_put_contents($file, $image_base64);*/
	}
	
}
/**
 * 
 */
class AdminAfiliados_ extends Conexion{

	function getAfiliados($token){
		$res = array("error"=>true,
				"token"=>$token,
				"message"=>"No se pudo procesar la solicitud",
				"data"=>"");
		$sql = "SELECT idProveedor, p.razonSocial, p.ruc, p.nombreComercial, p.horarioApertura, p.horarioCierre, p.idUsuario,us.correoElectronico as usuario, p.idCategoria, ca.categoria, p.estado, p.calificacion, p.numeroCuenta, p.banco, p.img, p.fondo, p.idDireccion, p.data, p.telefono2, p.telefono, p.fechaRegistro FROM proveedores p JOIN categorias ca on ca.idCategoria = p.idCategoria left join usuarios us on us.idUsuario= p.idUsuario";
		$data = $this->selectQuery($sql);
		if (count($data)>0) {
			$res["error"] = false;
			$res["message"] = "Lista de afiliados";
			$res["data"] = $data;
		}else $res["message"] = "Sin resultados";
		$this->close();
		return json_encode($res,JSON_PRETTY_PRINT);
	}

	function changeState($afiliado){
		$res = array("error"=>true,
				"token"=>$afiliado["token"],
				"message"=>"No se pudo procesar la solicitud",
				"data"=>"");
		$sql = "UPDATE `proveedores` SET `estado` = ? WHERE `idProveedor` = ?;";
		
		$stmt = $this->prepare($sql);
	    $stmt->bind_param('ii',$afiliado["estado"],$afiliado["idAfiliado"]);
		$data = array();
		if ($stmt->execute()){
			$res["error"] = false;
			$res["message"] = "Afiliado actualizado";
		}else $res["message"] = "Error, no se cambio de estado, intentelo nuevamente"; 
		$stmt->close();
		$this->close();
		return json_encode($res,JSON_PRETTY_PRINT);
	}


}



?>
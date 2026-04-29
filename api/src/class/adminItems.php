<?php
/**
 * 
 */
require_once "jwt.php";
class AdminItems extends PDOConnection{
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
	
	
	function getItem($reqData){
        
        $query = "SELECT p.idProducto, p.titulo, p.codigo, p.descripcion, p.marca, p.modelo, p.img, p.precioUnitario, p.stock, p.idUnidadMedida, p.idProveedor, p.idCategoria, p.idSubcategoria, p.tiempoPreparado, um.unidadMedida, ca.categoria, sc.subcategoria, pr.nombreComercial, pr.horarioApertura, pr.horarioCierre FROM productos p LEFT JOIN unidadmedida um on um.idUnidadMedida = p.idUnidadMedida JOIN proveedores pr on pr.idProveedor = p.idProveedor JOIN categorias ca on ca.idCategoria = p.idCategoria JOIN subcategorias sc on sc.idSubcategoria = p.idSubcategoria WHERE p.idProducto =?";
        //"SELECT p.idProducto, p.titulo, p.codigo, p.descripcion, p.marca, p.modelo, p.img, p.precioUnitario, p.stock, p.idUnidadMedida, p.idProveedor, p.idCategoria, p.idSubcategoria, p.tiempoPreparado, um.unidadMedida, ca.categoria, sc.subcategoria FROM productos p LEFT JOIN unidadmedida um on um.idUnidadMedida = p.idUnidadMedida JOIN categorias ca on ca.idCategoria = p.idCategoria JOIN subcategorias sc on sc.idSubcategoria = p.idSubcategoria WHERE p.idProducto = ?";
        
        $result = $this->selectQuery($query,[$reqData["id"]]);
        if(!$result) $this->response["message"] = "Error";
		else{
	    	if (count($result)>0) {
	    	    $this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = "item detail";
			}else $this->response["message"] = "Sin resultados";
		}
		return $this->getResponse();
	}
	function setMejorValorados($data,$token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		
		$query = "UPDATE adicionales SET mejor_valorados  = ? ";
	    $result = $this->update($query, [$data["data"]]);
	    if(!$result) $this->response["message"] = "Error al ejecuar consulta:" . $result;
	    else {
	        $this->setResponse(false,$resultToken['token'],'Lista modificada');
	    }
		//return $this->getResponse();
	    return $this->getResponse();
	}
	function getItemsByAfiliado($dataProvider){
		$resultToken = Auth::verify($dataProvider["token"]);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "SELECT p.idProducto, p.titulo, p.codigo, p.descripcion, p.marca, p.modelo, p.contenido, p.img, p.precioUnitario, p.stock, p.idUnidadMedida,um.codigo as codigoUM, p.idCategoria, p.idSubcategoria, p.tiempoPreparado, ca.categoria, sc.subcategoria FROM productos p INNER JOIN categorias ca on ca.idCategoria = p.idCategoria INNER JOIN subcategorias sc on sc.idSubcategoria = p.idSubcategoria INNER JOIN unidadmedida um on um.idUnidadMedida = p.idUnidadMedida WHERE p.estado = 1 AND p.idProveedor = ?";
	    $result = $this->selectQuery($query, [$dataProvider["idProveedor"]]);
	    if(!$result) $this->response["message"] = "Error";
	    else {
	        if(count($result)>0){
	            $this->setResponse(false,$resultToken['token'],'Lista de items',$result);
	        }else{
	            $this->setResponse(false,$resultToken['token'],'Sin resultados',$result);
	        }
	    }
	    return $this->getResponse();
	}
	function getItems($token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "SELECT p.idProducto, p.titulo, p.codigo, p.descripcion, p.marca,p.idProveedor,pr.nombreComercial, p.modelo, p.contenido, p.img, p.precioUnitario, p.stock, p.idUnidadMedida, p.idCategoria, p.idSubcategoria, p.tiempoPreparado, ca.categoria, sc.subcategoria FROM productos p INNER JOIN categorias ca on ca.idCategoria = p.idCategoria INNER JOIN subcategorias sc on sc.idSubcategoria = p.idSubcategoria INNER JOIN proveedores pr on pr.idProveedor = p.idProveedor order by pr.nombreComercial";
	    $result = $this->select($query);
	    if(!$result) $this->response["message"] = "Error";
	    else {
	        if(count($result)>0){
	            $this->setResponse(false,$resultToken['token'],'Lista de items',$result);
	        }else{
	            $this->setResponse(false,$resultToken['token'],'Sin resultados',$result);
	        }
	    }
	    return $this->getResponse();
	}
	function setProductoWeb($reqData,$token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		
		$reqData["img"] = trim($reqData["img"]);
	    //$path = "/home/aqupecom/public_html/data/";
	    /*$path = "/home/aqupecom/public_html/data/image/";
	    $imagen64 = explode(',',$reqData['imagenFile']);
        $data = $imagen64[1];
        $data = str_replace(' ', '+', $data);
        $data = base64_decode($data);
        $file = $path.$reqData["img"];
        $success = file_put_contents($file, $data);
	    
*/
		
		$query = "INSERT INTO productos(titulo, codigo, descripcion, marca, modelo, img, precioUnitario, stock, idUnidadMedida, idProveedor, idCategoria, idSubcategoria, estado, tiempoPreparado) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		$result = $this->insert($query, [$reqData["titulo"],$reqData["codigo"],$reqData["descripcion"],$reqData["marca"],$reqData["modelo"],$reqData["img"],$reqData["precioUnitario"],$reqData["stock"],$reqData["idUnidadMedida"],$reqData["idProveedor"],$reqData["idCategoria"],$reqData["idSubcategoria"],'1',$reqData["tiempoPreparado"]]);
		if(!$result) $this->response["message"] = "Error, no se puedo guardar";
	    else {
	        $this->setResponse(false,$resultToken['token'],'Producto guardado');
	    }
		return $this->getResponse();
	}
	
	function setProducto($reqData,$token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		
		$reqData["img"] = trim($reqData["img"]);
	    //$path = "/home/aqupecom/public_html/data/";
	    $path = "/home/aqupecom/public_html/data/image/";
	    $imagen64 = explode(',',$reqData['imagenFile']);
        $data = $imagen64[1];
        $data = str_replace(' ', '+', $data);
        $data = base64_decode($data);
        $file = $path.$reqData["img"];
        $success = file_put_contents($file, $data);
	    

		
		$query = "INSERT INTO productos(titulo, codigo, descripcion, marca, modelo, img, precioUnitario, stock, idUnidadMedida, idProveedor, idCategoria, idSubcategoria, estado, tiempoPreparado) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		$result = $this->insert($query, [$reqData["titulo"],$reqData["codigo"],$reqData["descripcion"],$reqData["marca"],$reqData["modelo"],$reqData["img"],$reqData["precioUnitario"],$reqData["stock"],$reqData["idUnidadMedida"],$reqData["idProveedor"],$reqData["idCategoria"],$reqData["idSubcategoria"],'1',$reqData["tiempoPreparado"]]);
		if(!$result) $this->response["message"] = "Error, no se puedo guardar";
	    else {
	        $this->setResponse(false,$resultToken['token'],'Producto guardado');
	    }
		return $this->getResponse();
	}
	
	function putProducto($reqData,$token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		
		
		$imageName = "";
		//$img = imagecreatefromstring(base64_decode($reqData['imagenFile']));
		if (strlen($reqData['imagenFile'])>100){
		    
	        $path = "/home/aqupecom/public_html/data/image/";
	        $imagen64 = explode(',',$reqData['imagenFile']);
            $data = $imagen64[1];
            $data = str_replace(' ', '+', $data);
            $data = base64_decode($data);
            $file = $path.$reqData["img"];
            $success = file_put_contents($file, $data);
            
            $imageName = $reqData["img"];
            
		}
	    
        
        $result;
		if($imageName==""){
		    $query = "UPDATE productos SET titulo=?,codigo=?,descripcion=?,marca=?,modelo=?,precioUnitario=?,stock=?,idUnidadMedida=?,idCategoria=?,idSubcategoria=?,tiempoPreparado=? WHERE idProducto = ?";
		    $result = $this->update($query, [$reqData["titulo"],$reqData["codigo"],	$reqData["descripcion"],$reqData["marca"],$reqData["modelo"],$reqData["precioUnitario"],$reqData["stock"],$reqData["idUnidadMedida"],$reqData["idCategoria"],$reqData["idSubcategoria"],$reqData["tiempoPreparado"],$reqData["idProducto"]]);    
		}else{
		    $query = "UPDATE productos SET titulo=?,codigo=?,descripcion=?,marca=?,modelo=?,img=?,precioUnitario=?,stock=?,idUnidadMedida=?,idCategoria=?,idSubcategoria=?,tiempoPreparado=? WHERE idProducto = ?";
		    $result = $this->update($query, [$reqData["titulo"],$reqData["codigo"],	$reqData["descripcion"],$reqData["marca"],$reqData["modelo"],$imageName,$reqData["precioUnitario"],$reqData["stock"],$reqData["idUnidadMedida"],$reqData["idCategoria"],$reqData["idSubcategoria"],$reqData["tiempoPreparado"],$reqData["idProducto"]]);    
		}
		
		/*$query = "UPDATE productos SET titulo=?,codigo=?,descripcion=?,marca=?,modelo=?,img=?,precioUnitario=?,stock=?,idUnidadMedida=?,idCategoria=?,idSubcategoria=?,tiempoPreparado=? WHERE idProducto = ?";
		
		$query = "UPDATE productos SET titulo=?,codigo=?,descripcion=?,marca=?,modelo=?,img=?,precioUnitario=?,stock=?,idUnidadMedida=?,idCategoria=?,idSubcategoria=?,tiempoPreparado=? WHERE idProducto = ?";
		$result = $this->update($query, [$reqData["titulo"],$reqData["codigo"],	$reqData["descripcion"],$reqData["marca"],$reqData["modelo"],$imageName,$reqData["precioUnitario"],$reqData["stock"],$reqData["idUnidadMedida"],$reqData["idCategoria"],$reqData["idSubcategoria"],$reqData["tiempoPreparado"],$reqData["idProducto"]]);*/
		
		
		if(!$result) {
		    if($imageName == "") $this->response["message"] = "Error al ejecuar consulta";
		    else $this->response["message"] = "Imagen cambiada";
		}else {
	        $this->setResponse(false,$resultToken['token'],'Producto modificado');
	    }
		return $this->getResponse();
	}
	
	private function check_base64_image($data, $valid_mime) {
        $img = imagecreatefromstring($data);
    
        if (!$img) {
            return false;
        }
    
        $size = getimagesizefromstring($data);
    
        if (!$size || $size[0] == 0 || $size[1] == 0 || !$size['mime']) {
            return false;
        }
    
        return true;
    }
	
	
	function setCategoria($reqData,$token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "INSERT INTO categorias(`categoria`, `descripcion`, `img`) VALUES (?,?,?)";
		$result = $this->insert($query, [$reqData["categoria"],$reqData["descripcion"],$reqData["imagen"]]);
		if(!$result) $this->response["message"] = "Error. No se guardo categoria";
	    else {
	        $this->setResponse(false,$resultToken['token'],'Categoria registrada.');
	    }
		return $this->getResponse();
	}
	
	
	
	
	function putCategoria($reqData,$token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		
	    $query = "UPDATE categorias SET categoria=?,descripcion=?,img=? WHERE idCategoria = ?";
		$result = $this->update($query, [$reqData["categoria"],$reqData["descripcion"],$reqData["imagen"],$reqData["idCategoria"]]);
		if(!$result) $this->response["message"] = "Error. No se actualizo categoria";
	    else {
	        $this->setResponse(false,$resultToken['token'],'Categoria actualizada.');
	    }
		return $this->getResponse();
	}
	
	function setSubcategoria($reqData,$token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "INSERT INTO subcategorias(subcategoria, idCategoria, descripcion, img) VALUES (?,?,?,?)";
		$result = $this->insert($query, [$reqData["subcategoria"],$reqData["idCategoria"],$reqData["descripcion"],$reqData["imagen"]]);
		if(!$result) $this->response["message"] = "Error. No se guardo categoria";
	    else {
	        $this->setResponse(false,$resultToken['token'],'Categoria registrada.');
	    }
		return $this->getResponse();
	}
	
	function putSubcategoria($reqData,$token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		//UPDATE subcategorias SET subcategoria=[value-2],descripcion=[value-3],idCategoria=[value-4],img=[value-5] WHERE 1
		$query = "UPDATE subcategorias SET subcategoria=?,idCategoria=?,descripcion=?,img=? WHERE idSubcategoria = ?";
		$result = $this->update($query,[$reqData["subcategoria"],$reqData["idCategoria"], $reqData["descripcion"],$reqData["imagen"],$reqData["idSubcategoria"]]);
		if(!$result) $this->response["message"] = "Error. No se actualizo subcategoria";
	    else {
	        $this->setResponse(false,$resultToken['token'],'Subcategoria actualizada.');
	    }
		return $this->getResponse();
	}
	
	
	
	
    
}
class AdminItems_ extends Conexion{
	
	/*function getItemsByAfiliado($dataProvider){
		$res = array("error"=>true,
				"token"=>"",
				"message"=>"No se pudo procesar la solicitud",
				"data"=>"");

		$sql = "SELECT p.`idProducto`, p.`titulo`, p.`codigo`, p.`descripcion`, p.`marca`, p.`modelo`, p.`contenido`, p.`img`, p.`precioUnitario`, p.`stock`, p.`idUnidadMedida`,um.codigo as codigoUM, p.`idCategoria`, p.`idSubcategoria`, p.`tiempoPreparado`, ca.categoria, sc.subcategoria FROM `productos` p INNER JOIN categorias ca on ca.idCategoria = p.idCategoria INNER JOIN subcategorias sc on sc.idSubcategoria = p.idSubcategoria INNER JOIN unidadMedida um on um.idUnidadMedida = p.idUnidadMedida WHERE p.estado = 1 AND p.idProveedor = ?";
		
		$stmt = $this->prepare($sql);
	    $stmt->bind_param('s',$dataProvider["idProveedor"]);
		$data = array();
		if ($stmt->execute()){
			$result = $stmt->get_result();
			if($result->num_rows > 0){
				while ($row = $result->fetch_assoc()) {
					$data[] = $row;
				}
				$result->free();  
				$res["error"] = false;
				$res["message"] = "Lista de items";
				$res["data"] = $data;
			}else{
				$res["message"] = "Sin resultado";
			}
		}else $res["message"] = "consulta a db erronea";
		$res["token"] = $dataProvider["token"];
		$stmt->close();
		$this->close();
		//return $dataProvider["token"];
		return json_encode($res,JSON_PRETTY_PRINT);
	}*/

	function getItem($reqData){
		$res = array("error"=>true,
				"message"=>"No se pudo procesar la solicitud",
				"data"=>"");
		$verify = Auth::Check($reqData["token"], $reqData["server"]);
		if ($verify!=="ok") {
			$res["message"] = $verify;
			return json_encode($res,JSON_PRETTY_PRINT);
		}
		$sql = "SELECT p.idProducto, p.titulo, p.codigo, p.descripcion, p.marca, p.modelo, p.img, p.precioUnitario, p.stock, p.idUnidadMedida, p.idProveedor, p.idCategoria, p.idSubcategoria, p.tiempoPreparado, um.unidadMedida, ca.categoria, sc.subcategoria FROM productos p INNER JOIN unidadmedida um on um.idUnidadMedida = p.idUnidadMedida JOIN categorias ca on ca.idCategoria = p.idCategoria JOIN subcategorias sc on sc.idSubcategoria = p.idSubcategoria WHERE p.idProducto = ?";
		
		$stmt = $this->prepare($sql);
	    $stmt->bind_param('i',$reqData["id"]);
		$data = array();
		if ($stmt->execute()){
			$result = $stmt->get_result();
			if($result->num_rows > 0){
				while ($row = $result->fetch_assoc()) {
					$data[] = $row;
				}
				$result->free();  
				$res["error"] = false;
				$res["message"] = "Item";
				$res["data"] = $data;
			}else{
				$res["message"] = "No se encontraron coincidencias";
				$res["error"] = false;	
			}

		}else $res["message"] = "consulta a db erronea";
		$stmt->close();
		$this->close();
		//return $dataProvider["token"];
		return json_encode($res,JSON_PRETTY_PRINT);
	}

	function setProducto($reqData){
		$res = array("error"=>true,
				"token"=>$reqData["token"],
				"message"=>"No se pudo procesar la solicitud",
				"data"=>"");
		$sql = "INSERT INTO productos(titulo, codigo, descripcion, marca, modelo, img, precioUnitario, stock, idUnidadMedida, idProveedor, idCategoria, idSubcategoria, estado, tiempoPreparado) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		
		$stmt = $this->prepare($sql);
	    $stmt->bind_param('ssssssddiiiiis',$reqData["titulo"],$reqData["codigo"],$reqData["descripcion"],$reqData["marca"],$reqData["modelo"],$reqData["img"],$reqData["precioUnitario"],$reqData["stock"],$reqData["idUnidadMedida"],$reqData["idProveedor"],$reqData["idCategoria"],$reqData["idSubcategoria"],$estado,$reqData["tiempoPreparado"]);
	    $estado = 1;
		$data = array();
		if ($stmt->execute()){
			$id = $stmt->insert_id;
			if (is_numeric($id)) {
				$res["error"] = false;
				$res["message"] = "Producto insertado";
				$res["data"] = array("id"=>$id);
			}else{
				$res["message"] = "Error al insertar producto";
			}
		}else $res["message"] = "consulta a db erronea";
		$stmt->close();
		$this->close();
		//return $dataProvider["token"];
		return json_encode($res,JSON_PRETTY_PRINT);
	}
	
	function putProducto($reqData){
		$res = array("error"=>true,
				"token"=>$reqData["token"],
				"message"=>"No se pudo procesar la solicitud",
				"data"=>"");
		$sql = "UPDATE productos SET titulo=?,codigo=?,descripcion=?,marca=?,modelo=?,img=?,precioUnitario=?,stock=?,idUnidadMedida=?,idCategoria=?,idSubcategoria=?,tiempoPreparado=? WHERE idProducto = ?";
		
		$stmt = $this->prepare($sql);
	    $stmt->bind_param('ssssssddiiisi',
	    	$reqData["titulo"],
	    	$reqData["codigo"],
	    	$reqData["descripcion"],
	    	$reqData["marca"],
	    	$reqData["modelo"],
	    	$reqData["img"],$reqData["precioUnitario"],$reqData["stock"],
	    	$reqData["idUnidadMedida"],$reqData["idCategoria"],
	    	$reqData["idSubcategoria"],$reqData["tiempoPreparado"],
	    	$reqData["idProducto"]);
		$data = array();
		if ($stmt->execute()){
			$res["error"] = false;
			$res["message"] = "Producto actualizado";
		}else $res["message"] = "Error, no se actualizo, intentelo nuevamente"; 
		$stmt->close();
		$this->close();
		return json_encode($res,JSON_PRETTY_PRINT);
	}

	function setCategoria($reqData){
		$res = array("error"=>true,
				"token"=>$reqData["token"],
				"message"=>"No se pudo procesar la solicitud",
				"data"=>"");
		$sql = "INSERT INTO categorias(`categoria`, `descripcion`, `img`) VALUES (?,?,?)";
		$stmt = $this->prepare($sql);
	    $stmt->bind_param('sss',$reqData["categoria"],$reqData["descripcion"],$reqData["imagen"]);
		$data = array();
		if ($stmt->execute()){
			$id = $stmt->insert_id;
			if (is_numeric($id)) {
				$res["error"] = false;
				$res["message"] = "Categoria insertada";
				$res["data"] = array("id"=>$id);
			}else{
				$res["message"] = "Error al insertar categoria";
			}
		}else $res["message"] = "consulta a db erronea";
		$stmt->close();
		$this->close();
		//return $dataProvider["token"];
		return json_encode($res,JSON_PRETTY_PRINT);
	}

	function putCategoria($reqData){
		$res = array("error"=>true,
				"token"=>$reqData["token"],
				"message"=>"No se pudo procesar la solicitud",
				"data"=>"");
		$sql = "UPDATE categorias SET categoria=?,descripcion=?,img=? WHERE idCategoria = ?";
		
		$stmt = $this->prepare($sql);
	    $stmt->bind_param('sssi',$reqData["categoria"], $reqData["descripcion"],$reqData["imagen"],	$reqData["idCategoria"]);
		$data = array();
		if ($stmt->execute()){
			$res["error"] = false;
			$res["message"] = "Categoria actualizada";
		}else $res["message"] = "Error, no se actualizo, intentelo nuevamente"; 
		$stmt->close();
		$this->close();
		return json_encode($res,JSON_PRETTY_PRINT);
	}


	function setSubcategoria($reqData){
		$res = array("error"=>true,
				"token"=>$reqData["token"],
				"message"=>"No se pudo procesar la solicitud",
				"data"=>"");
		$sql = "INSERT INTO subcategorias(subcategoria, idCategoria, descripcion, img) VALUES (?,?,?,?)";
		$stmt = $this->prepare($sql);
	    $stmt->bind_param('siss',$reqData["subcategoria"],$reqData["idCategoria"],$reqData["descripcion"],$reqData["imagen"]);
		$data = array();
		if ($stmt->execute()){
			$id = $stmt->insert_id;
			if (is_numeric($id) && $id > 0) {
				$res["error"] = false;
				$res["message"] = "Subcategoria insertada";
				$res["data"] = array("id"=>$id);
			}else{
				$res["message"] = "Error al insertar subcategoria";
			}
		}else $res["message"] = "consulta a db erronea";
		$stmt->close();
		$this->close();
		//return $dataProvider["token"];
		return json_encode($res,JSON_PRETTY_PRINT);
	}

	function putSubcategoria($reqData){
		$res = array("error"=>true,
				"token"=>$reqData["token"],
				"message"=>"No se pudo procesar la solicitud",
				"data"=>"");
		$sql = "UPDATE categorias SET subcategoria=?,idcategoria=?,descripcion=?,img=? WHERE idSubcategoria = ?";
		
		$stmt = $this->prepare($sql);
	    $stmt->bind_param('sssi',$reqData["subcategoria"],$reqData["idCategoria"], $reqData["descripcion"],$reqData["imagen"],	$reqData["idSubcategoria"]);
		$data = array();
		if ($stmt->execute()){
			$res["error"] = false;
			$res["message"] = "Categoria actualizada";
		}else $res["message"] = "Error, no se actualizo, intentelo nuevamente"; 
		$stmt->close();
		$this->close();
		return json_encode($res,JSON_PRETTY_PRINT);
	}

}

?>
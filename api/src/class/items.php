<?php 

/**
 * 
 */
class Item extends PDOConnection{
	private $response = array("error"=>true,"message"=>"No se pudo procesar la solicitud","data"=>"");
	private function getResponse(){
		return $this->response;
	}
	private function setResponse($error=true,$token=null,$message=null,$data=null){
		$this->response["error"] = $error;
		if ($token != null) $this->response["token"] = $token;
		if ($message != null || $message!='') $this->response["message"] = $message;
		if ($data!=null ) $this->response["data"] = $data;
	}

    public function getCategories(){
		$sql = "SELECT idCategoria, categoria, descripcion, img, '' as proveedores  FROM categorias";
		$result = $this->select($sql);
	    if(!$result)$this->response["message"] = "Error en db";
		else{
	    	if (count($result)>0) {
	    		for ($i=0; $i < count($result); $i++) { 
					$dataProviders = $this->proveedoresXCat($result[$i]['idCategoria']);
					$result[$i]['proveedores'] = ($dataProviders);
				}
		 		$this->response["data"] = $result;
     	        $this->response["error"] = false;
		 		$this->response["message"] = "Categorias";
	   	    }else $this->response["message"] = "Sin resultados";
	    }
	    return $this->getResponse();
	}
	

	function masVendidos() {
	    $sql  = "SELECT mas_vendidos FROM adicionales limit 1";
	    //$sql  = "SELECT p.idProducto, p.titulo, p.codigo, p.marca, p.modelo, p.contenido, p.precioUnitario, p.stock, p.idUnidadMedida, p.idCategoria,ca.categoria, p.idSubcategoria, p.img, p.tiempoPreparado, pr.nombreComercial, pr.idProveedor, p.calificacion FROM productos p INNER JOIN categorias ca on ca.idCategoria = p.idCategoria INNER JOIN proveedores pr on pr.idProveedor = p.idProveedor WHERE p.estado = 1 order by p.calificacion desc limit 20";
	    $result = $this->select($sql);
		if(!$result) $this->response["message"] = "Error en db";
		else{
	    	if (count($result)>0) {
				$this->response["data"] = json_decode($result[0]['mas_vendidos'],true);
				$this->response["error"] = false;
				$this->response["message"] = "Productos mas vendidos";
			}else $this->response["message"] = "Sin resultados";
		}
		return $this->getResponse();
	    //return json_encode($this->getResponse(),JSON_PRETTY_PRINT); 
	}
	
	function bannerPrincipal() {
	    $sql  = "SELECT banner FROM adicionales";
	    //$sql  = "SELECT p.idProducto, p.titulo, p.codigo, p.marca, p.modelo, p.contenido, p.precioUnitario, p.stock, p.idUnidadMedida, p.idCategoria,ca.categoria, p.idSubcategoria, p.img, p.tiempoPreparado, pr.nombreComercial, pr.idProveedor, p.calificacion FROM productos p INNER JOIN categorias ca on ca.idCategoria = p.idCategoria INNER JOIN proveedores pr on pr.idProveedor = p.idProveedor WHERE p.estado = 1 order by p.calificacion desc limit 20";
	    $result = $this->select($sql);
		if(!$result) $this->response["message"] = "Error en db";
		else{
	    	if (count($result)>0) {
				$this->response["data"] = json_decode($result[0]['banner'],true);
				$this->response["error"] = false;
				$this->response["message"] = "Banner principal";
			}else $this->response["message"] = "Sin resultados";
		}
		return $this->getResponse();
	}
    
    
    
    function getItems($token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "SELECT p.idProducto, p.titulo, p.codigo, p.descripcion, p.marca,p.idProveedor,pr.nombreComercial, p.modelo, p.contenido, p.img, p.precioUnitario, p.stock, p.idUnidadMedida, p.idCategoria, p.idSubcategoria, p.tiempoPreparado, ca.categoria, sc.subcategoria FROM productos p INNER JOIN categorias ca on ca.idCategoria = p.idCategoria INNER JOIN subcategorias sc on sc.idSubcategoria = p.idSubcategoria INNER JOIN proveedores pr on pr.idProveedor = p.idProveedor AND pr.idProveedor = ? WHERE p.estado = 1 order by pr.nombreComercial";
	    $result = $this->selectQuery($query,[$resultToken['data']['id']]);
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
		$result = $this->insert($query, [$reqData["titulo"],$reqData["codigo"],$reqData["descripcion"],$reqData["marca"],$reqData["modelo"],$reqData["img"],$reqData["precioUnitario"],$reqData["stock"],$reqData["idUnidadMedida"],$resultToken['data']['id'],$reqData["idCategoria"],$reqData["idSubcategoria"],'1',$reqData["tiempoPreparado"]]);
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
		
		if (strlen($reqData['imagenFile'])>100){
		    //$path = "/home/aqupecom/public_html/data/";
	        $path = "/home/aqupecom/public_html/data/image/";
	        $imagen64 = explode(',',$reqData['imagenFile']);
            $data = $imagen64[1];
            $data = str_replace(' ', '+', $data);
            $data = base64_decode($data);
            $file = $path.$reqData["img"];
            $success = file_put_contents($file, $data);
		}
	    
        
        
		
		$query = "UPDATE productos SET titulo=?,codigo=?,descripcion=?,marca=?,modelo=?,img=?,precioUnitario=?,stock=?,idUnidadMedida=?,idCategoria=?,idSubcategoria=?,tiempoPreparado=? WHERE idProducto = ? AND idProveedor =?";
		$result = $this->update($query, [$reqData["titulo"],$reqData["codigo"],	$reqData["descripcion"],$reqData["marca"],$reqData["modelo"],$reqData["img"],$reqData["precioUnitario"],$reqData["stock"],$reqData["idUnidadMedida"],$reqData["idCategoria"],$reqData["idSubcategoria"],$reqData["tiempoPreparado"],$reqData["idProducto"],$resultToken['data']['id']]);
		if(!$result) $this->response["message"] = "Error al ejecuar consulta";
	    else {
	        $this->setResponse(false,$resultToken['token'],'Producto modificado');
	    }
		return $this->getResponse();
	}
	
	
	function buscarItems($texto){		
		$query = "SELECT p.`idProducto`, p.`titulo`, p.`codigo`, p.`marca`, p.`modelo`, p.`contenido`, p.`precioUnitario`, p.`stock`, p.`idUnidadMedida`, p.`idCategoria`,ca.categoria, p.`idSubcategoria`, p.img, p.`tiempoPreparado`,pr.idProveedor, pr.nombreComercial, p.`calificacion` from productos p INNER JOIN categorias ca on ca.idCategoria = p.idCategoria INNER JOIN proveedores pr on pr.idProveedor = p.idProveedor WHERE  p.estado = '1' AND p.titulo LIKE ? limit 30";
		//$data = [':search' => '%'.$texto.'%'];
		$search = '%'.strtoupper($texto).'%';
		$data = array($search);
		$result = $this->selectQuery($query, $data);
		if(!$result) $this->response["message"] = "Error en db ";
		else{
	    	if (count($result)>0) {
				$this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = count($result)." encontrado(s)";
			}else $this->response["message"] = "Sin resultados";
		}
		return json_encode($this->getResponse(),JSON_PRETTY_PRINT);
	}


	function buscarAfiliados($texto){
		$query = "SELECT p.idProveedor,p.nombreComercial, p.horarioApertura, p.horarioCierre, p.calificacion,p.img FROM proveedores p WHERE p.nombreComercial LIKE ? AND p.estado = 1";
		$search = '%'.strtoupper($texto).'%';
		$data = array($search);
		$result = $this->selectQuery($query, $data);
		if(!$result) $this->response["message"] = "Error en db ";
		else{
	    	if (count($result)>0) {
				$this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = count($result)." encontrado(s)";
			}else $this->response["message"] = "Sin resultados";
		}
		return json_encode($this->getResponse(),JSON_PRETTY_PRINT);
	}

	function getItemDetail($id){
	    //actualizar consulta a 
	    //$query = "SELECT p.`idProducto`, p.`titulo`, p.`codigo`, p.`descripcion`, p.`marca`, p.`modelo`, p.`img`, p.`precioUnitario`, pr.nombreComercial as afiliado,pr.idProveedor as idAfiliado, p.`idCategoria`, sc.`subcategoria`, p.`tiempoPreparado`, p.`calificacion`,'' as hash FROM `productos` p INNER JOIN subcategorias sc on sc.idSubcategoria = p.idSubcategoria INNER JOIN proveedores pr on pr.idProveedor = p.idProveedor WHERE p.idProducto = :idProducto LIMIT 1";
		$query = "SELECT p.`idProducto`, p.`titulo`, p.`codigo`, p.`descripcion`, p.`marca`, p.`modelo`, p.`img`, p.`precioUnitario`, pr.nombreComercial as afiliado,pr.idProveedor,pr.idProveedor as idAfiliado, p.`idCategoria`, sc.`subcategoria`, p.`tiempoPreparado`, p.`calificacion`,'' as hash FROM `productos` p INNER JOIN subcategorias sc on sc.idSubcategoria = p.idSubcategoria INNER JOIN proveedores pr on pr.idProveedor = p.idProveedor WHERE p.idProducto = :idProducto LIMIT 1";
		$data = [':idProducto'=>$id];
		$result = $this->selectQuery($query, $data);
		if(!$result) $this->response["message"] = "Error";
		else{
	    	if (count($result)>0) {
				$this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = "ok";
			}else $this->response["message"] = "Sin resultados";
		}
		return $this->getResponse();
	}



	/**
	 * [proveedoresXCat Lista de proveedores por categoria]
	 * @param  [int] $idCategoria [idCategoria]
	 * @return [array]              [result query in array associative]
	 */
	private function proveedoresXCat($idCategoria){
	    $query = "SELECT pr.`idProveedor`, pr.`nombreComercial`, pr.`horarioApertura`, pr.`horarioCierre`, pr.`idCategoria`, pr.`calificacion`, pr.img, di.coordenadas FROM `proveedores` pr LEFT JOIN direcciones di ON di.idDireccion = pr.idDireccion   WHERE pr.estado = '1' and pr.idCategoria = :idCategoria";
		//$query = "SELECT `idProveedor`, `nombreComercial`, `horarioApertura`, `horarioCierre`, `idCategoria`, `calificacion`, img FROM `proveedores` WHERE estado = '1' and idCategoria = :idCategoria";
		$data = [':idCategoria'=>$idCategoria];
		$result = $this->selectQuery($query, $data);
		return $result;
	}

}


 ?>
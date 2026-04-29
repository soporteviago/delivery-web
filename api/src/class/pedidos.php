<?php
date_default_timezone_set('America/Lima');
class Pedidos extends PDOConnection{
	private $response = array("error"=>true,"token"=>'',"message"=>"No se pudo procesar la solicitud","data"=>"");
	private function getResponse(){
		return $this->response;
	}
	
	//token verificar usuario, emviar correo para verificar propietario de token
	function getPedidoTemp($idPedido){
	    //Verificar que token pertenece a usuario
	    $now = date('Y-m-d');
		$query = "select idPedido, detallePedido, fecha, idDireccion,usuario,afiliados from pedido_temp where idPedido = ? and fecha = ? limit 1";
		$result = $this->selectQuery($query, [$idPedido,$now]);
		if (count($result)>0) {
			$this->response["error"] = false;
			$this->response["message"] = "Pedido temporal";
			$this->response["data"] = $result;
		}else $this->response["message"] = "No se encontro pedido";
		return $this->getResponse();
	}
	function insertPedidoTemp($data){
	    //Verificar que token pertenece a usuario
	    
	    $now = date('Y-m-d');
		$query = "INSERT INTO pedido_temp(detallePedido,fecha) VALUES (?,?)";
		$result = $this->insert($query, [$data['detallePedido'],$now]);
		if (is_numeric($result) && $result>0 ) {
			$this->response["error"] = false;
			$this->response["message"] = "Pedido temporal guardado";
			$this->response["data"] = $result;
		}else $this->response["message"] = "No se guardo el pedido temporal";
		return $this->getResponse();
	}
	function putPedidoTemp($data){
	    //Verificar que token pertenece a usuario
	    $query = "UPDATE pedido_temp SET detallePedido=? WHERE idPedido=?";
	    $body = [$data['detallePedido'],$data['idPedido']];
	    if(strlen($data['idDireccion'])>0){
	        $query = "UPDATE pedido_temp SET detallePedido=?,idDireccion=?,usuario=?, afiliados=? WHERE idPedido=?";
		    $body = [$data['detallePedido'],$data['idDireccion'],$data['usuario'],$data['afiliados'],$data['idPedido']];
	    }
		$result = $this->update($query, $body);
		if ($result) {
			$this->response["error"] = false;
			$this->response["message"] = "Pedido temporal actualizado";
			$this->response["data"] = $result;
		}else $this->response["message"] = "No se actualizo pedido temporal";
		return $this->getResponse();
	}
	
	
	
	public function getPedidoDetalle($data, $token){
	    
	    /*$resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}//else return $resultToken;*/
		
        $query = "SELECT pe.idPedido as pedido, pe.detalle, di.direccion, di.referencia
            FROM pedidos pe
            INNER JOIN direcciones di on di.idDireccion = pe.idDireccion
            WHERE pe.idPedido = ? ";
        $result = $this->selectQuery($query,[$data["pedido"]]);
        if (is_array($result) && count($result)>=0) {
            //$this->response["token"] = $resultToken['token'];
            $this->response["error"] = false;
		    $this->response["message"] = "Detalle del pedido";
		    $this->response["data"] = $result;
        }else $this->response["message"] = "Error al retornar datos";
        return $this->getResponse();
	}
	
	
	
	
	function insertPedido2($data, $token){
	    //print_r($data);
	    $idAfiliados = $data['idAfiliados'];
	    $detalle = $data['detalle'];
	    unset($data['idAfiliados']);
	    //unset($data['detalle']);
	    $query;
	    if ($data['idMedioPago'] == 2) $query = 'INSERT INTO pedidos(idUsuario, idDireccion, fechaPedido,hora, adicionales, montoPago, costoDelivery, descuento, estado, historial,idMedioPago,detalle) VALUES (:idUsuario,:idDireccion,CURDATE(),CURTIME(),:adicionales,:montoPago,:costoDelivery,:descuento,:estado,:historial,:idMedioPago,:detalle)';
	    elseif ($data['idMedioPago'] == 1) $query = 'INSERT INTO pedidos(idUsuario, idDireccion, fechaPedido,hora, adicionales, montoPago, costoDelivery, descuento, estado, historial,idMedioPago,fechaConfirmacion,detalle) VALUES (:idUsuario,:idDireccion,CURDATE(),CURTIME(),:adicionales,:montoPago,:costoDelivery,:descuento,:estado,:historial,:idMedioPago,NOW(),:detalle)';
	    
	    
	    $result = $this->insert($query, $data);
	    //return $result;
	    if (is_numeric($result) && $result>0 ) {
	        //$detallePeiddo = $this->insertPedidoDetalle($detalle,$result);
	        //$afiliados = $this->insertPedidoAfiliado($idAfiliados,$result);
	        /*if (!$afiliados || !$detallePeiddo) $this->response["message"] = "Pedido guardado; No se pudo notificar a afiliado(s)";
	        else{*/
	            
    			$this->response["error"] = false;
    			$this->response["message"] = "Pedido guardado";
    			$this->response["data"] = $result;
	        /*}*/
		}else $this->response["message"] = $result.":No se guardo el pedido";
		return $this->getResponse();
		
	}
	
	
	public function getPedidosEntregados($idUsuario,$token){
	    $query = "SELECT pe.idPedido as pedido, pe.fechaPedido, pe.hora, pe.montoPago, pe.estado,
            	di.nombre, di.direccion,
                mp.medio_pago,
                re.nombre, re.apellidos
            FROM pedidos pe
            
            INNER JOIN direcciones di on di.idDireccion = pe.idDireccion
            INNER JOIN medios_pago mp on mp.id_medio_pago = pe.idMedioPago
            LEFT JOIN repartidores re on re.idRepartidor = pe.idRepartidor 
            WHERE pe.idUsuario = ? AND pe.estado >=20 AND pe.estado <= 21";
        $result = $this->selectQuery($query, [$idUsuario]);
		if (count($result)>0) {
			$this->response["error"] = false;
			$this->response["message"] = "Pedidos entregados";
			$this->response["data"] = $result;
		}else $this->response["message"] = "No se encontro pedidos";
		return $this->getResponse();
	}
	
	
	
	
	
	public function getPedidosEnProceso($idUsuario,$token){
	    $query = "SELECT pe.idPedido as pedido, pe.fechaPedido, pe.hora, pe.montoPago, pe.estado,
            	di.nombre, di.direccion,
                mp.medio_pago,
                re.nombre, re.apellidos
            FROM pedidos pe
            
            INNER JOIN direcciones di on di.idDireccion = pe.idDireccion
            INNER JOIN medios_pago mp on mp.id_medio_pago = pe.idMedioPago
            LEFT JOIN repartidores re on re.idRepartidor = pe.idRepartidor 
            WHERE pe.idUsuario = ? AND pe.estado < 20 ";
        $result = $this->selectQuery($query, [$idUsuario]);
		if (count($result)>0) {
			$this->response["error"] = false;
			$this->response["message"] = "Pedidos en proceso";
			$this->response["data"] = $result;
		}else $this->response["message"] = "No se encontro pedidos";
		return $this->getResponse();
	}
	
	/**
	    
	    insert official
	*/
	function insertPedido($data, $token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
	   
	    $detalle = $data['detalle'];
	    $idAfiliados = $this->afiliadosDetalle($detalle);
	    unset($data['idAfiliados']);
	    $data['hash'] = 'por actualizar';
	    $data['idUsuario'] = $resultToken['data']['id'];
	    $data['afiliados'] = count($idAfiliados);
	    $query;
	    // medio pago 2 == yape
	    if ($data['idMedioPago'] == 2) $query = 'INSERT INTO pedidos(idUsuario, idDireccion, fechaPedido,hora, adicionales, montoPago, costoDelivery, descuento, estado, historial,idMedioPago,detalle, hash, cantAfiliados) VALUES (:idUsuario,:idDireccion,CURDATE(),CURTIME(),:adicionales,:montoPago,:costoDelivery,:descuento,:estado,:historial,:idMedioPago,:detalle,:hash, :afiliados)';
	    elseif ($data['idMedioPago'] == 1) $query = 'INSERT INTO pedidos(idUsuario, idDireccion, fechaPedido,hora, adicionales, montoPago, costoDelivery, descuento, estado, historial,idMedioPago,fechaConfirmacion,detalle,hash,cantAfiliados) VALUES (:idUsuario,:idDireccion,CURDATE(),CURTIME(),:adicionales,:montoPago,:costoDelivery,:descuento,:estado,:historial,:idMedioPago,NOW(),:detalle,:hash, :afiliados)';
	    
	    
	    $result = $this->insert($query, $data);
	    if (is_numeric($result) && $result>0 ) {
	        
	        $res = $this->insertPedidoAfiliado($idAfiliados,$result);
	        $this->response["error"] = false;
	        $this->response["data"] = $res;
	        if($res===false){
    			$resUpd = $this->update("UPDATE pedidos SET obs=? WHERE idPedido =? ", ['Afiliados no guardados, Por Notificar',$result]);
    			$this->response["message"] = "Alerta: Pedido guardado, no se notificaron a los afiliados";
    			
    			// registrar incidencia
	        }
	        //if (!$afiliados || !$detallePeiddo) $this->response["message"] = "Pedido guardado; No se pudo notificar a afiliado(s)";
	        //else{
	        if ($data['idMedioPago'] != 2){    
	            $notificacion = new Notification();
	            $resNotification = $notificacion->pushRepartidor("fPelYY7NQNS0p2qJ4AQjFN:APA91bGedpDT-PkMY_KOzjN_7JjuZskNUlQGJDk0cR3XMbaGyCpg1P4yTb8XUD-bBF5JuD8ctqE-SdEr0JhuUzhqZWHvxMWLLlsjdokaNHRt7xetMDD1-_asfdJGDCjIIwY0JPxQZVV4",'Nuevo Pedido por atender','Pedido: '.$result,'subtitle');
	            $this->response["message"] .= $resNotification;
	        }   

    		$this->response["data"] = $result;
	        
		}else $this->response["message"] = ":No se guardo el pedido" . $result;
		return $this->getResponse();
	}
	
	
	
	
	private function afiliadosDetalle($detallePedido){
	    $detalle = json_decode($detallePedido,true);
	    $idAfiliados =[];
        foreach($detalle as $id=>$val){
            $idAfiliados[] = $val['idAfiliado'];
        }
        $idAfiliados = array_unique($idAfiliados);
        return $idAfiliados;
	}
	/*private function insertPedidoDetalle($detalleJson, $idPedido){
	    //print_r(json_decode($detalle,true));
	    $detalle = json_decode($detalleJson,true);
	    $countInsert = 0;
	    $query = 'INSERT INTO pedidodetalle(idProducto, cantidad, precioUnitario, idPedido) VALUES (?,?,?,?)';
	    for ($i=0; $i < count($detalle); $i++) { 
    	    $result = $this->insert($query, [$detalle['idProducto'],$detalle['cantidad'],$detalle['precioUnitario'],$idPedido]);
    	    if (is_numeric($result) && $result>0 ) {
    	        $countInsert++;
    		}
        }
        echo $countInsert .'---'. $idPedido;
	    //$query = 'INSERT INTO pedidoproveedores(idProveedor, idPedido) VALUES (?,?)';
	    //$result = $this->insert($query, [$idAfiliado,$idPedido]);
	    ////if ($countInsert = count($detalle)) {
	       // return true;
		////}else return false
	}*/
    
	
	private function insertPedidoAfiliado($idAfiliados, $idPedido){
	    $countInsert = 0;
	    $query = 'INSERT INTO pedidoproveedores(idProveedor, idPedido) VALUES (?,?)';
	    for ($i=0; $i < count($idAfiliados); $i++) { 
    	    $result = $this->insert($query, [$idAfiliados[$i],$idPedido]);
    	    if (is_numeric($result) && $result>0 ) {
    	        $countInsert++;
    		}
        }
	    //$query = 'INSERT INTO pedidoproveedores(idProveedor, idPedido) VALUES (?,?)';
	    //$result = $this->insert($query, [$idAfiliado,$idPedido]);
	    if ($countInsert = count($idAfiliados)) {
	        return true;
		}else return false;
	}
	
	
	public function calculoEnvio($idDireccion,$detallePedido,$token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
		// Validar detalle en function private validarDetalle
		
		
		
		    //$this->response["message"] = $this->validarDetalle($detallePedido);   
		    
		    //return $this->getResponse();
		
		    
	    if(!$this->validarDetalle($detallePedido)){
	        $this->response["message"] = "Error al validar datos";
	        $this->response["token"] = "error data";
	        return $this->getResponse();
	    }
	    
	    
	    
	    $direccionDestino = json_decode(file_get_contents("https://api.aqupe.com/v1/usuarios/direccion/".$idDireccion),true);
	    $destino = urlencode($direccionDestino['data'][0]['coordenadas']);
	    
	    //return $direccionDestino;
	    
	    $listaAfiliados;
	    $detalle = json_decode($detallePedido,true);
	    $idAfiliados =[];
	    
	    $subtotal = 0;
        foreach($detalle as $id=>$val){
            $idAfiliados[] = $val['idAfiliado'];
            $subtotalUnitario = $val['cantidad']*$val['precioUnitario'];
            $subtotal += $subtotalUnitario;   
        }
        $idAfiliados = array_unique($idAfiliados);

	    $costo = 0;
	    $mensaje = '';
	    try {
		    foreach($idAfiliados as $id=>$val){
    	        $direccionOrigen = json_decode(file_get_contents("https://api.aqupe.com/v1/afiliado/direccion/".$val),true);
    			if ($direccionOrigen['error'] === true) throw new Exception("Error en direccion de afiliado:".$val);
    			$origen = urlencode($direccionOrigen['data'][0]['coordenadas']);
    	        $url = 'https://maps.googleapis.com/maps/api/distancematrix/json?destinations='.$destino.'&origins='.$origen.'&key=AIzaSyCb1ZcOVurhP3JrQCIz6_tcW_nxDonRGR8';
                $response =(json_decode(file_get_contents($url),true));
    			$distancia = ($response['rows'][0]['elements'][0]['distance']['value'].'<br>');
    			switch ($distancia) {
    				case $distancia<=3000:
    					$costo += (4.5);
    					break;
    				case $distancia<=4000:
    					$costo += (5.5);
    					break;
    				case $distancia<=5000:
    					$costo += (6.5);
    					break;
    				case $distancia<=6000:
    					$costo += (7.5);
    					break;
    				case $distancia<=7000:
    					$costo += (8.5);
    					break;
    				case $distancia<=8000:
    					$costo += (9.5);
    					break;
    				case $distancia<=9000:
    					$costo += (10.5);
    					break;
    				default:
    					$costo = 0;
    					$afiliado = json_decode(file_get_contents(constant("PATHAPI")."v1/public/getAfiliado/".$listaAfiliados[$i]),true);
    					if ($afiliado['error'] === false) {
    						$mensaje .= 'Afiliado fuera de alcance: '.$afiliado['data'][0]['nombreComercial'].$responseJ;
    					}else{
    					    $mensaje .= $key.'Afiliado fuera de alcance:'.$listaAfiliados[$i];
    					}
    			}
	        }
	        
	        if ($mensaje == '') {
	            $total = $costo + $subtotal;
	            $data = json_encode(['costo_envio'=>$costo,'idDireccion'=>$idDireccion,'detalle'=>$detallePedido,'subtotal'=>$subtotal,'total'=>$total,'date'=>date('Y-m-d')]);
	            $hash = md5($data);
	 
	            $this->response["error"] = false;
	            $this->response["message"] = "success";
			    $this->response["data"] = json_encode(['costo_envio'=>$costo,'detalle'=>$detallePedido,'subtotal'=>$subtotal,'total'=>$total,'hash'=>$hash]);
    		}else{
    		    $this->response["message"] = "$mensaje";
    		    $this->response["data"] = json_encode(['costo_envio'=>0]);//'[{"costo_envio":0}]';
    		}
    		return $this->getResponse(); 
    	} catch(Exception $e) {
			$this->response["message"] = $e->getMessage()."No se pudo calcular costo de envio, error en direccion";
			$this->response["data"] = json_encode(['costo_envio'=>null]);
    		return $this->getResponse();
    		//echo json_encode(['error'=>true,'message'=>'No se pudo calcular costo de envio, error en direccion','costo_envio'=>'']);
    	}

	}
	
	 private function validarDetalle($detalle){
	    $query = "SELECT p.`idProducto`, p.`titulo`, p.`codigo`, p.`descripcion`, p.`marca`, p.`modelo`, p.`img`, p.`precioUnitario`, pr.nombreComercial as afiliado,pr.idProveedor, p.`idCategoria`, sc.`subcategoria`, p.`tiempoPreparado`, p.`calificacion`,'' as hash FROM `productos` p INNER JOIN subcategorias sc on sc.idSubcategoria = p.idSubcategoria INNER JOIN proveedores pr on pr.idProveedor = p.idProveedor WHERE p.idProducto = ? LIMIT 1";
		
		$detallePedido = json_decode($detalle,true);
		//return count($detallePedido)
		$success = 0;
		//$res = [];
		foreach($detallePedido as $id=>$val){
		    
	        $result = $this->selectQuery($query,[$val['idProducto']]);
	        //return $result;
	        if (!$result) return false;
	        $subtotal = $val['cantidad'] * $result[0]['precioUnitario'];
	        $subtotal= number_format($subtotal,2,".","");
	        $val['subtotal']= number_format($val['subtotal'],2,".","");
	        
	        /*$res[] = strtoupper($val['descripcion']) ."===". strtoupper($result[0]['titulo']);
	        $res[] = number_format($val['precioUnitario'],2) ."==". number_format($result[0]['precioUnitario'],2);
	        $res[] = $val['idAfiliado'] ."===". $result[0]['idProveedor'];*/
	        //var_dump($val['subtotal']);
	        if (strtoupper($val['descripcion']) === strtoupper($result[0]['titulo']) && number_format($val['precioUnitario'],2) == number_format($result[0]['precioUnitario'],2) && $val['idAfiliado'] === $result[0]['idProveedor'] && number_format($val['subtotal'],2) == number_format($subtotal,2) ){
	            $success++;
	        }
	    }
	    if($success == count($detallePedido))
	        return true;
        else
            return false;
	}
	
	
	public function buscarPedido($pedido, $token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
	    $query = "SELECT p.idPedido, p.idUsuario, u.nombres, u.apellidos, u.numeroDocumento, u.celular, u.telefono, u.correoElectronico as email, p.idDireccion, d.nombre nombreDireccion, d.ubigeo, d.direccion, d.referencia, d.coordenadas, p.fechaPedido, p.hora,p.detalle, p.adicionales, p.montoPago, p.fechaEntrega, p.costoDelivery, p.idRepartidor, CONCAT(r.nombre, ' ', r.apellidos) nombreRepartidor, r.email emailRepartidor, r.telefono  telefonoRepartidor, r.telefono2 telefonoRepartidor2, p.descuento, p.estado idEstado, ep.estado, p.historial, p.idMedioPago, mp.medio_pago, p.descuento, p.fechaProveedor, p.fechaRepartidor, p.fechaConfirmacion, p.fechaRecepcion   FROM pedidos p
                INNER JOIN usuarios u ON u.idUsuario = p.idUsuario
                INNER JOIN direcciones d on d.idDireccion = p.idDireccion
                left JOIN repartidores r on r.idRepartidor = p.idRepartidor
                INNER JOIN estadoPedido ep on ep.idEstadoPedido = p.estado
                left JOIN medios_pago mp on mp.id_medio_pago = p.idMedioPago
                WHERE p.idPedido = ? LIMIT 1";
        $result = $this->selectQuery($query, [$pedido]);
		if (count($result)>0) {
			$this->response["error"] = false;
			$this->response["message"] = "Pedidos encontrado";
			$this->response["data"] = $result;
		}else $this->response["message"] = "No se encontro pedidos";
		return $this->getResponse();
	}
	
	    
	
	
	
	
	
	/**
	 *  implementado en APP
	 * 
	 */
	public function getEnProceso($token){
        /*$resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}*/
		$query = 'SELECT pe.idPedido, pe.fechaPedido, pe.hora, pe.montoPago,pe.historial,es.idEstadoPedido, es.estado, us.nombres, us.apellidos, us.celular, us.telefono, di.idDireccion, di.nombre,di.direccion, di.coordenadas, me.medio_pago,pe.detalle
                    FROM pedidos pe 
                    INNER JOIN estadoPedido es on pe.estado = es.idEstadoPedido AND es.idEstadoPedido > 0 AND es.idEstadoPedido < 9 
                    INNER JOIN usuarios us on us.idUsuario = pe.idUsuario 
                    INNER JOIN direcciones di on di.idDireccion = pe.idDireccion
                    INNER JOIN medios_pago me on me.id_medio_pago = pe.idMedioPago
                    WHERE us.idUsuario=? AND pe.fechaPedido = CURDATE() ORDER BY pe.idPedido DESC
		';
	    $result = $this->selectQuery($query,[1]);
	    if(is_array($result)){
	        foreach($result as $id=>$val){
	            
	            $result[$id]['detalle'] = json_decode($val['detalle'],true);
	        }
	        
	        $this->response["error"] = false;
	        $this->response["token"] = $resultToken['token'];
			$this->response["message"] = "Pedido en proceso";
			$this->response["data"] = $result;
	        //if(count($result)>0){
	            //$this->setResponse(false,$resultToken['token'],'Pedidos en proceso',$result);
	        /*}else{
	            $this->setResponse(false,$resultToken['token'],'Sin resultados',$result);
	        }*/
	    }else $this->response["message"] = "Error :".$result;
	    return $this->getResponse();
    }
    
    /**
	 *  implementado en APP
	 * 
	 */
	public function getEntregados($token){
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = 'SELECT pe.idPedido, pe.fechaPedido, pe.hora, pe.montoPago,pe.historial,es.idEstadoPedido,pe.estado idEstado, es.estado, us.nombres, us.apellidos, us.celular, us.telefono, di.idDireccion, di.nombre,di.direccion, di.coordenadas, me.medio_pago,pe.detalle
                    FROM pedidos pe 
                    INNER JOIN estadoPedido es on pe.estado = es.idEstadoPedido AND es.idEstadoPedido >= 10 
                    INNER JOIN usuarios us on us.idUsuario = pe.idUsuario 
                    INNER JOIN direcciones di on di.idDireccion = pe.idDireccion
                    INNER JOIN medios_pago me on me.id_medio_pago = pe.idMedioPago
                    WHERE us.idUsuario=? AND pe.fechaPedido > date_add(NOW(), INTERVAL -1 MONTH)  ORDER BY pe.idPedido DESC
		';
	    $result = $this->selectQuery($query,[$resultToken['data']['id']]);
	    if(is_array($result)){
	        foreach($result as $id=>$val){
	            $result[$id]['detalle'] = json_decode($val['detalle'],true);
	        }
	        
	        $this->response["error"] = false;
	        $this->response["token"] = $resultToken['token'];
			$this->response["message"] = "Pedido en proceso";
			$this->response["data"] = $result;
	        //if(count($result)>0){
	            //$this->setResponse(false,$resultToken['token'],'Pedidos en proceso',$result);
	        /*}else{
	            $this->setResponse(false,$resultToken['token'],'Sin resultados',$result);
	        }*/
	    }else $this->response["message"] = "Error :".$result;
	    return $this->getResponse();
    }
    
   
}



?>
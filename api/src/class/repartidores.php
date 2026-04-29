<?php 

//require_once "jwt.php";
/**
 * 
 */
class Repartidor extends PDOConnection{
	private $response = array("error"=>true,"token"=>'',"message"=>"No se pudo procesar la solicitud","data"=>"");
	private function getResponse(){
		return $this->response;
	}
	
	
	/**
	 *  funccion contacto
	 *      Registra informacion de formulari de contacto
	 *      [$data]  > array asocitivo con datos del formulario
	 *      return array con la respuesta
	 * 
	*/
	/*public function contacto($data){
	    
	    $query = 'INSERT INTO contacto(nombres, celular, email, asunto, mensaje, fecha) VALUES (?,?,?,?,?, NOW())';
        $result = $this->insert($query,
            [
                $data['nombres'],
                $data['celular'],
                $data['email'],
                $data['asunto'],
                $data['mensaje']
            ]);
        if (is_numeric($result) && $result>0){
            $this->response["error"] = false;
		    $this->response["message"] = "Contacto registrado";
        }else $this->response["message"] = "No se pudo registrar la informacion";
        return $this->getResponse();
	}
	
	public function getContacto($token){
	    /*$resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}*/
	    /*$query = "SELECT * FROM contacto";
        $result = $this->select($query);
        if (is_array($result) ) {
		    $this->response["token"] = $resultToken['token'];
			$this->response["error"] = false;
			$this->response["message"] = "Lista de solicitudes";
			$this->response["data"] = $result;
        }else $this->response["message"] = "Error al consultar";
		return $this->getResponse();
	}*/
	   
	

	public function nuevaSolicitud($data){
		$query = 'INSERT INTO repartidores_temp(numeroDoc, nombre, apellidos, email, telefono, telefono2, fechaRegistro) VALUES (?,?,?,?,?,?, NOW())';
        $resultRepartidor = $this->insert($query,[$data['numeroDocumento'],$data['nombres'],$data['apellidos'],$data['email'],$data['celular'],$data['telefono']]);
        
        $query = 'INSERT INTO licencias_temp(licencia, categoria) VALUES (?,?)';
        $resultLicencia = $this->insert($query,[$data['licencia'],'']);
        
        if (is_numeric($resultRepartidor) && $resultRepartidor>0 && is_numeric($resultLicencia) && $resultLicencia>0){
            $query = 'INSERT INTO vehiculos_temp(matricula, tipoVehiculo, marca, modelo, año, color, idRepartidor, idLicencia) VALUES (?,?,?,?,?,?,?,?)';
            $result = $this->insert($query,[$data['matricula'],$data['tipoVehiculo'],$data['marca'],$data['modelo'],$data['anio'],$data['color'],$resultRepartidor,$resultLicencia]);
            if (is_numeric($result) && $result>0){
                $this->response["error"] = false;
			    $this->response["message"] = "Solicitud registrada";
			    $this->response["data"] = array("id"=>$resultRepartidor, 'usuario'=>$data["email"], 'telefono'=>$data["celular"].'-'.$data["telefono"]);
            }else $this->response["message"] = "No se pudo registrar la solicutud, Vehiculo no registrado";
        }else $this->response["message"] = "No se pudo registrar la solicutud, licencia";
        return $this->getResponse();
	}
	

	public function getSolicitudes($token){
	    /*$resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}*/
		
		$query = "SELECT r.idRepartidor, r.numeroDoc, r.nombre, r.apellidos, r.email, r.telefono, r.telefono2, r.valoracion, r.fechaRegistro, '' as vehiculos FROM repartidores_temp r WHERE ISNULL(r.estado) ";
        $result = $this->select($query);
        if (is_array($result) ) {
		    //$vehiculos = [];
		    foreach($result as $id=>$val ){
		        $vehiculos = $this->vehiculosTemp($val['idRepartidor']);
		        $result[$id]["vehiculos"] = $vehiculos;
		    }
		    
		    
			$this->response["error"] = false;
			$this->response["message"] = "Lista de solicitudes";
			$this->response["data"] = $result;
			
        }else $this->response["message"] = "Error al consultar";
		return $this->getResponse();
	}
	
	private function vehiculosTemp($idrepartidor){
	    $query = "SELECT vt.*, lt.licencia, lt.categoria
            FROM vehiculos_temp vt 
            LEFT JOIN licencias_temp lt ON lt.idLicencia = vt.idLicencia
            WHERE vt.idRepartidor = ?";
        $result = $this->selectQuery($query,[$idrepartidor]);
        
            return $result;
        
	}
	
	public function denegarSolicitud($data, $token){
	    /*$resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}*/
		
        if ($result===true ) {
			$this->response["error"] = false;
			$this->response["message"] = "Solicitud denegada";
        }else $this->response["message"] = "No se pudo cambiar el estado";
		return $this->getResponse();
		
	}
	
	
	function confirmarSolicitud($data,$token){
		$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();	
		} $this->response["token"] = $resultToken['token'];
		
		$query = "SELECT u.idUsuario, u.correoElectronico, u.numeroDocumento FROM usuarios u WHERE u.numeroDocumento = (SELECT r.numeroDoc FROM repartidores_temp r WHERE r.numeroDoc = ? LIMIT 1) AND u.correoElectronico  =  (SELECT r.email FROM repartidores_temp r WHERE r.email = ? LIMIT 1)  LIMIT 1 ";
		$resSelect = $this->selectQuery($query,[$data["numeroDoc"],$data["email"]]);
		if(is_array($resSelect) && count($resSelect)>0){
		    $sql = "INSERT INTO repartidores (numeroDoc, nombre, apellidos, email, telefono, telefono2, estado, idUsuario, fechaRegistro) SELECT numeroDoc, nombre, apellidos, email, telefono, telefono2, 1, ".$resSelect[0]["idUsuario"].", NOW() FROM repartidores_temp WHERE  numeroDoc = ? AND email=?";
		    $result = $this->insert($sql,[$data["numeroDoc"],$data["email"]]);
		    if (is_numeric($result) && $result>0){
		        
		        $query = "UPDATE repartidores_temp  SET estado = '1' WHERE numeroDoc = ? ";
                $result = $this->update($query,[$data["numeroDoc"]]);
		        $this->response["error"] = false;
			    $this->response["message"] = "Solicitud aceptada";
			    
		    }else $this->response["message"] = "Error al aceptar afiliado." . $sql;
		    return $this->getResponse();
		}else{
		    $this->response["message"] = "Solicitud denegada";
		    //$this->setResponse(true,$resultToken['token'],'Error al registrar el repartidor, verificar datos');
		}
		return $this->getResponse();
	}
	
	
	
	
	
	
	
	public function getRepartidores($token){
	    /*$resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}*/
		
		$query = "SELECT r.idRepartidor id, CONCAT(r.nombre, ' ', r.apellidos) nombres, r.numeroDoc, r.telefono, r.telefono2, r.imagenPerfil as foto, r.fechaRegistro, r.fechaRegularizado, r.estado, r.valoracion, r.historial FROM repartidores r ";
        $result = $this->select($query);
        if (is_array($result) ) {
		    //$this->response["token"] = $resultToken['token'];
			$this->response["error"] = false;
			$this->response["message"] = "Lista de repartidores";
			$this->response["data"] = $result;
        }else $this->response["message"] = "Error al consultar";
		return $this->getResponse();
	}
	
	
	public function updateState($data,$token){
	    /*$resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		*/
		
		$query="";
		if ($data["estado"]==1){    $query = "UPDATE repartidores SET estado = 1 WHERE idRepartidor = ? ";
		}elseif ($data["estado"]==0) $query = "UPDATE repartidores SET estado = 0 WHERE idRepartidor = ? ";
		
        $result = $this->update($query,[$data["idRepartidor"]]);
        if ($result===true ) {
		    
			$this->response["error"] = false;
			$this->response["message"] = "Estado cambiado";
			//$this->response["data"] = $result;
        }else $this->response["message"] = "No se pudo cambiar el estado";
		return $this->getResponse();
	}
	
	
	public function updateFechaPago($data,$token){
	    /*$resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		*/
		

		$query = "UPDATE repartidores SET fechaRegularizado = ? WHERE idRepartidor = ? ";
		
        $result = $this->update($query,[$data["fecha"],$data["idRepartidor"]]);
        if ($result===true ) {
		    
			$this->response["error"] = false;
			$this->response["message"] = "Pago regularizado hasta ".$data["fecha"];
			//$this->response["data"] = $result;
        }else $this->response["message"] = "No se pudo actualizar el pago";
		return $this->getResponse();
	}
	
	
	
	public function uploadImage($reqData,$token){
	    /*$resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		*/
		
		$path = "/home/aqupecom/public_html/data/image/repartidor/";
	    $imagen64 = explode(',',$reqData['file']);
        $data = $imagen64[1];
        $data = str_replace(' ', '+', $data);
        $data = base64_decode($data);
        $file = $path.$reqData["nombre"];
        $success = file_put_contents($file, $data);
		
		
		
		$query = "UPDATE repartidores SET imagenPerfil = ? WHERE idRepartidor = ? ";
		
		
        $result = $this->update($query,[$reqData["nombre"],$reqData["idRepartidor"]]);
        if ($result===true ) {
            
			$this->response["error"] = false;
			$this->response["message"] = "Se cargo la imagen correctamente";
			$this->response["data"] = $success;
			
			//$this->response["data"] = $result;
        }else{
            $this->response["message"] = "No se pudo cargar la imagen";
            $this->response["data"] = $reqData['file'];
        } 
		return $this->getResponse();
	}
	
	
	
	
	
	/**
	 * tiempo de  validez 5 min
	 */
	
	public function login($usuario, $pass){
	    $keyEas = $this->getEas();
	    $query = "SELECT r.email,r.idRepartidor, r.nombre, r.apellidos, r.email, r.telefono, r.telefono2 FROM repartidores r INNER JOIN usuarios us on us.idUsuario = r.idUsuario AND CAST(AES_DECRYPT(us.password, ?) AS CHAR) = ? WHERE r.estado = 1 AND r.email = ? LIMIT 1";
		$result = $this->selectQuery($query,[$keyEas, sha1($pass), $usuario]);
		if (is_array($result) && count($result)>0) {
		    $id = Auth::encript($result[0]["idRepartidor"]);
	    	$tokenData = array('id' => $id,
					'repartidor' => $result[0]["email"],
					'server' => $dataLogin["server"]);
		    $token = Auth::SignIn($tokenData,1800);
			$this->response["error"] = false;
			$this->response["token"] = $token;
			$this->response["message"] = "logged";
			$this->response["data"] = $result;
		}else $this->response["message"] = "Error, usuario o contrasena incorrecta";
		return $this->getResponse();
	}
	
	public function updateToken($token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$this->response["token"] = $resultToken['token'];
        $this->response["error"] = false;
	    $this->response["message"] = "token actualizado";
	    return $this->getResponse();
	}
	
	
	
	public function loginPos($data, $token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
	    $query = "UPDATE repartidores SET tokenFCM = ? WHERE idRepartidor = ?;";
		$result = $this->update($query,[$data["token"], $resultToken['data']['id'] ]);
		
		
		$query = "INSERT INTO repartidoresSesiones(idRepartidor, obs, platform, versionOs) VALUES (?,?,?,?)";
		$result2 = $this->insert($query,[$resultToken['data']['id'],$data["observaciones"],$data["plataforma"],$data["os"]]);
		
		
		
		if ($result===true) {
		    $this->response["token"] = $resultToken['token'];
            $this->response["error"] = false;
		    $this->response["message"] = "Completado";
		}else $this->response["message"] = $result;
		return $this->getResponse();
	}
	
	
	
	
	// validar hash
	//validar token
	public function asignarPedido($data,$token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}else $this->response["token"] = $resultToken['token'];
		
        $historial = "historial";// PHP_EOL.'Repartidor asignado|'.$resultToken['data']['id'].'|'.date('Y-m-d H:m:s');
        $query = "UPDATE pedidos SET idRepartidor = ? , historial = CONCAT(historial, ?), fechaRepartidor= NOW() WHERE estado BETWEEN 2 AND 6 AND  idPedido = ? AND (idRepartidor IS NULL OR idRepartidor = '')";
        $result = "";
        if(isset($data['idRepartidor']) && $data['idRepartidor'] ==""){
            $result = $this->update($query,[$data['idRepartidor'], $historial, $data['pedido']]);//$data['idRepartidor'],$data['tokenNotificacion'],$historial,$data['pedido']    
        }else{
            $result = $this->update($query,[$resultToken['data']['id'], $historial, $data['pedido']]);//$data['idRepartidor'],$data['tokenNotificacion'],$historial,$data['pedido']    
        }
        
        if ($result){
            
            $this->response["error"] = false;
		    $this->response["message"] = "Repartidor asignado, actualizado";
		    $this->response["data"] = array("pedido"=>$data['pedido'], 'idRepartidor'=>$data['idRepartidor']);
        }else $this->response["message"] = "Error al asignar repartidor:" .$resultToken['data']['id']."|".$data['pedido']."|".$data['idRepartidor'];
        return $this->getResponse();
	}
	
	
	/**
	 *  RECEPCION DE PEDIDO EN AFILIADO
	 * Solo debe erpmitir recepcionar pedido si afiliado tiene el pedido como aceptado en estado 4, 5 o 6
	 * 
	 * */
	public function recepcionPedido($data,$token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
        
        $query = "UPDATE pedidoproveedores SET recibido=now() WHERE idPedido = ? AND idProveedor = ? ";
        $result = $this->update($query,[$data['pedido'],$data['afiliado']]);
        if ($result===true){
            
            $querySelect = "SELECT * FROM pedidoproveedores WHERE idPedido = ? AND (ISNULL(recibido) OR recibido = '') limit 10";
		    $resultSelect = $this->selectQuery($querySelect, [$data['pedido']]);
		    if (is_array($resultSelect) && count($resultSelect)==0) {
        	    $query = "UPDATE `pedidos` SET fechaRecepcion = NOW(), estado = 7 WHERE idPedido = ?";
        	    $result = $this->update($query, [$data['pedido']]);   
        	    if($result){
        	        $this->response["error"] = false;
        		    $this->response["message"] = "la recepcion del pedido fue exitosa";
        		    $this->response["data"] = array("pedido"=>$data['pedido'], 'idRepartidor'=>$data['idRepartidor']);
        	    }else{
        	        $query = "UPDATE `pedidos` SET estado = 7 WHERE idPedido = ?";
        	        $result = $this->update($query, [$data['pedido']]);
        	        /**
        	         *              REGISTRAR INCIDENDIA
        	         */
        	    }
		    }
            
        }else $this->response["message"] = "Error al actualizar recepcion de pedido, intenter nuevamente" ;
        return $this->getResponse();
	}
	
	
	
	
	
	
	
	public function getEnProceso($token){
	    
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}//else return $resultToken;
        $query = "SELECT pe.idPedido as pedido, pe.fechaPedido, pe.hora, pe.estado, IF(pe.idMedioPago = 1, pe.montoPago, '') aPagar, pe.detalle, us.nombres, us.celular, us.telefono, di.nombre, di.direccion, di.referencia, di.coordenadas, '' AS direccionesAfiliado
                    FROM repartidores re
                    INNER JOIN pedidos pe on pe.idRepartidor = re.idRepartidor
                    INNER JOIN usuarios us ON us.idUsuario = pe.idUsuario
                    INNER JOIN direcciones di ON di.idDireccion = pe.idDireccion
                    WHERE re.idRepartidor = :idRepartidor AND (pe.estado>=2 AND pe.estado<=8) order by pe.idPedido desc";
        $result = $this->selectQuery($query,[":idRepartidor"=>$resultToken['data']['id']]);
        if (is_array($result) && count($result)>=0) {
            for($ii=0;$ii<count($result);$ii++){
		        //$result[$ii]['aPagar'] = number_format($result[$ii]['aPagar'],2);
		        $result[$ii]['direccionesAfiliado'] = $this->afiliados($result[$ii]['detalle'],$result[$ii]['pedido']);
		        //$result[$ii]['hash'] = password_hash($result[$ii]['idPedido']."|".$result[$ii]['fechaPedido']."|".$result[$ii]['montoPago'], PASSWORD_DEFAULT); //idpedido|fechapedido|montoPago
		    }
            $this->response["token"] = $resultToken['token'];
            $this->response["error"] = false;
		    $this->response["message"] = "Pedidos repartidor";
		    $this->response["data"] = $result;
        }else $this->response["message"] = "Error al retornar datos";
        return $this->getResponse();
	}
	
	
	/***
	 *  V2.0
	 * LISTA DE PEDIDOS EN ESPERA Y EN PROCESO DEL REPARTIDOR
	 *  por actualizar codigo de entrega
	 * 
	 */
	 public function orders($token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
        $query = "SELECT p.idPedido, p.montoPago,p.detalle,p.descuento,p.fechaPedido,p.idRepartidor as repartidor, p.hora,p.idDireccion, '' as direccionEntrega, '' as afiliados, me.medio_pago,p.estado, us.nombres, us.celular, us.telefono, p.codigo_entrega 
                FROM pedidos p 
                INNER JOIN usuarios us ON us.idUsuario = p.idUsuario 
                INNER JOIN medios_pago me on me.id_medio_pago = p.idMedioPago 
                WHERE p.fechaPedido = CURDATE() AND (ISNULL(p.fechaRepartidor) OR p.idRepartidor = ?) AND p.estado BETWEEN 2 AND 7 ORDER BY p.idPedido ";
        $result = $this->selectQuery($query,[$resultToken['data']['id']]);
        if (is_array($result) && count($result)>=0) {
            for($ii=0;$ii<count($result);$ii++){
		        $result[$ii]['direccionEntrega'] = $this->getDireccion($result[$ii]['idDireccion'],'');
		        $result[$ii]['afiliados'] = $this->afiliados($result[$ii]['detalle'],'');
		    }
            $this->response["token"] = $resultToken['token'];
            $this->response["error"] = false;
		    $this->response["message"] = "Pedidos en espera y procesendo";
		    $this->response["data"] = $result;
        }else $this->response["message"] = "Error al retornar datos";
        return $this->getResponse();
	}
	
	
	
	
	/***
	 * 
	 * 
	 * 
	 * 
	 * */
	public function en_espera($data, $token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
		$cpp = 6;
		$pagina= 0;
		if (isset($data["pagina"]) && is_numeric($data["pagina"])) $pagina = $data["pagina"];
		$limit = (($pagina) * 6)-6;
	    //consulta 1
	    /*$query = "SELECT p.idPedido, p.montoPago,p.detalle,p.descuento, p.costoDelivery,p.fechaPedido, p.hora,p.idDireccion,'' as hash, '' as direccionEntrega, '' as afiliados, me.medio_pago,p.estado
            FROM pedidos p
            INNER JOIN medios_pago me on me.id_medio_pago = p.idMedioPago
            WHERE p.estado = 2  AND p.fechaPedido = CURDATE() AND (p.idRepartidor = '' OR ISNULL(p.idRepartidor))";*/
        
        $queryPag = "SELECT COUNT(p.idPedido) as cantidadPedidos
            FROM pedidos p
            WHERE  p.fechaPedido = CURDATE() AND ISNULL(p.fechaRepartidor)";
        $resultPag = $this->select($queryPag);
        
        //$cantidadPaginas = $resultPag[0]["cantidadPedidos"]
        $cantidad = 0;//number_format($resultPag[0]["cantidadPedidos"]/6,0);
        //$cantidad2 = number_format($resultPag[0]["cantidadPedidos"]/6,5);
        //$residuo = fmod($resultPag[0]["cantidadPedidos"],6);
      
        if($resultPag[0]["cantidadPedidos"]>6){
            $residuo = fmod($resultPag[0]["cantidadPedidos"],6);
            if($residuo == 0)
                $cantidad = ($resultPag[0]["cantidadPedidos"]/6);
            else{
                $div = ($resultPag[0]["cantidadPedidos"]-$residuo)/6;
                $cantidad = $div + 1;
                
            }
                $cantidad = round($resultPag[0]["cantidadPedidos"]/6)+1;
        }else{
            $cantidad = 1;
        }
        $responseMsg = $pagina."-".$cantidad;
        
        $query = "SELECT p.idPedido, p.montoPago,p.detalle,p.descuento, p.costoDelivery,p.fechaPedido, p.hora,p.idDireccion, '' as direccionEntrega, '' as afiliados, me.medio_pago,p.estado
            FROM pedidos p
            INNER JOIN medios_pago me on me.id_medio_pago = p.idMedioPago
            WHERE  p.fechaPedido = CURDATE() AND ISNULL(p.fechaRepartidor) ORDER BY p.idPedido LIMIT ?,?";
		$result = $this->selectQuery($query,[$limit,$cpp]);
		if (is_array($result) && count($result)>=0) {
		    for($ii=0;$ii<count($result);$ii++){
		        $result[$ii]['direccionEntrega'] = $this->getDireccion($result[$ii]['idDireccion'],'');
		        $result[$ii]['afiliados'] = $this->afiliados($result[$ii]['detalle'],'');
		    }
		    
			$this->response["error"] = false;
			$this->response["message"] = $responseMsg;
			$this->response["data"] = $result;
		}else $this->response["message"] = "No se encontraron pedidos" .$limit;
		return $this->getResponse();
	}
	
	
	
	/**
	 * -------------------------------------------------------------------------
	 * -------------------------------------------------------------------------
	 * 
	 * 
	 * 
	 * 
	 */
	///Pnediente por regostrar si cobro cospto de pedido en caso es contraentrega
	public function entregaPedido($data, $token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
	    $query = "UPDATE pedidos SET fechaEntrega=?, estado=? WHERE idPedido=?";
	    $now = date("Y-m-d H:i:s");
		$result = $this->update($query,[$now, '20',$data['pedido']]);
        if ($result===true){
			$this->response["token"] = $resultToken['token'];
			$this->response["error"] = false;
			$this->response["message"] = "Pedido entregado";
		}else $this->response["message"] = "No se encontro pedido";
		return $this->getResponse();
	}
	
	
	
	public function pedidosEntregados($token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}//$resultToken['data']['id']
		$query = "SELECT p.idPedido as pedido, p.fechaPedido, p.hora, p.fechaEntrega, p.fechaPago,p.idMedioPago, mp.medio_pago, ROUND(p.costoDelivery-(p.costoDelivery / 12),1)  as delivery
            FROM pedidos p
            INNER JOIN medios_pago mp on mp.id_medio_pago = p.idMedioPago
            WHERE p.fechaPedido >= CURRENT_DATE - INTERVAL 1 month AND p.estado >= 20 AND p.estado <=22  AND p.estado <=22 AND p.idRepartidor = ? ";
        $result = $this->selectQuery($query,[$resultToken['data']['id']]);
        if (is_array($result) ) {
		    $this->response["token"] = $resultToken['token'];
			$this->response["error"] = false;
			$this->response["message"] = "Lista de pedidos entregados";
			$this->response["data"] = $result;
        }else $this->response["message"] = "Error al consultar";
		return $this->getResponse();
	}
	
	
	public function resumen($token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}//$resultToken['data']['id']
		
        
        
        $queryCantidad = "SELECT COUNT(*) as cantidad FROM pedidos WHERE idRepartidor = ? AND estado >= 20 AND estado <= 22";
        $resultCantidad = $this->selectQuery($queryCantidad,[$resultToken['data']['id']]);
        
        $queryRegularizacion = "SELECT CAST(fechaRegularizado as Date) as 'fechaRegularizado' FROM repartidores WHERE idRepartidor = ?";
        
        $resultReg = $this->selectQuery($queryRegularizacion,[$resultToken['data']['id']]);
        $fechaRegularizado = date("d-m Y", strtotime($resultReg[0]['fechaRegularizado']));
        
        $queryPorRegularizar = "SELECT COUNT(p.idPedido ) as porRegularizar FROM pedidos p INNER JOIN repartidores r on r.idRepartidor = p.idRepartidor AND r.idRepartidor = ? WHERE p.fechaPedido > r.fechaRegularizado";
        $resultPorReg = $this->selectQuery($queryPorRegularizar,[$resultToken['data']['id']]);
        if (is_array($resultPorReg) ) {
            $data = ['pedidoAtendidos'=>$resultCantidad[0]["cantidad"], 'fechaRegularizacion'=>$fechaRegularizado,'porRegularizar'=>$resultPorReg[0]['porRegularizar']];
		    $this->response["token"] = $resultToken['token'];
			$this->response["error"] = false;
			$this->response["message"] = "Resumen";
			$this->response["data"] = $data;
        }else $this->response["message"] = "Error al consultar";
		return $this->getResponse();
	}

	
	
	public function vehiculos($token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}//$resultToken['data']['id']
		$query = "SELECT v.*,li.licencia , '' AS estado
            FROM vehiculos v 
            INNER JOIN licencias li ON li.idLicencia = v.idLicencia
            WHERE v.idRepartidor = ?
            UNION
            SELECT vt.*, lt.licencia, 'pendiente' AS estado
            FROM vehiculos_temp vt 
            INNER JOIN licencias_temp lt ON lt.idLicencia = vt.idLicencia
            WHERE vt.idRepartidor = ?";
        $result = $this->selectQuery($query,[$resultToken['data']['id'],$resultToken['data']['id']]);
        if (is_array($result) ) {
		    $this->response["token"] = $resultToken['token'];
			$this->response["error"] = false;
			$this->response["message"] = "Lista de vehiculos";
			$this->response["data"] = $result;
        }else $this->response["message"] = "Error al consultar";
		return $this->getResponse();
	}
	
	public function registrarVehiculo($data, $token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		
	    $query = 'INSERT INTO licencias_temp(licencia, categoria) VALUES (?,?)';
        $resultLicencia = $this->insert($query,[$data['licencia'],'']);
        if (is_numeric($resultLicencia) && $resultLicencia>0){
            $query = 'INSERT INTO vehiculos_temp(matricula, tipoVehiculo, marca, modelo, año, color, idRepartidor, idLicencia) VALUES (?,?,?,?,?,?,?,?)';
            $result = $this->insert($query,[$data['matricula'],$data['tipoVehiculo'],$data['marca'],$data['modelo'],$data['anio'],$data['color'],$resultToken['data']['id'],$resultLicencia]);
            if (is_numeric($result) && $result>0){
                $this->response["error"] = false;
                $this->response["token"] = $resultToken['token'];
			    $this->response["message"] = "Vehiculo registrado";
            }else $this->response["message"] = "Vehiculo no registrado";
        }else $this->response["message"] = "No se pudo registrar la solicutud, licencia";
        return $this->getResponse();
	}
	
	
	
	public function setTelefono($data, $token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		
		if($data["telefono"]=="" || strlen($data["telefono"]) < 9 || strlen($data["telefono"]) >= 12){
		    $this->response["message"] = "Debe contener un numero valido";
			return $this->getResponse();
		}
		$query = "UPDATE repartidores SET telefono=?,telefono2=? WHERE idRepartidor = ?";
		$result;
		if(isset($data["idRepartidor"]) && is_numeric($data["idRepartidor"])){
		    $result = $this->update($query,[$data["telefono"],$data['telefono2'],$data["idRepartidor"]]);
		}else 
		    $result = $this->update($query,[$data["telefono"],$data['telefono2'],$resultToken['data']['id']]);
		
	    
		
        if ($result){
			$this->response["token"] = $resultToken['token'];
			$this->response["error"] = false;
			$this->response["message"] = "Telefonos actualizados";
		}else $this->response["message"] =  [$data["telefono"],$data['telefono2'],$resultToken['data']['id']];
		return $this->getResponse();
	}
	
	
	
	
	/*public function asignarRepartidor($data, $token){
	    
	    $query = "UPDATE `pedidos` SET idRepartidor= ?, fechaRepartidor = NOW() WHERE idPedido = ? ";
		$result = $this->update($query,[$data["idRepartidor"],$data["pedido"]]);
        if ($result===true){
			$this->response["token"] = $resultToken['token'];
			$this->response["error"] = false;
			$this->response["message"] = "Telefonos actualizados";
		}else $this->response["message"] = "No se pudo actualizar";
		return $this->getResponse();
		
	    
	}*/
	
	private function getDireccion($idDireccion,$afiliado){
	    $data =[];
	    $query='';
	    if($afiliado ==''){
	        $query = "SELECT idDireccion, direccion, coordenadas, ubigeo FROM direcciones WHERE idDireccion = ?";  
	        $data = [$idDireccion];
	    }else{
	        $query = 'SELECT di.idDireccion, di.direccion, di.coordenadas, di.ubigeo FROM direcciones di INNER JOIN proveedores pr on pr.idDireccion = di.idDireccion AND pr.idProveedor = ?';  
	        $data = [$afiliado];
	    }
		$result = $this->selectQuery($query,$data);
		if (is_array($result) && count($result)>0) {
			return $result;
		}else return '---------';
		//return $this->getResponse();
	}
	
	private function afiliados($detallePedido, $pedido = ""){
	    $detalle = json_decode($detallePedido,true);
	    $idAfiliados =[];
	    $Nombreafiliados = [];
        foreach($detalle as $id=>$val){
            $idAfiliados[] = $val['idAfiliado'];
            $Nombreafiliados[] = $val['afiliado'];
        }
        $idAfiliados = array_unique($idAfiliados);
        
        
        $afiliados = [];
        for($i=0;$i<count($idAfiliados);$i++){
            $direccion = $this->getDireccion('',$idAfiliados[$i]);
            $detalleAfi=[];
            foreach($detalle as $id=>$val){
                //{"idProducto":"12","descripcion":"Producto","cantidad":2,"precioUnitario":"12","subtotal":"24.00",
                if($idAfiliados[$i] == $val['idAfiliado']) $detalleAfi[]=['idProducto'=>$val['idProducto'],'producto'=>$val['descripcion'],'cantidad'=>$val['cantidad']];
                
            }
            
            if(strlen($pedido)>0){
                $fechaRecepcion = $this->recepcionRepartidor($pedido,$idAfiliados[$i]);
                $afiliados[] = ['idAfiliado'=>$idAfiliados[$i],'afiliado'=>$Nombreafiliados[$i],'fechaRecepcion'=>$fechaRecepcion[0]['recibido'],'direccion'=>$direccion,'detalle'=>$detalleAfi];
            } else $afiliados[] = ['idAfiliado'=>$idAfiliados[$i],'afiliado'=>$Nombreafiliados[$i],'direccion'=>$direccion,'detalle'=>$detalleAfi];
            
            
        }
        
        return $afiliados;
	}
	private function recepcionRepartidor($pedido, $idProveedor){
	    $data =[];
        $query = "SELECT pp.recibido FROM pedidoproveedores pp WHERE idPedido = ? AND idProveedor = ?";  
		$result = $this->selectQuery($query,[$pedido,$idProveedor]);
		if (is_array($result) && count($result)>0) {
			return $result;
		}else return false;
	}
	
	
	
	
	
}
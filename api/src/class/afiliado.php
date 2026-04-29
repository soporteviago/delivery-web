<?php 

/**
 * 
 */
class Afiliado extends PDOConnection{
	private $response = array("error"=>true,"token"=>'',"message"=>"No se pudo procesar la solicitud","data"=>"");
	private function getResponse(){
		return $this->response;
	}
	
	public function principales() {
	    $sql  = "SELECT principales FROM adicionales";
	   
	    $result = $this->select($sql);
		if(!$result) $this->response["message"] = "Error en db";
		else{
	    	if (count($result)>0) {
				$this->response["data"] = json_decode($result[0]['principales'],true);
				$this->response["error"] = false;
				$this->response["message"] = "Principales afiliados";
			}else $this->response["message"] = "Sin resultados";
		}
		return $this->getResponse();
	}
	
	public function setPrincipales($data,$token) {
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
	    $query = "UPDATE `adicionales` SET `principales` = ? WHERE `adicionales`.`id` = 1;";
		$data = [$data["data"]];
		$result = $this->update($query, $data);
		if ($result===true) {
		    $this->response["token"] = $resultToken['token'];
            $this->response["error"] = false;
		    $this->response["message"] = "Lista actualizada";
		}else $this->response["message"] = "Error al actualizar";
		return $this->getResponse();
	}
	
	
	
	public function nuevaSolicitud($afiliado){
        
		
		
		$sql = 'INSERT INTO proveedores_temp(razonSocial, ruc, nombreComercial,email, idCategoria, img, fondo, data, telefono,fechaRegistro) VALUES (?,?,?,?,?,?,?,?,?,?)';

		//return $sql;
		$afiliado["razonSocial"] = trim(strtoupper($afiliado["razonSocial"]));
		$afiliado["nombreComercial"] = trim(strtoupper($afiliado["nombreComercial"]));
		$afiliado["email"] = trim(strtolower($afiliado["email"]));
		$fechaRegistro = date("Y-m-d H:i:s");
		
		
		
		$jsonData = json_encode(array('usuario'=>$afiliado["email"],'nombres'=>$afiliado["nombresApellidos"],'contacto'=>$afiliado["contacto"],'direccion'=>$afiliado["direccion"],'referencias'=>$afiliado["referencias"],'ubigeo'=>$ubigeo),JSON_PRETTY_PRINT);
		$data = [$afiliado["razonSocial"],$afiliado["ruc"],$afiliado["nombreComercial"],$afiliado["email"],$afiliado["categoria"],$afiliado["logo"],$afiliado["banner"],$jsonData,$afiliado["telefono"],$fechaRegistro];


		$result = $this->insert($sql,$data);
		if (is_numeric($result) && $result>0 ) {
		    $ubigeo = $afiliado["departamento"].$afiliado["provincia"].$afiliado["distrito"];
		    $idDireccion = $this->setDireccion($afiliado["nombreComercial"],$ubigeo,$afiliado["direccion"],$afiliado["referencias"]);
		    if (!$idDireccion) $this->response["message"] = "Direccion no registrada";
		    else{
		        $resUpdate = $this->update('UPDATE proveedores_temp SET idDireccion = ? WHERE idProveedor = ?',[$idDireccion,$result]);    
		        $this->response["error"] = false;
		        if($resUpdate){
		            
			        $this->response["message"] = "Solicitud registrada";
			        $this->response["data"] = array("id"=>$result, 'usuario'=>$afiliado["email"]);
		        }else{
		            $this->response["message"] = "Solicitud registrada, no se actualizo direccion";
			        $this->response["data"] = array("id"=>$result, 'usuario'=>$afiliado["email"]);
		        }
		    }
		}else $this->response["message"] = "No se pudo registrar solicitud".$result;
		return $this->getResponse(); //json_encode($this->getResponse(),JSON_PRETTY_PRINT);
	}
	private function setDireccion($nombre, $ubigeo,$direccion, $referencia){
	    $query = "INSERT INTO direcciones(nombre, ubigeo, direccion, referencia) VALUES (?,?,?,?)";
		//$data = [':idProveedor'=>$id];
		$result = $this->insert($query, [$nombre, $ubigeo, $direccion, $referencia]);
		if (is_numeric($result) && $result>0 ) {
		    return $result;
			/*$this->response["error"] = false;
			$this->response["message"] = "Solicitud registrada";
			$this->response["data"] = array("id"=>$result, 'usuario'=>$afiliado["email"]);*/
		}else $this->response["message"] = "Error, No se pudo registrar ".$idDireccion;
		return false;
		//return $this->getResponse();
	}
	
	
	public function getAfiliadoDireccion($idAfiliado){
	    $query = "SELECT di.idDireccion,di.nombre,di.ubigeo,di.direccion,di.referencia,di.coordenadas FROM proveedores pr INNER JOIN direcciones di on di.idDireccion = pr.idDireccion WHERE pr.idProveedor = ? limit 1";
		$result = $this->selectQuery($query, [$idAfiliado]);
		if(!$result) $this->response["message"] = "Error en ejecucion de consulta";
		else{
	    	if (count($result)>0) {
				$this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = "direccion de afiliado";
			}else $this->response["message"] = "Sin resultados";
		}	
		return $this->getResponse();
	}
	
	function getAfiliado($id){
		//$query = "SELECT p.`idProveedor`, p.`nombreComercial`, p.`horarioApertura`, p.`horarioCierre`, ca.categoria, p.`estado`, p.`calificacion`, p.`img`, p.fondo FROM `proveedores` p INNER JOIN categorias ca on ca.idCategoria = p.idCategoria WHERE idProveedor = :idProveedor LIMIT 1";
		$query = "SELECT p.`idProveedor`, p.`nombreComercial`, p.`horarioApertura`, p.`horarioCierre`, ca.categoria, p.`estado`, p.`calificacion`, p.`img`, p.fondo, di.direccion, di.coordenadas FROM `proveedores` p 
INNER JOIN direcciones di ON di.idDireccion = p.idDireccion
INNER JOIN categorias ca on ca.idCategoria = p.idCategoria 
WHERE idProveedor = :idProveedor LIMIT 1";
		$data = [':idProveedor'=>$id];
		$result = $this->selectQuery($query, $data);
		if(!$result) $this->response["message"] = "Error";
		else{
	    	if (count($result)>0) {
	    		$result[0]["listaItems"] = $this->getItemsXAfiliafo($id);
				$this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = "Detalle de afiliado";
			}else $this->response["message"] = "No se encontro afiliado";
		}
		return $this->getResponse();
	}
    public function login($data){
        $keyEas = $this->getEas();
		$query = "SELECT p.idProveedor as idAfiliado, p.razonSocial, p.ruc, p.nombreComercial, p.horarioApertura, p.horarioCierre, p.telefono, p.telefono2, p.idCategoria, p.calificacion,p.idDireccion,'' as direccion, p.numeroCuenta, p.banco, p.img, p.fondo, ca.categoria,us.correoElectronico as email
            FROM proveedoresUsuarios pu 
            INNER JOIN proveedores p on p.idProveedor = pu.idProveedor 
            INNER JOIN usuarios us on us.idUsuario = pu.idUsuario INNER JOIN categorias ca on ca.idCategoria= p.idCategoria 
            WHERE p.ruc = ? AND CAST(AES_DECRYPT(us.password, ?) AS CHAR) = ? AND us.correoElectronico = ? AND (p.estado is null or p.estado = 1) AND us.idTipoUsuario = 2  LIMIT 1";
		$data = [$data["ruc"],$keyEas,sha1($data["password"]),$data["email"]];
		$result = $this->selectQuery($query, $data);
		if (is_array($result) && count($result)>0) {
		
		    $id = Auth::encript($result[0]["idAfiliado"]);
	    	$tokenData = array('id' => $id,'email' => $result[0]["email"]);
		    $token = Auth::SignIn($tokenData,1800);
		    
			$this->response["token"] = $token;
			$this->response["data"] = $result;
			$this->response["error"] = false;
			$this->response["message"] = "Inicio de sesion correcta";
			
		}else $this->response["message"] = "Revise datos";
		return $this->getResponse();
	}
	
	public function loginPos($data,$token){
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		//return $resultToken["data"]["email"];
		$query = "UPDATE proveedoresUsuarios SET tokenFCM = ?, fechaToken = NOW() WHERE idProveedor = ? AND idUsuario = (SELECT us.idUsuario FROM usuarios us WHERE us.correoElectronico = ?) ";
		$data = [$data["token"], $resultToken["data"]["id"], $resultToken["data"]["email"]];
		$result = $this->update($query, $data);
		if ($result===true) {
		    $this->response["token"] = $resultToken['token'];
            $this->response["error"] = false;
		    $this->response["message"] = "Token FCM registrado";
		}else $this->response["message"] = "Error al actualizar";
		return $this->getResponse();
	}
	
	private function getVehiculos($idUsuario){
		$query = "SELECT idDireccion, nombre, ubigeo, direccion, referencia, coordenadas, codigoPostal FROM direcciones WHERE idUsuario = :idUsuario";
		$data = [':idUsuario'=>$idUsuario];
		$result = $this->selectQuery($query, $data);
		return $result;
	}
	function getItemsXAfiliafo($id){
		//$con = new Conexion();
		$query =("SELECT p.`idProducto`, p.`titulo`, p.`codigo`, p.`descripcion`, p.`marca`, p.`modelo`, p.`img`, p.`precioUnitario`, pr.nombreComercial as afiliado,pr.idProveedor, p.`idCategoria`,p.destacado, sc.`subcategoria`, p.`tiempoPreparado`, p.`calificacion` FROM `productos` p INNER JOIN subcategorias sc on sc.idSubcategoria = p.idSubcategoria INNER JOIN proveedores pr on pr.idProveedor = p.idProveedor WHERE p.estado = 1 AND pr.idProveedor = :idProveedor");
		$data = [':idProveedor'=>$id];
		$result = $this->selectQuery($query, $data);
		return $result;
	}
	
	public function pedidos($token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		

        $query = "SELECT pp.idProveedor, p.idPedido as pedido,p.fechaPedido,p.hora, p.detalle, p.estado, '' total, pp.notificado, pp.enviado
            FROM pedidoproveedores pp
            INNER JOIN pedidos p on p.idPedido = pp.idPedido AND p.fechaPedido = CURDATE() AND p.estado BETWEEN 2 AND 6
            WHERE (pp.notificado IS NULL OR pp.recibido IS NULL) AND pp.idProveedor = ? order by p.idPedido desc";
		$result = $this->selectQuery($query, [$resultToken['data']['id']]);
		if(!is_array($result) || count($result)<1) $this->response["message"] = $query;
		else{
		    for($i=0;$i<count($result);$i++){
		        $detalle = $this->detalleAfiliado($result[$i]["detalle"],$resultToken['data']['id']);
		        $result[$i]['detalle'] = $detalle['data'];
		        $result[$i]['total'] = $detalle['total'];
		        //$res = ['data' => $newDetalle,'total'=>$total];
		    }
			$this->response["data"] = $result;
			$this->response["error"] = false;
			$this->response["message"] = "Lista de pedidos";
		}
		return $this->getResponse();
	}
	
	
	
	/***
	 * CAMBIAR ESTADO DE PEDIDO  - RECHAZADO ------- APP
	 *  Se enviar pedido, sustento
	 * historial. confirmado|5478|android|13 |20-11-202214:50:26
	 * PENDIENTE REGISTRAR INCIDENCIA - NOTIFICAR A USUARIO
	 */
	public function cancelOrder($data,$token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}//else return $resultToken;
		
		$historial = "cancelado por afiliado|".$data["sustento"]."|". $resultToken['data']['email'] ."|" .date('d-m-y h:i:s').PHP_EOL;
        $query = "UPDATE pedidos SET estado = '12', historial = CONCAT(historial, ?)  WHERE idPedido = ? and cantAfiliados = 1; ";
		$result = $this->update($query, [$historial,$data['pedido']]);
		if($result){
		    $this->response["token"] = $resultToken['token'];
			$this->response["error"] = false;
			$this->response["message"] = "Pedido cancelado";
		} 
		else
		    $this->response["message"] = "Error al cambiar estado: rechazado";
		return $this->getResponse();
		
		
		// reportar incidencia
		// enviar notificacion a usuario
		
	}
	
	
	
	
	public function porAtender($token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}//else return $resultToken;
		
		
	    $now = date('Y-m-d');
	    
	    // consulta 1
		
        $query = "SELECT pp.idProveedor, p.idPedido as pedido,p.fechaPedido,p.hora, p.detalle, p.estado, p.montoPago, pp.notificado, pp.enviado
            FROM pedidoproveedores pp
            INNER JOIN pedidos p on p.idPedido = pp.idPedido AND p.fechaPedido = ?
            WHERE (pp.notificado IS NULL OR pp.recibido IS NULL) AND pp.idProveedor = ? order by p.idPedido desc";
		$result = $this->selectQuery($query, [$now,$resultToken['data']['id']]);
		if(!$result) $this->response["message"] = "Sin resultados";
		else{
		    for($i=0;$i<count($result);$i++){
		        $detalle = $this->detalleAfiliado($result[$i]["detalle"],$resultToken['data']['id']);
		        $result[$i]['detalle'] = $detalle;
		    }

		    $this->response["token"] = '';
			$this->response["data"] = $result;
			$this->response["error"] = false;
			$this->response["message"] = "Lista de pedidos";
		}
		return $this->getResponse();
	}
	
	public function pedidosTerminados($token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
	    // agregar usuario 
        $query = "SELECT  p.idPedido as pedido,p.fechaPedido,p.hora, p.detalle, p.estado, '' as total, pp.notificado, pp.enviado
            FROM pedidoproveedores pp
            INNER JOIN proveedores pr ON pr.idProveedor = pp.idProveedor
            INNER JOIN pedidos p on p.idPedido = pp.idPedido AND p.fechaPedido > SUBDATE(NOW(), INTERVAL 1 month) AND p.estado >=10 AND p.estado <=22
            WHERE pp.idProveedor = ? order by p.idPedido DESC";
		$result = $this->selectQuery($query, [$resultToken['data']['id']]);
		if(!is_array($result) || count($result)<1) $this->response["message"] = "Sin resultados";
		else{
		    for($i=0;$i<count($result);$i++){
		        $detalle = $this->detalleAfiliado($result[$i]["detalle"],$resultToken['data']['id']);
		        $result[$i]['detalle'] = $detalle['data'];
		        $result[$i]['total'] = $detalle['total'];
		    }
		    
		    
			$this->response["data"] = $result;
			$this->response["error"] = false;
			$this->response["message"] = "Lista de pedidos culminados";
		}
		return $this->getResponse();
	}
	
	private function detalleAfiliado($detallePedido, $idAfiliado){
	    $detalle = json_decode($detallePedido,true);
	    $newDetalle=[];
	    $total = 0;
        foreach($detalle as $id=>$val){
            if ($val['idAfiliado'] == $idAfiliado){
                $newDetalle[] = ['idProducto'=>$val['idProducto'],'producto'=>$val['descripcion'],'cantidad'=>$val['cantidad'],'precioUnitario'=>$val['precioUnitario'],'subtotal'=>$val['subtotal']];
                $total += $val['subtotal'];
            }
        }
        $res = ['data' => $newDetalle,'total'=>$total];
        return $res;
		
	}
	
	
	// [historial. peiddo]
	public function recepcionarPedido($data,$token){
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
		$query="UPDATE `pedidoproveedores` SET notificado = NOW() WHERE idProveedor = ? AND idPedido = ?";
		if(isset($data['idAfiliado']) && strlen($data['idAfiliado'])>0){
		    $result = $this->update($query, [$data['idAfiliado'], $data['pedido']]);
		}else {
		    $result = $this->update($query, [$resultToken['data']['id'], $data['pedido']]);    
		}
		
		if($result){
		    $querySelect = "SELECT * FROM pedidoproveedores WHERE idPedido = ? AND (ISNULL(notificado) OR notificado = '') limit 10";
		    $resultSelect = $this->selectQuery($querySelect, [$data['pedido']]);
		    ///return $resultSelect;
		    if (is_array($resultSelect) && count($resultSelect)==0) {
        	    $query = "UPDATE `pedidos` SET fechaProveedor= NOW(),historial = CONCAT(historial, ?), estado = 4 WHERE idPedido = ?";   
        	    $result = $this->update($query, [$data['historial'], $data['pedido']]);   
        	    if($result){
        	        //-------------------------------- HACER NOTIFICACION
        	        //$notification = new Notification();
        	        //$notification->pushUsuario("",$title,$body,$subtitle);
        	        
                    $this->response["error"] = false;
        		    $this->response["message"] = "Preparando pedido";
        	    }else{
                    // REGISTRANDO INCIDENCIA
                    $incidencia = new Incidencias();
	                $incidencia->registrar("Error, no se actualizo 'fechaProveedor, historial, estado, (pedido, )' en tb Pedidos. " . date("Y-m-d h:i:s")."|".$data['historial']."|4"."|".$data['pedido']);
	                
                    $this->response["message"] = "Afiliado preparando pedido, Error al actualizar pedido";
                    
        	    }
        	}else{
        	    $this->response["error"] = false;
        		$this->response["message"] = "Afiliado preparando pedido";
        	}
		}else{
		    //      ------------------------------REGISTRAR INCIDENCIA
		    $incidencia = new Incidencias();
            $incidencia->registrar("Error, no se actualizo 'fecha notificado, (pedido, idAfiliado )' en tb pedidoproveedores. " . date("Y-m-d h:i:s") . $data['pedido'] . "|" .$resultToken['data']['id']);
            
            
		    $this->response["message"] = "Error al actualizar notificacion de afiliado ";
		}
		
		return $this->getResponse();
	}
	
	
	public function pedidoPreparado($data,$token){
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
		$query="UPDATE `pedidoproveedores` SET empacado = NOW() WHERE idProveedor = ? AND idPedido = ?";
		
		$result = $this->update($query, [$resultToken['data']['id'], $data['pedido']]);    
		
		
		if($result){
		    $querySelect = "SELECT * FROM pedidoproveedores WHERE idPedido = ? AND (ISNULL(empacado) OR empacado = '') limit 10";
		    $resultSelect = $this->selectQuery($querySelect, [$data['pedido']]);
		    ///return $resultSelect;
		    if (is_array($resultSelect) && count($resultSelect)==0) {
        	    $query = "UPDATE `pedidos` SET fechaProveedor= NOW(),historial = CONCAT(historial, ?), estado = 6 WHERE idPedido = ?";   
        	    $result = $this->update($query, [$data['historial'], $data['pedido']]);   
        	    if($result){
        	        //-------------------------------- HACER NOTIFICACION----------------------
        	        //notificar repartidor
        	        //$notification = new Notification();
        	        //$notification->pushUsuario("",$title,$body,$subtitle);
        	        
                    $this->response["error"] = false;
        		    $this->response["message"] = "pedido listo para recojo";
        	    }else{
                    // REGISTRANDO INCIDENCIA
                    $incidencia = new Incidencias();
	                $incidencia->registrar("Error, no se actualizo 'fechaProveedor, historial, estado, (pedido, )' en tb Pedidos. " . date("Y-m-d h:i:s")."|".$data['historial']."|4"."|".$data['pedido']);
	                
                    $this->response["message"] = "Pedido listo para recojo, Error al actualizar pedido";
                    
        	    }
        	}else{
        	    $this->response["error"] = false;
        		$this->response["message"] = "pedido listo para recojo";
        	}
		}else{
		    //      ------------------------------REGISTRAR INCIDENCIA
		    $incidencia = new Incidencias();
            $incidencia->registrar("Error, no se actualizo 'fecha notificado, (pedido, idAfiliado )' en tb pedidoproveedores. " . date("Y-m-d h:i:s") . $data['pedido'] . "|" .$resultToken['data']['id']);
            
            
		    $this->response["message"] = "Error al actualizar notificacion de afiliado ";
		}
		
		return $this->getResponse();
	}
	
	public function notificationPush($token){
	   $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			//return $this->getResponse();
		}else $this->response["token"] = $resultToken['token'];
		
		$this->response["error"] = false;
		$this->response["message"] = "Notificacion enviada";
	    return $this->getResponse();
	}
	
	
	public function confirmarNotificacion($data,$token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			//return $this->getResponse();
		}
        //$historial = PHP_EOL.'Repartidor asignado|'.$resultToken['data']['id'].'|'.date('Y-m-d H:m:s');
        $query = "UPDATE pedidos SET idRepartidor = ? , historial = CONCAT(historial, ?), fechaRepartidor= NOW() WHERE  estado=2 AND  idPedido = ? AND (idRepartidor IS NULL OR idRepartidor = '')";
        $result = "";
        if(isset($data['idRepartidor']) && strlen($data['idRepartidor'])>0){
            $result = $this->update($query,[$data['idRepartidor'], $historial, $data['pedido']]);//$data['idRepartidor'],$data['tokenNotificacion'],$historial,$data['pedido']    
        }else{
            $result = $this->update($query,[$resultToken['data']['id'], $historial, $data['pedido']]);//$data['idRepartidor'],$data['tokenNotificacion'],$historial,$data['pedido']    
        }
        
        if ($result===true){
            $this->response["token"] = $resultToken['token'];
            $this->response["error"] = false;
		    $this->response["message"] = "Repartidor asignado, actualizado";
		    $this->response["data"] = array("pedido"=>$data['pedido'], 'idRepartidor'=>$data['idRepartidor']);
        }else $this->response["message"] = "Error al asignar proveedor";
        return $this->getResponse();
	}
	
	
	
	public function incidencia($data){
	    $incidencia = new Incidencias();
	    if($incidencia->registrar($data["descripcion"])) return ['success'];  
	    else return ['error'];
	    //return $this->getResponse();
	}
	
	
	public function resumen($token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}//$this->response["token"] = $resultToken['token'];
		
        
        
        $queryCantidad = "SELECT count(pp.idPedido) AS cantidad FROM pedidoproveedores pp INNER JOIN pedidos p on p.idPedido=pp.idPedido  AND p.estado >= 20 AND p.estado <= 22 WHERE  pp.idProveedor = ?";
        $resultCantidad = $this->selectQuery($queryCantidad,[$resultToken['data']['id']]);
        
        $queryRegularizacion = "SELECT CAST(fechaRegularizado as Date) as 'fechaRegularizado' FROM proveedores WHERE idProveedor = ?";
        $resultReg = $this->selectQuery($queryRegularizacion,[$resultToken['data']['id']]);
        $fechaRegularizado = date("d-m Y", strtotime($resultReg[0]['fechaRegularizado']));
        
        $queryCantidad = "SELECT count(pp.idPedido) AS cantidad FROM pedidoproveedores pp INNER JOIN pedidos p on p.idPedido=pp.idPedido AND p.estado >= 20 AND p.estado <= 22 AND p.fechaPedido > SUBDATE(now(), INTERVAL 1 week) WHERE pp.idProveedor = ?";
        $resultCountWeek = $this->selectQuery($queryCantidad,[$resultToken['data']['id']]);
        
        $queryPorRegularizar = "SELECT count(pp.idPedido) AS sinAtencion
            FROM pedidoproveedores pp 
            INNER JOIN pedidos p on p.idPedido=pp.idPedido  AND p.estado < 20 
            INNER JOIN proveedores pr on pr.idProveedor = pp.idProveedor 
            WHERE p.fechaPedido < now()
            AND pp.idProveedor = ?";
        $resultPorReg = $this->selectQuery($queryPorRegularizar,[$resultToken['data']['id']]);
        if (is_array($resultPorReg) ) {
            $data = ['pedidoAtendidos'=>$resultCantidad[0]["cantidad"], 'fechaRegularizacion'=>$fechaRegularizado,'pedidoUltimaSemana'=>$resultCountWeek[0]['cantidad'],'sin_atencion'=>$resultPorReg[0]['sinAtencion']];
		    $this->response["token"] = $resultToken['token'];
			$this->response["error"] = false;
			$this->response["message"] = "Resumen";
			$this->response["data"] = $data;
        }else $this->response["message"] = "Error al consultar";
		return $this->getResponse();
	}
	
	public function removeItem($data,$token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "UPDATE productos SET estado = '0' WHERE productos.idProducto = ? AND idProveedor = ?; ";
		$result = $this->update($query, [$data['idProducto'],$resultToken['data']['id']]);
		if ($result) {
		    $this->response["token"] = $resultToken['token'];
            $this->response["error"] = false;
		    $this->response["message"] = "Producto eliminado";
		}else $this->response["message"] = "No se pudo eliminar";
		return $this->getResponse();
	}
	
	
	
	
	/**
	 * actualiza datos de afiliado [telefono, telefono2]
	 * 
	 */
	public function updatePhones($data, $token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "UPDATE proveedores SET telefono = ?, telefono2 = ? WHERE proveedores.idProveedor = ?;";
		$result = $this->update($query, [$data['telefono'],$data['telefono2'],$resultToken['data']['id']]);
		if ($result) {
		    $this->response["token"] = $resultToken['token'];
            $this->response["error"] = false;
		    $this->response["message"] = "Telefonos actulizados";
		}else $this->response["message"] = "No se pudo actualizar telefonos";
		return $this->getResponse();
	}
	
	
	
	
	
	/**
	 * ------------ INCONCLUSO-------------
	 * 
	 * 
	 */
	public function updateLogo($data,$token){
	    
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
		
		$file;
		$fileName = base64_encode($resultToken['data']['id']."-");
		
    	if($data['imagenPerfil'] != ''){
		    $path3 = "/home/aqupecom/public_html/data/image/usuarios/";
    	    $imagen643 = explode(',',$data['img']);
            $data643 = $imagen643[1];
            $data643 = str_replace(' ', '+', $data643);
            $data643 = base64_decode($data643);
            
            
            $file = $path3.$fileName.$data["imagenPerfil"];
            $success = file_put_contents($file, $data643);
		}
		
		$query = "UPDATE usuarios SET imagenPerfil = ? WHERE idUsuario = ?";
		
		$dataUpd = [$fileName.$data['imagenPerfil'],$resultToken['data']['id']];
		$result = $this->update($query, $dataUpd);
		if ($result) {
			$this->response["error"] = false;
			$this->response["message"] = "Imagen actualizada";
			//$this->response["data"] = $file;
		}else $this->response["message"] = "Error el actualizar imagen";
		return $this->getResponse();
	}
	
	
	
	/**
	 * ------------ INCONCLUSO-------------
	 * 
	 * 
	 */
	public function updateBanner($data,$token){
	    
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
		
		$file;
		$fileName = base64_encode($resultToken['data']['id']."-");
		
    	if($data['imagenPerfil'] != ''){
		    $path3 = "/home/aqupecom/public_html/data/image/usuarios/";
    	    $imagen643 = explode(',',$data['img']);
            $data643 = $imagen643[1];
            $data643 = str_replace(' ', '+', $data643);
            $data643 = base64_decode($data643);
            
            
            $file = $path3.$fileName.$data["imagenPerfil"];
            $success = file_put_contents($file, $data643);
		}
		
		$query = "UPDATE usuarios SET imagenPerfil = ? WHERE idUsuario = ?";
		
		$dataUpd = [$fileName.$data['imagenPerfil'],$resultToken['data']['id']];
		$result = $this->update($query, $dataUpd);
		if ($result) {
			$this->response["error"] = false;
			$this->response["message"] = "Imagen actualizada";
			//$this->response["data"] = $file;
		}else $this->response["message"] = "Error el actualizar imagen";
		return $this->getResponse();
	}

}
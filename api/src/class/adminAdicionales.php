<?php
/**
 * 
 */
require_once "jwt.php";

// getCategorias()
// getSubcategorias(getCategorias!!!!!!!)
// getUnidadesMedidas()
// solicitudesPersonal()
// setBannerImg(data, token)

class AdminAdicionales extends PDOConnection{
    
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
	
    function getCategorias(){
        $query = "SELECT `idCategoria`, `categoria`, `descripcion`, `img`, '' as subcategorias FROM `categorias`";
        $result = $this->select($query);
        if(!$result) $this->response["message"] = "Error";
		else{
	    	if (count($result)>0) {
	    	    //$jwt = array('idUsuario' => $result[0]["idUsuario"],'usuario' => $dataLogin["email"],'server' => $dataLogin["server"]);
				//$token = Auth::SignIn($jwt);
	    	    //$this->response["token"] = $token;
	    	    
	    	    $this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = "lista de categorias";
			}else $this->response["message"] = "Sin resultados";
		}
		return $this->getResponse();
	}
	
	
	function getSubcategorias($idCategoria = ""){
		
		$query = "";
		$result=null;
		if($idCategoria == ""){
			$query = "SELECT sc.`idSubcategoria`, sc.`subcategoria`, sc.`descripcion`, sc.`idCategoria`, sc.`img`, ca.categoria FROM `subcategorias` sc INNER JOIN categorias ca on ca.idCategoria = sc.idCategoria";
			$result = $this->select($query);
		}else{
			$query = "SELECT sc.`idSubcategoria`, sc.`subcategoria`, sc.`descripcion`, sc.`idCategoria`, sc.`img`, ca.categoria FROM `subcategorias` sc INNER JOIN categorias ca on ca.idCategoria = sc.idCategoria WHERE sc.idCategoria = ?";
			$result = $this->selectQuery($query, [$idCategoria]);
		}
		
		if(!$result) $this->response["message"] = "Error";
		else{
	    	if (count($result)>0) {
	    	    $this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = "lista de subcategorias";
			}else $this->response["message"] = "Sin resultados";
		}
		//return  $query;
		///return $result;*/
		return $this->getResponse();
	}
	function getUnidadesMedidas(){
		$query = "SELECT `idUnidadMedida`, `unidadMedida`, `codigo`, `codigoInt` FROM unidadmedida";
		$result = $this->select($query);
		if(!$result) $this->response["message"] = "Error query";
		else{
	    	if (count($result)>0) {
	    	    //$jwt = array('idUsuario' => $result[0]["idUsuario"],'usuario' => $dataLogin["email"],'server' => $dataLogin["server"]);
				//$token = Auth::SignIn($jwt);
	    	    //$this->response["token"] = $token;
	    	    
	    	    $this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = "lista de unidades de medida";
			}else $this->response["message"] = "Sin resultados";
		}
		return $this->getResponse();
	}
	
	
	function solicitudesPersonal($token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "SELECT idPersonal, nombres, apellidos, numero_doc, celular, celular2, email, puestoLaboral, cv, adicionales, fechaRegistro, estado FROM personal ORDER BY fechaRegistro desc";
		$result = $this->select($query);
		if(!$result) $this->response["message"] = "Error al consultar";
		else{
	    	if (count($result)>0) {
	    	    //$jwt = array('idUsuario' => $result[0]["idUsuario"],'usuario' => $dataLogin["email"],'server' => $dataLogin["server"]);
				//$token = Auth::SignIn($jwt);
	    	    $this->response["token"] = $resultToken['token'];
	    	    $this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = "Solicitudes de nuevo personal";
			}else $this->response["message"] = "Sin resultados";
		}
		return $this->getResponse();
	}
	
	function solicitudesPersonal2($token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "SELECT * FROM personal2 where ISNULL(estado) or estado = 0 ";
		$result = $this->select($query);
		if(!$result) $this->response["message"] = "Error al consultar";
		else{
	    	if (count($result)>0) {
	    	    $this->response["token"] = $resultToken['token'];
	    	    $this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = "Solicitudes de nuevo personal";
			}else $this->response["message"] = "Sin resultados";
		}
		return $this->getResponse();
	}
	
	function solicitudesPersonal3($token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "SELECT * FROM personal3";
		$result = $this->select($query);
		if(!$result) $this->response["message"] = "Error al consultar";
		else{
	    	if (count($result)>0) {
	    	    $this->response["token"] = $resultToken['token'];
	    	    $this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = "Solicitudes de nuevo personal";
			}else $this->response["message"] = "Sin resultados";
		}
		return $this->getResponse();
	}
	
	function ocultarSolicitud($data, $token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "UPDATE `personal2` SET `estado` = 1 WHERE `personal2`.`id` = ?; ";
		$result = $this->update($query,[$data["id"]]);
		if(!$result) $this->response["message"] = "Error al ocultar";
		else{
    	    $this->response["token"] = $resultToken['token'];
			$this->response["error"] = false;
			$this->response["message"] = "Se oculto la solicitud";
		}
		return $this->getResponse();
	}
	
	
	
	function setBannerImg($data, $token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		
		$query = "UPDATE adicionales SET banner = ? ";
	    $result = $this->update($query, [$data['portada']]);
	    if(!$result) $this->response["message"] = "No se realizo cambios:" . $result;
	    else {
	        
	        $this->setResponse(false,$resultToken['token'],'Actualizado');
	    }
		//return $this->getResponse();
	    return $this->getResponse();
	
	}
	
	
	private  function is_base64($s){
      return (bool) preg_match('/^[a-zA-Z0-9\/\r\n+]*={0,2}$/', $s);
    }
	function reclamoNuevo($data){
	    /*$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}*/
		
		//if($data['file1'] != "" || isset($data['file1'])){
		if($data['doc1'] != ''){
		    $path = "/home/aqupecom/public_html/data/doc/reclamos/";
    	    $imagen64 = explode(',',$data['file1']);
            $data64 = $imagen64[1];
            $data64 = str_replace(' ', '+', $data64);
            $data64 = base64_decode($data64);
            $file = $path.$data['numeroDocumento'].$data["doc1"];
            $success = file_put_contents($file, $data64);
		}
		if($data['doc2'] != ''){
		    $path2 = "/home/aqupecom/public_html/data/doc/reclamos/";
    	    $imagen642 = explode(',',$data['file2']);
            $data642 = $imagen642[1];
            $data642 = str_replace(' ', '+', $data642);
            $data642 = base64_decode($data642);
            $file2 = $path2.$data['numeroDocumento'].$data["doc2"];
            $success = file_put_contents($file2, $data642);
		}
		if($data['doc3'] != ''){
		    $path3 = "/home/aqupecom/public_html/data/doc/reclamos/";
    	    $imagen643 = explode(',',$data['file3']);
            $data643 = $imagen643[1];
            $data643 = str_replace(' ', '+', $data643);
            $data643 = base64_decode($data643);
            $file = $path3.$data['numeroDocumento'].$data["doc3"];
            $success = file_put_contents($file, $data643);
		}
		
		$query = "INSERT INTO reclamos(fechaRegistro, nombres, apellidos, tipo_doc, documento, telefono, email, direccion, tipo_reclamo, detalle, tipo_bien, doc1, doc2, doc3 ) VALUES (NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
	    $result = $this->insert($query, [$data['nombres'],$data['apellidos'],$data['tipoDocumento'],$data['numeroDocumento'],$data['telefono'],$data['email'],$data['direccion'],$data['tipoReclamo'],$data['detalle'],$data['bien'],$data['doc1'],$data['doc2'],$data['doc3']]);
	    if(!$result){
	        $this->response["message"] = "Error, no se registrar el reclamo";
	        //$this->response["data"] = $data['file1'];
	        //$this->response["data$data['file1']];
	    }else {
	        $this->setResponse(false,'',date('Y-m') . $result);
	    }
		//return $this->getResponse();
	    return $this->getResponse();
	
	}
	
	
	public function getReclamos($token){
	    /*$resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];*/
	    $query = "SELECT * FROM reclamos where ISNULL(fechaRespuesta)";
        $result = $this->select($query);
        if (is_array($result) ) {
		    
			$this->response["error"] = false;
			$this->response["message"] = "Lista de reclamos";
			$this->response["data"] = $result;
        }else $this->response["message"] = "Error al consultar";
		return $this->getResponse();
	}
	
	
	function reclamoRespuesta($data, $token){
	    /*$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		*/
		$query = "UPDATE `reclamos` SET respuesta=?, fechaRespuesta = now() WHERE id_reclamo=?";
	    $result = $this->update($query,[$data['respuesta'],$data['idReclamo']]);
	    if($result) $this->setResponse(false,$resultToken['token'],'Reclamo atendido');
	    else {
	        $this->response["message"] = "No se pudo actualizar la informacion";
	        
	    }
		//return $this->getResponse();
	    return $this->getResponse();
	
	}
	
	/**
	 *  funccion contacto
	 *      Registra informacion de formulari de contacto
	 *      [$data]  > array asocitivo con datos del formulario
	 *      return array con la respuesta
	 * 
	*/
	public function contacto($data){
	    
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
		}$this->response["token"] = $resultToken['token'];*/
	    $query = "SELECT * FROM contacto";
        $result = $this->select($query);
        if (is_array($result) ) {
		    
			$this->response["error"] = false;
			$this->response["message"] = "Lista de solicitudes";
			$this->response["data"] = $result;
        }else $this->response["message"] = "Error al consultar";
		return $this->getResponse();
	}
	
	function contactoRespuesta($data, $token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
		$query = "UPDATE `contacto` SET respuesta=?,estado=?, fecha_resp = now() WHERE id=?";
	    $result = $this->update($query,[$data['respuesta'],1,$data['idContacto']]);
	    if($result) $this->setResponse(false,$resultToken['token'],'Solicitud atendida');
	    else {
	        $this->response["message"] = "No se pudo actualizar la informacion";
	        
	    }
		//return $this->getResponse();
	    return $this->getResponse();
	
	}
	
	function resumen($token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
		// CANTIDAD PEDIDOS ENTREGADOS
		$query = "SELECT COUNT(idPedido) AS cantidad, DATE_FORMAT(fechaPedido, '%m-%Y') AS mes FROM pedidos  
                WHERE fechaPedido BETWEEN DATE_SUB(curdate(), INTERVAL 1 year) AND curdate() AND estado BETWEEN '20' AND '21'
                GROUP BY Month(fechaPedido)";
        $resultT = $this->select($query);
        
        $newT = [];
        for ($i = 0; $i < 12; $i++) {
            $val = date("m-Y", strtotime( date( 'Y-m-01' )." -$i months"));
            $cantidad = 0;
            foreach($resultT as $row => $value){
                if($value['mes'] == $val){
                    $cantidad= $value['cantidad'];
                    break;
                }
            }
            $newT[] = ["cantidad"=>$cantidad, "mes"=>$val];
        }
        
 
                
        
        
        //CANTIDAD PEDIDOS CANCELADOS
        $query = "SELECT COUNT(idPedido) AS cantidad, DATE_FORMAT(fechaPedido, '%m-%Y') AS mes FROM pedidos  
                WHERE fechaPedido BETWEEN DATE_SUB(curdate(), INTERVAL 1 year) AND curdate() AND estado BETWEEN '10' AND '11'
                GROUP BY Month(fechaPedido)";
        $resultC = $this->select($query);
        $newC = [];
        for ($i = 0; $i < 12; $i++) {
            $val = date("m-Y", strtotime( date( 'Y-m-01' )." -$i months"));
            $cantidad = 0;
            foreach($resultC as $row => $value){
                if($value['mes'] == $val){
                    $cantidad= $value['cantidad'];
                    break;
                }
            }
            $newC[] = ["cantidad"=>$cantidad, "mes"=>$val];
        }
        
        
        
        
        // SUMATORIA DE INGRESO DEL ULTIMO MES - ULTIMOS 30 DIAS
	    $query = "SELECT ROUND(SUM(montoPago),2) total from pedidos
                WHERE fechaPedido > DATE_SUB(curdate(), INTERVAL 1 month)";
        $resultS = $this->select($query);
        
        //sumatorio de ingresos de este mes
        $query = "SELECT ROUND(SUM(montoPago),2) total from pedidos
                WHERE fechaPedido > curdate() - interval (day(curdate())-1) day ";
        $resultM = $this->select($query);
        
        // CANTIDAD PEDIDOS POR AFILIADOS TODO EL TIEMPO
	    $query = "SELECT pr.nombreComercial, COUNT(pp.idPedido) as cantidad
                FROM pedidoproveedores pp
                INNER JOIN proveedores pr ON pr.idProveedor = pp.idProveedor
                GROUP BY pr.nombreComercial";
        $resultA = $this->select($query);
        
        $resumen = [];
        $resumen['pedidos-entregados'] = $newT;
        $resumen['pedidos-cancelados'] = $newC;
        $resumen['ingreso-mes-actual'] = $resultM;
        $resumen['ingreso-ultimos-30-dias'] = $resultS;
        $resumen['cantidad-pedidos-afiliado'] = $resultA;
	    if(is_array($resultT) && is_array($resultC) && is_array($resultM) && is_array($resultS) && is_array($resultA)) $this->setResponse(false,$resultToken['token'],'Datos de dashboard - resumen',$resumen);
	    else {
	        $this->response["message"] = "No se pudo actualizar la informacion";
	    }
		//return $this->getResponse();
	    return $this->getResponse();
	
	}
	
	
	
	
	/***
	 * PENDIENTE:
	 *      VALIDAR SI EXISTE RECIBO POR PAGAR
	 *      RECIBO PARA AFILIADO;
	 * 
	 * */
	public function generarRecibo($data,$token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
		$query = "";
		$tipoUsuario = "";
		if(strlen($data['num_doc']) == 8){
		    $query = "SELECT r.idRepartidor, r.numeroDoc, CONCAT(r.nombre, ' ', r.apellidos) nombres, r.email, r.telefono, r.telefono2,r.numeroCuenta, r.banco,  DATE_ADD(IF(ISNULL(r.fechaRegularizado),r.fechaRegistro,DATE(r.fechaRegularizado)) , interval 1 day) as fechaInicio,'' as fechaFin, '' as 'pedidos', '' as 'totalPagar', '' as 'recaudado', '' as 'adeudado', '' direccion FROM repartidores r WHERE r.numeroDoc = ?";
		    $tipoUsuario = "repartidor";
		}elseif(strlen($data['num_doc']) == 11){
		    $query = "SELECT pr.idProveedor, pr.razonSocial, pr.ruc, pr.nombreComercial, pr.email, pr.numeroCuenta, pr.banco, pr.telefono, pr.telefono2,
            DATE_ADD(IF(ISNULL(pr.fechaRegularizado),pr.fechaConfirmacion,DATE(pr.fechaRegularizado)) , interval 1 day) as fechaInicio,'' as fechaFin, '' as 'pedidos', '' as 'totalPagar', '' as 'adeudado', d.direccion
            FROM proveedores pr INNER JOIN direcciones d on d.idDireccion = pr.idDireccion WHERE pr.ruc = ?";
		    $tipoUsuario = "afiliado";
		}else{
		    $this->setResponse(true,$resultToken['token'],'Error en el numero de documento ingresado',$result);
		    return $this->getResponse();
		}
		$result = $this->selectQuery($query,[$data['num_doc']]);
        
        
        $data['periodo'] = "quincenal";
        $hasta;
        if($data['periodo'] == "semanal")
            $hasta = date("Y-m-d",strtotime($result[0]['fechaInicio']."+ 1 week")); 
        if($data['periodo'] == "quincenal")
            $hasta = date("Y-m-d",strtotime($result[0]['fechaInicio']."+ 15 days")); 
        if($data['periodo'] == "mensual")
            $hasta = date("Y-m-d",strtotime($result[0]['fechaInicio']."+ 1 month")); 
        
        if(count($result)>0){
            
            if($tipoUsuario == "repartidor"){
                /*$query = "SELECT `id_recibo` FROM `recibosPago` WHERE ISNULL(fecha_reg) AND id_remite = ? AND tipo='repartidor' LIMIT 1";
    		    $resultE = $this->selectQuery($query,[$result[0]['idRepartidor']]);
    		    if(is_array($resultE) && count($resultE)>0){
    		        $this->setResponse(true,$resultToken['token'],'Existe un recibo pendiente de pago, Recibo por pagar: '.$resultE[0]['id_recibo']);
    		        return $this->getResponse();
    		    }*/
                $response = $this->pedidosRepartidorRecibo($result[0]['fechaInicio'],$hasta,$result[0]['idRepartidor']);
                $result[0]['pedidos'] = $response['data'];
                $result[0]['recaudado'] = $response['recaudado']; 
                $result[0]['adeudado'] = $response['adeudado'];
                
                $result[0]['totalPagar'] = $response['adeudado'] - $response['recaudado'];
                $result[0]['fechaFin'] = $hasta;
            }else{
                $response = $this->pedidosAfiliadoRecibo($result[0]['fechaInicio'],$hasta,$result[0]['idProveedor']);
                $result[0]['pedidos'] = $response['data'];
                $result[0]['adeudado'] = $response['adeudado'];
                $result[0]['totalPagar'] = number_format($response['adeudado'],2);
                $result[0]['fechaFin'] = $hasta;
            }
            
            
            
            $this->setResponse(false,$resultToken['token'],'Datos del recibo',$result);
        }else
            $this->setResponse(true,$resultToken['token'],'No se encontraron resultados');
	    return $this->getResponse();
	}
	
	
	/**
	 *  PENDIENTE: 
	 *      EGISTRAR INCIDEDIA SI NO SE ACTUALIZA FECHA REGULARIXACION
	 * 
	 * 
	 * */
	public function guardarRecibo($data,$token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
		
		$tipoUsuario = "";
		if(strlen($data['num_doc']) == 8)
		    $tipoUsuario = "repartidor";
		else if(strlen($data['num_doc']) == 11)
		    $tipoUsuario = "afiliado";
		else{
		    $this->setResponse(true,$resultToken['token'],'Error al emitir recibo');
		    return $this->getResponse();
		}
		
		
		$informacionPago = ["operacion"=>$data['numero_ope'],"fecha_ope"=>$data['fecha_ope'],"adicionales"=>$data['adicionales_ope']];
		$infoPagoJson = json_encode($informacionPago);
		$qi = "INSERT INTO recibosPago(tipo, inicio, fin, recaudado, adeudado, saldo, adicionales, id_remite, datosPago ) VALUES (?,?,?,?,?,?,?,?,?)";
        $resultI = $this->insert($qi,[$tipoUsuario,$data['fechaInicio'],$data['fechaFin'],$data['recaudado'],$data['adeudado'],0,'',$data['id'],$infoPagoJson]);
        if (is_numeric($resultI) && $resultI>0){
            if($tipoUsuario == "repartidor"){
                $result = $this->update("UPDATE repartidores SET fechaRegularizado = ? WHERE idRepartidor = ?; ",[$data['fechaFin'],$data['id']]);
        	    if($result)
        	        $this->setResponse(false,$resultToken['token'],'Recibo emitido',$resultI);
        	    else {
        	        $this->setResponse(true,$resultToken['token'],'Se emitio recibo, no se actualizo fecha de regularizacion');
        	        //registrar incidencia
        	        // no se actualizo la fecha de regiularizacion en repatidor
        	    }
            }else{
                $result = $this->update("UPDATE proveedores SET fechaRegularizado = ? WHERE idProveedor = ?;",[$data['fechaFin'],$data['id']]);
        	    if($result)
        	        $this->setResponse(false,$resultToken['token'],'Recibo emitido',$resultI);
        	    else {
        	        $this->setResponse(true,$resultToken['token'],'Se emitio recibo, no se actualizo fecha de regularizacion.'.$data['fechaFin'].$data['id']);
        	        //registrar incidencia
        	        // no se actualizo la fecha de regiularizacion en afiliado
        	    }
            }
        }else
            $this->setResponse(true,$resultToken['token'],'Error al emitir recibo');
	    return $this->getResponse();
	}
	
	public function almacenarRecibo($data,$token){
	    $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
		
		
	    $path = "/home/aqupecom/public_html/data/recibos/";
	    $this->uploadFileFromBlobString($data['pdf'],$data["recibo"]."-".$data['numero_doc'].'.pdf', $path);
        if($return == 0)
		    $this->setResponse(true,$resultToken['token'],'No se guardi recibo');
		else
		    $this->setResponse(false,$resultToken['token'],'Recibo guardo');
		
		
	}
	
	
	private function uploadFileFromBlobString($base64string = '', $file_name = '', $folder = '')
        {
        
            $file_path = "";
            $result = 0;
        
            // Convert blob (base64 string) back to PDF
            if (!empty($base64string)) {
        
                // Detects if there is base64 encoding header in the string.
                // If so, it needs to be removed prior to saving the content to a phisical file.
                if (strpos($base64string, ',') !== false) {
                    @list($encode, $base64string) = explode(',', $base64string);
                }
        
                $base64data = base64_decode($base64string, true);
                $file_path  = "{$folder}/{$file_name}";
        
                // Return the number of bytes saved, or false on failure
                $result = file_put_contents("{$this->_assets_path}/{$file_path}", $base64data);
            }
        
            return $result;
        } 
	
	
	private function pedidosRepartidorRecibo($desde,$hasta,$repartidor){
	    $sql = "SELECT p.idPedido pedido, p.fechaPedido, p.hora, p.idMedioPago, mp.medio_pago, ROUND(p.costoDelivery-(p.costoDelivery / 12),1) as delivery, p.fechaEntrega, IF(p.idMedioPago = 1,ROUND(p.montoPago,2),0) as recaudado FROM pedidos p JOIN medios_pago mp ON mp.id_medio_pago = p.idMedioPago JOIN repartidores r ON r.idRepartidor = p.idRepartidor AND r.idRepartidor = ? WHERE p.fechaPedido BETWEEN ? AND ? AND p.estado BETWEEN 20 AND 22 ";
		$data = $this->selectQuery($sql,[$repartidor, $desde,$hasta]);
		$ret = [];
		
		$recaudado = 0;
		$delivery = 0;
		if(count($data)>0){
		    foreach($data as $row => $v){
		        $recaudado += $v['recaudado'];
		        $delivery += $v['delivery'];
		    }    
		}
		$ret['data'] = $data;
		$ret['recaudado'] = $recaudado;
		$ret['adeudado'] = $delivery;
		
		return $ret;
	}
	private function pedidosAfiliadoRecibo($desde,$hasta,$afiliado){
	    $sql = "SELECT p.idPedido pedido, p.fechaPedido, p.hora, p.idMedioPago, mp.medio_pago, (p.montoPago - p.costoDelivery) total FROM pedidoproveedores pp JOIN pedidos p ON p.idPedido = pp.idPedido JOIN medios_pago mp ON mp.id_medio_pago = p.idMedioPago WHERE p.fechaPedido BETWEEN ? AND ? AND p.estado BETWEEN 20 AND 22 AND pp.idProveedor = ? ";
		$data = $this->selectQuery($sql,[$desde, $hasta, $afiliado]);
		$ret = [];
		
		
		$delivery = 0;
		if(count($data)>0){
		    foreach($data as $row => $v){
		        
		        $delivery += $v['total'];
		    }    
		}
		$ret['data'] = $data;
		
		$ret['adeudado'] = $delivery;
		
		return $ret;
	}
	
    
}
class AdminAdicionales_ extends Conexion{
	
	function getCategorias(){
		$res = array("error"=>false,
				"message"=>"Lista de categorias",
				"data"=>"");
		$sql = "SELECT `idCategoria`, `categoria`, `descripcion`, `img`, '' as subcategorias FROM `categorias`";
		$data = $this->selectQuery($sql);
		$this->close();
		$res["data"] = $data;
		return json_encode($res,JSON_PRETTY_PRINT);
	}
	function getSubcategorias($idCategoria = ""){
		$res = array("error"=>false,
				"message"=>"Lista de subcategorias",
				"data"=>"");
		$sql = "";
		if($idCategoria == ""){
			$sql = "SELECT sc.`idSubcategoria`, sc.`subcategoria`, sc.`descripcion`, sc.`idCategoria`, sc.`img`, ca.categoria FROM `subcategorias` sc INNER JOIN categorias ca on ca.idCategoria = sc.idCategoria";
		}else{
			$sql = "SELECT sc.`idSubcategoria`, sc.`subcategoria`, sc.`descripcion`, sc.`idCategoria`, sc.`img`, ca.categoria FROM `subcategorias` sc INNER JOIN categorias ca on ca.idCategoria = sc.idCategoria WHERE sc.idSubcategoria = '$idCategoria'";
		} 
		$data = $this->selectQuery($sql);
		$res["data"] = $data;
		$this->close();
		return json_encode($res,JSON_PRETTY_PRINT);
		//return $data;
	}
	/*function getSubcategorias(){
		$res = array("error"=>false,
				"message"=>"Lista de subcategorias",
				"data"=>"");
		$sql = "SELECT `idSubcategoria`, `subcategoria`, `descripcion`, `idCategoria`, `img` FROM `subcategorias` ";
		$data = $this->selectQuery($sql);
		$res["data"] = $data;
		$this->close();
		return json_encode($res,JSON_PRETTY_PRINT);
		//return $data;
	}*/
	function getUnidadesMedidas(){
		$res = array("error"=>false,
				"message"=>"Lista de subcategorias",
				"data"=>"");
		$sql = "SELECT `idUnidadMedida`, `unidadMedida`, `codigo`, `codigoInt` FROM unidadmedida";
		$data = $this->selectQuery($sql);
		$res["data"] = $data;
		$this->close();
		return json_encode($res,JSON_PRETTY_PRINT);
		//return $data;
	}


	function validarToken($data){
		echo Auth::Check02($data["token"], $data["server"]);
	}
}

?>
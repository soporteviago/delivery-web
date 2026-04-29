<?php
/**
 * 
 */
require_once "jwt.php";
class AdminPedidos extends PDOConnection{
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

    public function getPendientesPago($token){
        $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = 'SELECT pe.idPedido, pe.fechaPedido, pe.hora, pe.montoPago,pe.historial,es.idEstadoPedido,  es.estado, us.nombres, us.apellidos, us.celular, us.telefono FROM pedidos pe INNER JOIN estadoPedido es on pe.estado = es.idEstadoPedido AND pe.estado = 1 INNER JOIN usuarios us on us.idUsuario = pe.idUsuario WHERE pe.fechaPedido = CURDATE() ORDER BY pe.fechaPedido DESC';
	    $result = $this->select($query);
	    if(is_array($result)){
	        if(count($result)>0){
	            $this->setResponse(false,$resultToken['token'],'Lista de items',$result);
	        }else{
	            $this->setResponse(false,$resultToken['token'],'Sin resultados',$result);
	        }
	    }else $this->response["message"] = "Error :".$result;
	    return $this->getResponse();
    }
    
    public function confirmacionPago($idPedido, $usuario, $token){
        $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
        $historial = 'pagado|'.$usuario.'|pago confirmado|'.date("Y-m-d H:i:s").PHP_EOL;
        $query = "UPDATE pedidos SET historial=CONCAT(historial,'$historial'), estado=2,fechaPago=NOW(),fechaConfirmacion=NOW() WHERE idPedido=?";
        $result = $this->update($query, [$idPedido]);
        //return $query.$historial;
        if ($result) {
            $this->setResponse(false,$resultToken['token'],"Pedido pagado",$result);
			//$this->response["error"] = false;
			//$this->response["message"] = "Pedido pagado";
			//$this->response["data"] = $result;
			//$this->response["token"] = $resultToken['token'];
		}else $this->response["message"] = "No se pudo realizar el proceso de pago";
		return $this->getResponse();
    }
    
    public function repartidoresPorNotificar($token){
        $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "SELECT p.idPedido as pedido, p.fechaPedido, p.hora, p.detalle, '' as afiliados
            FROM pedidos p 
            WHERE (p.fechaRepartidor = '' OR ISNULL(p.fechaRepartidor)) AND p.estado >=2 AND p.estado <= 10";
	    $result = $this->select($query);
	    $pedidos = [];
	    if(is_array($result)){
	        if(count($result)>0){
	            for($i=0;$i<count($result);$i++){
	                $afiliados = $this->afiliados($result[$i]["detalle"]);
	                $result[$i]['afiliados'] = $afiliados;
	            }
                $this->setResponse(false,$resultToken['token'],'Pendientes por notificar',$result);
	        }else{
	            $this->setResponse(false,$resultToken['token'],'Sin resultados',$result);
	        }
	    }else $this->response["message"] = "Error :".$result;
	    
	    //return $pedidos;
	    return $this->getResponse();
    }
    
    
    public function afiliadosPorNotificar($token){
        /*$resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}*/
		$query = "SELECT pp.idProveedorPedido AS id, pp.idPedido as pedido, p.fechaPedido, p.hora, p.historial, pr.ruc, pr.razonSocial, pr.idProveedor as idAfiliado, pr.telefono, pr.telefono2, '' as 'tokenPush', p.detalle
            FROM pedidoproveedores pp 
            INNER JOIN pedidos p ON p.idPedido = pp.idPedido
            INNER JOIN proveedores pr ON pr.idProveedor = pp.idProveedor
            WHERE (ISNULL(pp.notificado) or pp.notificado='')";
	    $result = $this->select($query);
	    $pedidos = [];
	    if(is_array($result)){
	        if(count($result)>0){
	            for($i=0;$i<count($result);$i++){
	                $detalle = $this->detalleAfiliado($result[$i]["detalle"],$result[$i]["idAfiliado"]);
	                $result[$i]['detalle'] = $detalle;
	                $tokens = $this->tokenAfiliado($result[$i]["idAfiliado"]);
	                $result[$i]['tokenPush'] = $tokens;
	                
	            }
	            
                $this->setResponse(false,$resultToken['token'],'Pendientes por notificar',$result);
	        }else{
	            $this->setResponse(false,$resultToken['token'],'Sin resultados',$result);
	        }
	    }else $this->response["message"] = "Error :".$result;
	    
	    //return $pedidos;
	    return $this->getResponse();
    }
    private function afiliados($detallePedido){
	    $detalle = json_decode($detallePedido,true);
	    
	    $idAfiliados =[];
        foreach($detalle as $id=>$val){
            $idAfiliados[] = $val['idAfiliado'];
            
        }
        $idAfiliados = array_unique($idAfiliados);
        
        
        $afiliados = [];
        for($i=0;$i<count($idAfiliados);$i++){
            $query = "SELECT pr.idProveedor as idAfiliado, pr.nombreComercial, pr.ruc, d.direccion, d.referencia
                FROM proveedores pr
                INNER JOIN direcciones d on d.idDireccion = pr.idDireccion
                WHERE pr.idProveedor = ?";
            $result = $this->selectQuery($query,[$idAfiliados[$i]]);
            $afiliados[] = $result;
        }
        
        return $afiliados;
	}
    
    
    private function detalleAfiliado($detallePedido, $idAfiliado){
	    $detalle = json_decode($detallePedido,true);
	    $newDetalle=[];
        foreach($detalle as $id=>$val){
            if ($val['idAfiliado'] == $idAfiliado){
                $newDetalle[] = ['idProducto'=>$val['idProducto'],'producto'=>$val['descripcion'],'cantidad'=>$val['cantidad'],'precioUnitario'=>$val['precioUnitario'],'subtotal'=>$val['subtotal'],'nota'=>$val['nota']];
            }
        }
        return $newDetalle;
	}
	private function tokenAfiliado($idAfiliado){
	    $query = "SELECT pu.tokenFCM
            FROM proveedoresUsuarios pu 
            WHERE pu.idProveedor = ?";
        $result = $this->selectQuery($query,[$idAfiliado]);
        return $result;
	}
    
    public function getPendientesNotificacion($token){
        //return $this->pedidoAfiliados('1008');
        $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "SELECT pe.idPedido as pedido, pe.fechaConfirmacion, pe.estado, pe.historial, '' as afiliados, '' as repartidor FROM pedidos pe WHERE DATE(pe.fechaConfirmacion) = CURDATE() ORDER BY pe.fechaConfirmacion DESC";
	    $result = $this->select($query);
	    $pedidos = [];
	    if(is_array($result)){
	        if(count($result)>0){
	            for($i=0;$i<count($result);$i++){
	                $afiliados = $this->pedidoAfiliados($result[$i]['pedido']);
	                $result[$i]['afiliados'] = $afiliados;
	            }
	            /*foreach ($result as $key => $val) {
	                //$pedido = $val['pedido'];
	                $afiliados = $this->pedidoAfiliados($val['pedido']);
                    $val['afiliados'] = 'erty';// $afiliados;
                    $pedidos[] = $val['pedido'];
                }*/
                $this->setResponse(false,$resultToken['token'],'Pendientes por notificar',$result);
	        }else{
	            $this->setResponse(false,$resultToken['token'],'Sin resultados',$result);
	        }
	    }else $this->response["message"] = "Error :".$result;
	    
	    //return $pedidos;
	    return $this->getResponse();
    }
    
    
    public function notificacionAfiliado($idPedido, $usuario, $token){
        $resultToken = Auth::verify($token);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
        $historial = 'pagado|'.$usuario.'|pago confirmado|'.date("Y-m-d H:i:s").PHP_EOL;
        $query = "UPDATE pedidos SET historial=CONCAT(historial,'$historial'), estado=2,fechaPago=NOW(),fechaConfirmacion=NOW() WHERE idPedido=?";
        $result = $this->update($query, [$idPedido]);
        //return $query.$historial;
        if ($result) {
            $this->setResponse(false,$resultToken['token'],"Pedido pagado",$result);
			//$this->response["error"] = false;
			//$this->response["message"] = "Pedido pagado";
			//$this->response["data"] = $result;
			//$this->response["token"] = $resultToken['token'];
		}else $this->response["message"] = "No se pudo realizar el proceso de pago";
		return $this->getResponse();
    }
    
    
    
    /* ------------------------- PRIVATE --------------------------------*/
    protected function pedidoAfiliados($pedido){
        $query = 'SELECT pp.idProveedor, pp.notificado, pr.nombreComercial,pr.telefono, pr.telefono2 FROM pedidoproveedores pp INNER JOIN proveedores pr on pr.idProveedor = pp.idProveedor WHERE pp.idPedido = ?';
        $result = $this->selectQuery($query,[$pedido]);
        if(!$result) return false;
		else{
	    	return $result;
		}
		//return $pedido;
    }
    private function pedidoRepartidor($pedido){
        $query = 'SELECT pp.idProveedor, pp.notificado, pr.nombreComercial,pr.telefono, pr.telefono2 FROM pedidoproveedores pp INNER JOIN proveedores pr on pr.idProveedor = pp.idProveedor WHERE pp.idPedido = ?';
        $result = $this->selectQuery($query,[$pedido]);
        if(!$result) return false;
		else{
	    	return $result;
		}
    }
    
    
}
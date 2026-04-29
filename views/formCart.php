<?php
if (!isset($_SESSION)) {
	session_start();
}
include_once("../src/class/curl.php");
include_once("../config/setting.php");
/*
    recibe detalle de pedido
    consulta si ya esxiste orden temporal
    si existe agregar el nuevo detalle del pedido
    si no existe crea un numevo pedido y agrega el detalle
*/
if (isset($_POST) && isset($_POST["id"])) {
	//$idSession = ;
	$id = $_POST["id"]; //idProducto
	$descripcion = $_POST["descripcion"];
	$cantidad = $_POST["cantidad"];
	$precioUnitario = $_POST["precioUnitario"];
	$subtotal = number_format($cantidad*$precioUnitario,2);
	//$total = $_POST["total"];
	
	
	//obtenemos detalle de producto de api
	$item = json_decode(file_get_contents(constant("PATHAPI").'v1/public/getItemDetalle/'.trim($id)),true);
    
    
    //si devuelve datos 
	if ($item["error"] === false) {

		$data = $item["data"];
		//print_r($data);
		if ($data[0]["idProducto"] == $id && $data[0]["precioUnitario"] == $precioUnitario && $cantidad>0) {
			
			//$subtotal = number_format($cantidad*$precioUnitario,2);
			
			$idPedidoTemporal=0;
			if(isset($_SESSION["idSession"]) && $_SESSION["idSession"]!=""){
				$idPedidoTemporal=$_SESSION["idSession"];
			}
			
			//Consulta si existe pedido temporal
			
			$carrito = json_decode(file_get_contents(constant("PATHAPI") . 'v1/pedidos/pedidoTemp/'.$idPedidoTemporal),true);
			//print_r($carrito);
			$curl = new newCurl();
			if ($carrito['error']===false) {
				$idPedidoTemporal   = $carrito['data'][0]['idPedido'];
				$idDireccion        = $carrito['data'][0]['idDireccion'];
				$usuario            = $carrito['data'][0]['usuario'];
				$afiliados          = $carrito['data'][0]['afiliados'];

				//$detallePedido = [];
				$detallePedido = json_decode($carrito['data'][0]['detallePedido'],true);
				//print_r($detallePedido);
				$actualizado = false;
				if (is_array($detallePedido)) {
					for ($i=0; $i < count($detallePedido); $i++) { 
						if ($detallePedido[$i]['idProducto']==$id) {
							$cantidad = $cantidad + $detallePedido[$i]['cantidad'];
							$subtotal = $cantidad * $detallePedido[$i]['precioUnitario'];
							//$cantidad = $cantidad + $detallePedido[$i]['cantidad'];
							$actualizado = $i;
							break;
						}
					}
				}
					
				//$nuevoProducto = ['idProducto'=>$id,'descripcion'=>$descripcion,'cantidad'=>$cantidad,'precioUnitario'=>number_format($precioUnitario,2),'subtotal'=>$subtotal,'idAfiliado'=>$data[0]["idProveedor"],'nota'=>''];
				$nuevoProducto = ['idProducto'=>$id,'descripcion'=>$descripcion,'cantidad'=>$cantidad,'precioUnitario'=>number_format($precioUnitario,2),'subtotal'=>$subtotal,'idAfiliado'=>$data[0]["idProveedor"],'afiliado'=>$data[0]["afiliado"],'imagen'=>$data[0]["img"],'nota'=>''];
				if ($actualizado === false) $detallePedido[]= $nuevoProducto;
				else $detallePedido[$actualizado] = $nuevoProducto;
				
				$header = array('Content-Type: application/x-www-form-urlencoded');    
				$body = array("idPedido" => $idPedidoTemporal, "detallePedido" => json_encode($detallePedido),"idDireccion" => $idDireccion,"usuario" => $usuario,"afiliados" => $afiliados,);
				$response = $curl->curlPut(constant("PATHAPI") . 'v1/pedidos/pedidoTemp', $header, $body);
				if($response['error'] == false) echo json_encode(["error"=>false,"message"=>$detallePedido,'idCarrito'=>$idPedidoTemporal],JSON_PRETTY_PRINT);
				else echo json_encode(["error"=>true,"message"=>"Hubo un error al actualizar carrito"],JSON_PRETTY_PRINT);
				
				
			}else{
				
				$header = array('Content-Type: application/x-www-form-urlencoded');
				//$nuevoProducto = ['idProducto'=>$id,'descripcion'=>$descripcion,'cantidad'=>$cantidad,'precioUnitario'=>number_format($precioUnitario,2),'subtotal'=>$subtotal,'idAfiliado'=>$data[0]["idProveedor"],'nota'=>''];
				$nuevoProducto = ['idProducto'=>$id,'descripcion'=>$descripcion,'cantidad'=>$cantidad,'precioUnitario'=>number_format($precioUnitario,2),'subtotal'=>$subtotal,'idAfiliado'=>$data[0]["idProveedor"],'afiliado'=>$data[0]["afiliado"],'imagen'=>$data[0]["img"],'nota'=>''];
				$detallePedido[] = $nuevoProducto;
				$detallePedido = json_encode($detallePedido);
				$body = ['detallePedido' =>$detallePedido];
				$response = $curl->curlPost(constant("PATHAPI") . 'v1/pedidos/pedidoTemp', $header, $body);
				if($response['error'] === false ){
					//setcookie("idSession", "20");//, time()+ (3600*16)
					$_SESSION["idSession"] = $response['data'];
					echo json_encode(["error"=>false,"message"=>"success, new",'idSession'=>$response['data'],'idCarrito'=>$idPedidoTemporal],JSON_PRETTY_PRINT);
				}else echo json_encode(["error"=>true,"message"=>"Hubo un error al registrar carrito."],JSON_PRETTY_PRINT);
			}
			
		}else echo json_encode(["error"=>true,"message"=>"Datos inconsistentes"],JSON_PRETTY_PRINT);
	}else echo json_encode(["error"=>true,"message"=>"Hubo problemas al a«Ðadir producto"],JSON_PRETTY_PRINT); 
			   
}

if (isset($_POST['eliminar']) && isset($_POST['idProducto']) && isset($_POST['idPedidoTemporal'])) {
	//$id = $_POST["idProducto"];
	$carrito = json_decode(file_get_contents(constant("PATHAPI") . 'v1/pedidos/pedidoTemp/'.$_POST['idPedidoTemporal']),true);

	if ($carrito['error']==false) {
		$idDireccion        = $carrito['data'][0]['idDireccion'];
		$usuario            = $carrito['data'][0]['usuario'];
		$afiliados          = $carrito['data'][0]['afiliados'];
		
		$detallePedido = json_decode($carrito['data'][0]['detallePedido'],true);
		//print_r($detallePedido);/
		if (count($detallePedido)>0) {
			foreach ($detallePedido as $key => $val) {
				if ($val['idProducto']==$_POST['idProducto']) {
					unset($detallePedido[$key]);
				}
			}
			/*for ($i=0; $i < count($detallePedido); $i++) { 
				if (isset($detallePedido[$i]) && $detallePedido[$i]['idProducto']==$_POST['idProducto']) {
					unset($detallePedido[$i]);
					break;
				}
			}*/
		}
		
		$detallePedido = json_encode($detallePedido);
		$header = array('Content-Type: application/x-www-form-urlencoded');    
		$body = array("idPedido" => $_POST['idPedidoTemporal'], "detallePedido" => $detallePedido,"idDireccion" => $idDireccion,"usuario" => $usuario,"afiliados" => $afiliados,);
		$curl = new newCurl();
		$response = $curl->curlPut(constant("PATHAPI") . 'v1/pedidos/pedidoTemp', $header, $body);
		
		if($response['error'] == false) echo json_encode(["error"=>false,"message"=>"success",'idCarrito'=>$_POST['idPedidoTemporal']],JSON_PRETTY_PRINT);
		else echo json_encode(["error"=>true,"message"=>"Error, no se elimino producto",'idCarrito'=>$_POST['idPedidoTemporal']],JSON_PRETTY_PRINT);

		
	}else echo json_encode(["error"=>true,"message"=>"Hubo problemas al eliminar producto, no se encontro «Ðosta"],JSON_PRETTY_PRINT); 
}

?>












<?php
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
if (!isset($_SESSION)) {
	session_start();
}
include_once("../src/class/curl.php");
include_once("../config/setting.php");
if (isset($_POST) && isset($_POST["id"])) {
	//$idSession = ;
	$id = $_POST["id"];
	$descripcion = $_POST["descripcion"];
	$cantidad = $_POST["cantidad"];
	$precioUnitario = $_POST["precioUnitario"];
	//echo $precioUnitario;
	$subtotal = number_format($cantidad * $precioUnitario,2);
	//$total = $_POST["total"];
	
	$item = json_decode(file_get_contents(constant("PATHAPI").'v1/public/getItemDetalle/'.trim($id)),true);

	if ($item["error"] === false) {

		$data = $item["data"];
		//print_r($data);
		if ($data[0]["idProducto"] == $id && $data[0]["precioUnitario"] == $precioUnitario && $cantidad>0) {
			
			//$subtotal = number_format($cantidad*$precioUnitario,2);
			
			$idPedidoTemporal=0;
			if (isset($_COOKIE["idSession"]) ) {//&& is_numeric($_COOKIE["idSession"])
				$idPedidoTemporal = $_COOKIE["idSession"];   
			}elseif(isset($_SESSION["idSession"]) && $_SESSION["idSession"]!=""){
				$idPedidoTemporal=$_SESSION["idSession"];
			}
			
			//echo $idPedidoTemporal;
			$carrito = json_decode(file_get_contents(constant("PATHAPI") . 'v1/pedidos/pedidoTemp/'.$idPedidoTemporal),true);
			//print_r($carrito);
			$curl = new newCurl();
			if ($carrito['error']===false) {
				$idPedidoTemporal   = $carrito['data'][0]['idPedido'];
				$idDireccion        = $carrito['data'][0]['idDireccion'];
				$usuario            = $carrito['data'][0]['usuario'];
				$afiliados          = $carrito['data'][0]['afiliados'];

				$detallePedido = [];
				$detallePedido[] = json_decode($carrito['data'][0]['detallePedido'],true);
				print_r($detallePedido);
				$actualizado = 'false';
				if (is_array($detallePedido)) {
					for ($i=0; $i < count($detallePedido); $i++) { 
						if ($detallePedido[$i]['idProducto']==$id) {
							$cantidad = $cantidad + $detallePedido[$i]['cantidad'];
							$actualizado = $i;
							break;
						}
					}
				}
					
				//$nuevoProducto = ['idProducto'=>$id,'descripcion'=>$descripcion,'cantidad'=>$cantidad,'precioUnitario'=>number_format($precioUnitario,2),'subtotal'=>$subtotal,'idAfiliado'=>$data[0]["idProveedor"],'nota'=>''];
				$nuevoProducto = ['idProducto'=>$id,'descripcion'=>$descripcion,'cantidad'=>$cantidad,'precioUnitario'=>number_format($precioUnitario,2),'subtotal'=>$subtotal,'idAfiliado'=>$data[0]["idProveedor"],'afiliado'=>$data[0]["afiliado"],'imagen'=>$data[0]["img"],'nota'=>''];
				if ($actualizado === false) $detallePedido[] = $nuevoProducto;
				else $detallePedido[$actualizado] = $nuevoProducto;
				
				$header = array('Content-Type: application/x-www-form-urlencoded');    
				$body = array("idPedido" => $idPedidoTemporal, "detallePedido" => json_encode($detallePedido),"idDireccion" => $idDireccion,"usuario" => $usuario,"afiliados" => $afiliados,);
				$response = $curl->curlPut(constant("PATHAPI") . 'v1/pedidos/pedidoTemp', $header, $body);
				if(isset($response['error']) && $response['error'] === false) echo json_encode(["error"=>false,"message"=>$detallePedido,'idCarrito'=>$idPedidoTemporal],JSON_PRETTY_PRINT);
				else echo json_encode(["error"=>true,"message"=>"Hubo un error al actualizar carrito, carrito ya existe"],JSON_PRETTY_PRINT);
				
				
			}else{
				
				$header = array('Content-Type: application/x-www-form-urlencoded');
				//$nuevoProducto = ['idProducto'=>$id,'descripcion'=>$descripcion,'cantidad'=>$cantidad,'precioUnitario'=>number_format($precioUnitario,2),'subtotal'=>$subtotal,'idAfiliado'=>$data[0]["idProveedor"],'nota'=>''];
				$nuevoProducto = ['idProducto'=>$id,'descripcion'=>$descripcion,'cantidad'=>$cantidad,'precioUnitario'=>number_format($precioUnitario,2),'subtotal'=>$subtotal,'idAfiliado'=>$data[0]["idProveedor"],'afiliado'=>$data[0]["afiliado"],'imagen'=>$data[0]["img"],'nota'=>''];
				$detallePedido = [];
				$detallePedido = $nuevoProducto;
				//$detallePedido = json_encode($detallePedido);
				$body = ['detallePedido' =>json_encode($detallePedido)];
				$response = $curl->curlPost(constant("PATHAPI") . 'v1/pedidos/pedidoTemp', $header, $body);
				if($response['error'] === false ){
					//setcookie("idSession", "20");//, time()+ (3600*16)
					$_SESSION["idSession"] = $response['data'];
					echo json_encode(["error"=>false,"message"=>"success, new",'idSession'=>$response['data'],'idCarrito'=>$idPedidoTemporal],JSON_PRETTY_PRINT);
				}else echo json_encode(["error"=>true,"message"=>"Hubo un error al registrar carrito."],JSON_PRETTY_PRINT);
			}
			
		}else echo json_encode(["error"=>true,"message"=>"Datos inconsistentes"],JSON_PRETTY_PRINT);
	}else echo json_encode(["error"=>true,"message"=>"Hubo problemas al aÃ±adir producto"],JSON_PRETTY_PRINT); 
			   
}


/*if (isset($_GET) && isset($_GET["id"])) {
	//$idSession = ;
	$id = $_GET["id"];
	$descripcion = $_GET["descripcion"];
	$cantidad = $_GET["cantidad"];
	$precioUnitario = $_GET["precioUnitario"];
	$subtotal = number_format($cantidad*$precioUnitario,2);
	//$total = $_GET["total"];
	
	$item = json_decode(file_get_contents(constant("PATHAPI").'v1/public/getItemDetalle/'.trim($id)),true);

	if ($item["error"] === false) {

		$data = $item["data"];
		//print_r($data);
		if ($data[0]["idProducto"] == $id && $data[0]["precioUnitario"] == $precioUnitario && $cantidad>0) {
			
			//$subtotal = number_format($cantidad*$precioUnitario,2);
			
			$idPedidoTemporal=0;
			if (isset($_COOKIE["idSession"]) ) {//&& is_numeric($_COOKIE["idSession"])
				$idPedidoTemporal = $_COOKIE["idSession"];   
			}elseif(isset($_SESSION["idSession"]) && $_SESSION["idSession"]!=""){
				$idPedidoTemporal=$_SESSION["idSession"];
			}
			
			//echo $idPedidoTemporal;
			$carrito = json_decode(file_get_contents(constant("PATHAPI") . 'v1/pedidos/pedidoTemp/'.$idPedidoTemporal),true);
			//print_r($carrito);
			$curl = new newCurl();
			if (isset($carrito['error']) && $carrito['error']===false) {
				$idPedidoTemporal   = $carrito['data'][0]['idPedido'];
				$idDireccion        = $carrito['data'][0]['idDireccion'];
				$usuario            = $carrito['data'][0]['usuario'];
				$afiliados          = $carrito['data'][0]['afiliados'];

				$detallePedido = [];
				$detallePedido = $carrito['data'][0]['detallePedido'];
				//print_r($detallePedido);
				$actualizado = false;
				if (is_array($detallePedido)) {
					for ($i=0; $i < count($detallePedido); $i++) { 
						if ($detallePedido[$i]['idProducto']==$id) {
							$cantidad = $cantidad + $detallePedido[$i]['cantidad'];
							$actualizado = $i;
							break;
						}
					}
				}
					
				//$nuevoProducto = ['idProducto'=>$id,'descripcion'=>$descripcion,'cantidad'=>$cantidad,'precioUnitario'=>number_format($precioUnitario,2),'subtotal'=>$subtotal,'idAfiliado'=>$data[0]["idProveedor"],'nota'=>''];
				$nuevoProducto = [];
				$nuevoProducto = ['idProducto'=>$id,'descripcion'=>$descripcion,'cantidad'=>$cantidad,'precioUnitario'=>number_format($precioUnitario,2),'subtotal'=>$subtotal,'idAfiliado'=>$data[0]["idProveedor"],'afiliado'=>$data[0]["afiliado"],'imagen'=>$data[0]["img"],'nota'=>''];
				//var_dump($nuevoProducto);
				//var_dump($detallePedido);
				if (!$actualizado) $detallePedido = $nuevoProducto;
				else $detallePedido[$actualizado] = $nuevoProducto;
				
				$header = array('Content-Type: application/x-www-form-urlencoded');    
				$body = array("idPedido" => $idPedidoTemporal, "detallePedido" => json_encode($detallePedido),"idDireccion" => $idDireccion,"usuario" => $usuario,"afiliados" => $afiliados,);
				$response = $curl->curlPut(constant("PATHAPI") . 'v1/pedidos/pedidoTemp', $header, $body);
				if(isset($response['error']) && $response['error'] === false) echo json_encode(["error"=>false,"message"=>$detallePedido,'idCarrito'=>$idPedidoTemporal],JSON_PRETTY_PRINT);
				else echo json_encode(["error"=>true,"message"=>"Hubo un error al actualizar carrito, carrito ya existe"],JSON_PRETTY_PRINT);
				
				
			}else{
				
				$header = array('Content-Type: application/x-www-form-urlencoded');
				//$nuevoProducto = ['idProducto'=>$id,'descripcion'=>$descripcion,'cantidad'=>$cantidad,'precioUnitario'=>number_format($precioUnitario,2),'subtotal'=>$subtotal,'idAfiliado'=>$data[0]["idProveedor"],'nota'=>''];
				$nuevoProducto = ['idProducto'=>$id,'descripcion'=>$descripcion,'cantidad'=>$cantidad,'precioUnitario'=>number_format($precioUnitario,2),'subtotal'=>$subtotal,'idAfiliado'=>$data[0]["idProveedor"],'afiliado'=>$data[0]["afiliado"],'imagen'=>$data[0]["img"],'nota'=>''];
				$detallePedido[] = $nuevoProducto;
				$detallePedido = json_encode($detallePedido);
				$body = ['detallePedido' =>$detallePedido];
				$response = $curl->curlPost(constant("PATHAPI") . 'v1/pedidos/pedidoTemp', $header, $body);
				
				if($response['error'] === false ){
					//setcookie("idSession", "20");//, time()+ (3600*16)
					$_SESSION["idSession"] = $response['data'];
					echo json_encode(["error"=>false,"message"=>"success, new",'idSession'=>$response['data'],'idCarrito'=>$idPedidoTemporal],JSON_PRETTY_PRINT);
				}else echo json_encode(["error"=>true,"message"=>"Hubo un error al registrar carrito."],JSON_PRETTY_PRINT);
			}
			
		}else echo json_encode(["error"=>true,"message"=>"Datos inconsistentes"],JSON_PRETTY_PRINT);
	}else echo json_encode(["error"=>true,"message"=>"Hubo problemas al aÃ±adir producto"],JSON_PRETTY_PRINT); 
			   
}
*/




/*if (isset($_POST['eliminar']) && isset($_POST['idProducto']) && isset($_POST['idPedidoTemporal'])) {
	//$id = $_POST["idProducto"];
	$carrito = json_decode(file_get_contents(constant("PATHAPI") . 'v1/pedidos/pedidoTemp/'.$_POST['idPedidoTemporal']),true);

	if ($carrito['error']==false) {
		$idDireccion        = $carrito['data'][0]['idDireccion'];
		$usuario            = $carrito['data'][0]['usuario'];
		$afiliados          = $carrito['data'][0]['afiliados'];
		
		$detallePedido = json_decode($carrito['data'][0]['detallePedido'],true);
		//print_r($detallePedido);/
		if (count($detallePedido)>0) {
			foreach ($detallePedido as $key => $val) {
				if ($val['idProducto']==$_POST['idProducto']) {
					unset($detallePedido[$key]);
				}
			}
			/*for ($i=0; $i < count($detallePedido); $i++) { 
				if (isset($detallePedido[$i]) && $detallePedido[$i]['idProducto']==$_POST['idProducto']) {
					unset($detallePedido[$i]);
					break;
				}
			}*/
		/*}
		
		$detallePedido = json_encode($detallePedido);
		$header = array('Content-Type: application/x-www-form-urlencoded');    
		$body = array("idPedido" => $_POST['idPedidoTemporal'], "detallePedido" => $detallePedido,"idDireccion" => $idDireccion,"usuario" => $usuario,"afiliados" => $afiliados,);
		$curl = new newCurl();
		$response = $curl->curlPut(constant("PATHAPI") . 'v1/pedidos/pedidoTemp', $header, $body);
		
		if($response['error'] == false) echo json_encode(["error"=>false,"message"=>"success",'idCarrito'=>$_POST['idPedidoTemporal']],JSON_PRETTY_PRINT);
		else echo json_encode(["error"=>true,"message"=>"Error, no se elimino producto",'idCarrito'=>$_POST['idPedidoTemporal']],JSON_PRETTY_PRINT);

		
	}else echo json_encode(["error"=>true,"message"=>"Hubo problemas al eliminar producto, no se encontro Ã±osta"],JSON_PRETTY_PRINT); 
}
*/
?>
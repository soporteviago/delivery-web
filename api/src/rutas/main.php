<?php 

use \Psr\Http\Message\ServerRequestInterface as Request;
use \Psr\Http\Message\ResponseInterface as Response;

$app = new \Slim\App;

require_once '../src/config/db.php';
require_once '../src/config/pdo.php';
require_once "../src/class/jwt.php";
require_once "../src/class/mailer.php";
require_once "../src/class/curl.php";
require_once "../src/class/notification.php";
require_once "../src/class/incidencias.php";


require_once "../src/class/test.php";

require '../src/class/items.php';
require '../src/class/usuarios.php';
require '../src/class/afiliado.php';
require '../src/class/pedidos.php';
require '../src/class/repartidores.php';
require '../src/class/personal.php';

require '../src/class/adminUsuario.php';
require '../src/class/adminItems.php';
require '../src/class/adminAdicionales.php';
require '../src/class/adminAfiliados.php';
require '../src/class/adminPedidos.php';




//Ruta corta

$app->get('/public/categorias', function(Request $request, Response $response){
	$item = new Item();
	return $response->withJson($item->getCategories());
});



$app->get('/public/masVendidos', function(Request $request, Response $response){
	$item = new Item();
	return $response->withJson($item->masVendidos());
	//echo $item->masVendidos();
});
$app->get('/public/principalesAfiliados', function(Request $request, Response $response){
	$afiliado = new Afiliado();
	return $response->withJson($afiliado->principales());
});

$app->get('/public/buscarItems/{buscar}', function(Request $request, Response $response){
	$texto = $request->getAttribute("buscar");
	$texto = strtoupper($texto);
	$item = new Item();
	echo $item->buscarItems($texto);
});

$app->get('/public/buscarAfiliados/{buscar}', function(Request $request, Response $response){
	$texto = $request->getAttribute("buscar");
	$items = new Item();
	echo $items->buscarAfiliados($texto);
});
$app->get('/public/getItemDetalle/{id}', function(Request $request, Response $response){
	$id = $request->getAttribute("id");
	$items = new Item();
	return $response->withJson($items->getItemDetail($id));
	
});


$app->get('/public/portada', function(Request $request, Response $response){
	$item = new Item();
	return $response->withJson($item->bannerPrincipal());
	//echo $item->masVendidos();
});

$app->get('/public/banner', function(Request $request, Response $response){
	$items = new Item();
	$lista = ['food-or-culinary-ads-banner-template-illustration-with-realistic-burger-chilli-plate-and-cover-food-vector.jpg','comida-china-tipica.jpg'];
	return $response->withJson($lista);
});

//Ruta corta


/*$app->get('/public/all', function(Request $request, Response $response){
	$item = new Item();
	//echo "string";
	print_r( $item->proveedoresXCat(1));
});

//---------------------------------------------------------------------------------------------------------------------------------
$app->get('/public/byCat', function(Request $request, Response $response){
	$items = new Items();
	echo $items->proveedoresXCat(1);
});*/


/**
 *  --------------------------------------- productos -------------------------
 * 
 * */




/**
 *  ---------------------------------USUARIOS
 * 
 * 
 * 
 */
$app->post('/usuarios/login', function(Request $request, Response $response){
	
	$body = $request->getParsedBody();
	$usuario = new Usuarios();
	//return var_dump($body);
	echo $usuario->login($body);
});



$app->get('/token/update/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$usuario = new Usuarios();
	return $response->withJson($usuario->updateToken($token));
});


$app->post('/usuarios/nuevo', function(Request $request, Response $response){
	$body = $request->getParsedBody();
	$usuario = new Usuarios();
	return $response->withJson($usuario->nuevo($body));
});

$app->post('/usuarios/loginPos/{token}', function(Request $request, Response $response){
    $token =$request->getAttribute('token');
	$body = $request->getParsedBody();
	$usuario = new Usuarios();
	return $response->withJson($usuario->loginPos($body,$token));
});

$app->post('/usuarios/confirmar', function(Request $request, Response $response){
    
    /*/return $response->withJson(getJoinable());
	$token =    $request->getParam('token');
	$body =     $request->getParsedBody();
	
	//return $response->withJson($body);
	$auth = new Auth($token);
	$jwtRes = $auth->checkInToken($token);
	//print_r($body);
	if (!$jwtRes["error"]) {*/
		$body = $request->getParsedBody();
		$usuario = new Usuarios();
			return $response->withJson($usuario->confirmar($body));
		/*$dataToken = $auth->getDataToken();
		if ($dataToken["email"] == $body["email"]) {

			$body["token"] = $jwtRes["token"];
			$usuario = new Usuarios();
			return $response->withJson($usuario->confirmar($body));
			//echo $usuario->confirmar($body);
		}else{
			$res =  array("error"=> true,"token"=> "","message"=>"Datos alterados");
			return $response->withJson($res);
			//echo json_encode($res,JSON_PRETTY_PRINT);
		}*/
	/*}else{
	    //print_r($body);
	    return $response->withJson($jwtRes);
		//return json_encode($jwtRes,JSON_PRETTY_PRINT);
	}*/
});


$app->put('/usuarios/actualizar/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$usuario = new Usuarios();
	
	return $response->withJson($usuario->modificar($body,$token));
});



//registerTokenFcm



$app->put('/usuarios/cambiar-contrasena/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$usuario = new Usuarios();
	return $response->withJson($usuario->modificarPassword($body,$token));
});

$app->post('/usuarios/recuperar-cuenta', function(Request $request, Response $response){
	$body =     $request->getParsedBody();
	$usuario = new Usuarios();
	return $response->withJson($usuario->recoveryAccount($body));
});
$app->post('/usuarios/recuperar-clave/{token}', function(Request $request, Response $response){
    $token =    $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$usuario = new Usuarios();
	return $response->withJson($usuario->recoveryPassword($body,$token));
});



$app->post('/usuarios/imagenPerfil/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$usuario = new Usuarios();
	return $response->withJson($usuario->updateAvatar($body,$token));
});
$app->get('/usuarios/imagenPerfil/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	//echo $token;
	$usuario = new Usuarios();
	return $response->withJson($usuario->getAvatar($body,$token));
});


$app->get('/usuarios/pedidosEnProceso/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	//$idDireccion =    $request->getAttribute('idDireccion');
	//$body =     $request->getParsedBody();
	//print_r($token);
	$usuario = new Usuarios();
	return $response->withJson($usuario->pedidosEnProceso($token));
});


$app->get('/usuarios/pedidosEntregados/{pagina}/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$pagina =   $request->getAttribute('pagina');
	//$idDireccion =    $request->getAttribute('idDireccion');
	//$body =     $request->getParsedBody();
	//print_r($body);
	$usuario = new Usuarios();
	return $response->withJson($usuario->pedidosEntregados($pagina,$token));
});







$app->post('/usuarios/nuevaDireccion/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$body =     $request->getParsedBody();
	//print_r($body);
	$usuario = new Usuarios();
	return $response->withJson($usuario->nuevaDireccion($body,$token));
	
});
$app->get('/usuarios/direccion/{idDireccion}', function(Request $request, Response $response){
	//$token =    $request->getAttribute('token');
	$idDireccion =    $request->getAttribute('idDireccion');
	//$body =     $request->getParsedBody();
	//print_r($body);
	$usuario = new Usuarios();
	return $response->withJson($usuario->getDireccion($idDireccion));
});

$app->delete('/usuarios/direccion-eliminar/{idDireccion}/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$idDireccion =    $request->getAttribute('idDireccion');
	$usuario = new Usuarios();
	return $response->withJson($usuario->deleteAddress($idDireccion,$token));
});
$app->get('/usuarios/direcciones/{idUsuario}', function(Request $request, Response $response){
	//$token =    $request->getAttribute('token');
	$idUsuario =    $request->getAttribute('idUsuario');
	$usuario = new Usuarios();
	return $response->withJson($usuario->getDirecciones($idUsuario));
	
});

$app->get('/usuarios/checkEmail/{email}', function(Request $request, Response $response){
	$email = $request->getAttribute("email");
	$usuario = new Usuarios();
	//echo $email;
	return $response->withJson($usuario->verificarXemail($email));
});






/*----------------------------------   PEDIDOS    ----------------------------------*/

$app->get('/pedidos/pedidoTemp/{idPedido}', function(Request $request, Response $response){
	$idPedido =    $request->getAttribute('idPedido');
	//$body =     $request->getParsedBody();
	//print_r($body);
	$pedidos = new Pedidos();
	return $response->withJson($pedidos->getPedidoTemp($idPedido));
	
});



$app->get('/pedidos/pedidoDetalle/{token}/{pedido}', function(Request $request, Response $response){
	$pedido =    $request->getAttribute('pedido');
	$token =    $request->getAttribute('token');

	$pedidos = new Pedidos();
	
	return $response->withJson($pedidos->getPedidoDetalle(["pedido"=>$pedido],$token));
	
});


$app->get('/pedidos/pedidosEntregados/{idUsuario}/{token}', function(Request $request, Response $response){
	$idUsuario =    $request->getAttribute('idUsuario');
	$token =    $request->getAttribute('token');
	$pedidos = new Pedidos();
	return $response->withJson($pedidos->getPedidosEntregados($idUsuario, $token));
	
});


$app->get('/pedidos/pedidosEnProceso/{token}/{idUsuario}', function(Request $request, Response $response){
	$idUsuario =    $request->getAttribute('idUsuario');
	$token =    $request->getAttribute('token');
	$pedidos = new Pedidos();
	return $response->withJson($pedidos->getPedidosEnProceso($idUsuario, $token));
	
});



$app->post('/pedidos/pedidoTemp', function(Request $request, Response $response){
	$body =     $request->getParsedBody();
	//print_r($body);
	$pedidos = new Pedidos();
	return $response->withJson($pedidos->insertPedidoTemp($body));
	
});
$app->put('/pedidos/pedidoTemp', function(Request $request, Response $response){
	$body =     $request->getParsedBody();
	//print_r($body);
	$pedidos = new Pedidos();
	return $response->withJson($pedidos->putPedidoTemp($body));
	
});





$app->post('/pedidos/nuevo/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$body =     $request->getParsedBody();
	//print_r($body);
	$pedidos = new Pedidos();
	return $response->withJson($pedidos->insertPedido($body,$token));
});


/**                   PEDIDOS DESDE LA APP                                 ***/
$app->post('/pedidos/nuevo2/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$body =     $request->getParsedBody();
	//print_r($body);
	$pedidos = new Pedidos();
	return $response->withJson($pedidos->insertPedido2($body,$token));
});


$app->post('/pedidos/costo_envio/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$idDireccion =    $request->getParam('idDireccion');
	$detalle =    $request->getParam('detalle');
	//$body =     $request->getParsedBody();
	//print_r($detalle);
	$pedidos = new Pedidos();
	return $response->withJson($pedidos->calculoEnvio($idDireccion,$detalle,$token));
});


$app->post('/pedidos/validarDetalle/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$detalle =    $request->getParam('detalle');
	$pedidos = new Pedidos();
	
	echo $pedidos->validarDetalle($detalle);
	//echo $detalle;
	//print_r()
	//return $response->withJson($pedidos->validarDetalle($detalle));
	
});


/**
 *  implenetado en APP
 *  
 */
$app->get('/pedidos/enProceso/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$pedidos = new Pedidos();
	return $response->withJson($pedidos->getEnProceso($token));
	
});

/**
 *  implenetado en APP
 *  
 */
$app->get('/pedidos/entregados/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$pedidos = new Pedidos();
	return $response->withJson($pedidos->getEntregados($token));
	
});



$app->get('/pedidos/buscar/{pedido}/{token}', function(Request $request, Response $response){
	$pedido =    $request->getAttribute('pedido');
	$token =    $request->getAttribute('token');
	$pedidos = new Pedidos();
	return $response->withJson($pedidos->buscarPedido($pedido,$token));
	
});










/*----------------------------------   REPARTIDORES    ----------------------------------*/




$app->post('/repartidor/nuevaSolicitud', function(Request $request, Response $response){
	$body =     $request->getParsedBody();
	//print_r($body);
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->nuevaSolicitud($body));
	
});

$app->post('/repartidor/aceptarSolicitud/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->confirmarSolicitud($body,$token));
	
});

$app->get('/repartidor/solicitudes/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->getSolicitudes($token));
	
});

$app->post('/repartidor/denegarSolicitud/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->denegarSolicitud($body,$token));
});

$app->post('/repartidor/login', function(Request $request, Response $response){
	$usuario =     $request->getParam('usuario');
	$password =     $request->getParam('password');
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->login($usuario,$password));
});

$app->post('/repartidor/loginPos/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body =     $request->getParsedBody();
	//print_r($body);
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->loginPos($body,$token));
	
});

$app->post('/repartidor/pedidosEnEspera/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body =     $request->getParsedBody();
	//print_r($body);
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->en_espera($body,$token));
	
});

$app->post('/repartidor/asignarPedido/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body =     $request->getParsedBody();
	//echo "hola";
	//var_dump($body);
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->asignarPedido($body,$token));
	
});

$app->get('/repartidor/pedidosEnProceso/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	//$idRepartidor =  $request->getAttribute('id');
	//print_r($body);
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->getEnProceso($token));
	
});


// CLass Repartidor
$app->post('/pedido/entregado/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->entregaPedido($body,$token));
	
});


$app->get('/repartidor/pedidosEntregados/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->pedidosEntregados($token));
	
});



$app->get('/repartidor/vehiculos/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->vehiculos($token));
	
});

$app->post('/repartidor/registrarVehiculo/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->registrarVehiculo($body,$token));
	
});


/**
 *  numero pedido, afiliado 
 * 
 */
$app->post('/repartidor/recepcionar/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->recepcionPedido($body,$token));
	
});


$app->get('/repartidor/resumen/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->resumen($token));
	
});


$app->put('/repartidor/actualizarTelefonos/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->setTelefono($body,$token));
	
});

$app->put('/repartidor/cancelacionPago/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->updateFechaPago($body,$token));
	
});


$app->get('/repartidor/lista/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->getRepartidores($token));
	
});

$app->put('/repartidor/cambiarEstado/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->updateState($body,$token));

});

$app->post('/repartidor/registrarFechaReg/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->updateState($body,$token));
});


$app->post('/repartidor/subirFoto/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body =     $request->getParsedBody();
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->uploadImage($body,$token));
	
});

//-------------------------- repartidor V2 ---------------------------------------//
$app->get('/repartidor/pedidos/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$repartidor = new Repartidor();
	return $response->withJson($repartidor->orders($token));
	
});






/*----------------------------------AFILIADOS----------------------------------*/


$app->post('/afiliado/login', function(Request $request, Response $response){
	$body = $request->getParsedBody();
	$afiliado = new Afiliado();
	return $response->withJson($afiliado->login($body));
});

$app->post('/afiliado/loginPos/{token}', function(Request $request, Response $response){
    $token = $request->getAttribute("token");
	$body = $request->getParsedBody();
	$afiliado = new Afiliado();
	return $response->withJson($afiliado->loginPos($body,$token));
});



$app->post('/afiliados/nuevaSolicitud', function(Request $request, Response $response){
	$body = $request->getParsedBody();
	//echo print_r($body);
	$afiliado = new Afiliado();
	return $response->withJson($afiliado->nuevaSolicitud($body));
	//echo $afiliado->nuevaSolicitud($body);
});
$app->get('/public/getAfiliado/{id}', function(Request $request, Response $response){
	$id = $request->getAttribute("id");
	$afiliado = new Afiliado();
	return $response->withJson($afiliado->getAfiliado($id));
});

$app->get('/afiliado/direccion/{idAfiliado}', function(Request $request, Response $response){
	$idAfiliado = $request->getAttribute("idAfiliado");
	$afiliado = new Afiliado();
	return $response->withJson($afiliado->getAfiliadoDireccion($idAfiliado));
	//echo $afiliado->getAfiliadoDireccion($idAfiliado);
});
$app->get('/afiliado/pedidos/{token}', function(Request $request, Response $response){
	
	$token = $request->getAttribute("token");
	$afiliado = new Afiliado();
	//print_r ($afiliado->pedidos($idAfiliado,$token));
	return $response->withJson($afiliado->pedidos($token));
	
});




$app->post('/afiliado/procesar/{token}', function(Request $request, Response $response){
    $token = $request->getAttribute("token");
	$body = $request->getParsedBody();
	$afiliado = new Afiliado();
	return $response->withJson($afiliado->recepcionarPedido($body,$token));
	
});



$app->post('/afiliado/pedido-preparado/{token}', function(Request $request, Response $response){
    $token = $request->getAttribute("token");
	$body = $request->getParsedBody();
	$afiliado = new Afiliado();
	return $response->withJson($afiliado->pedidoPreparado($body,$token));
	
});



$app->post('/afiliado/nuevoProducto/{token}', function(Request $request, Response $response){
    $token = $request->getAttribute("token");
	$body = $request->getParsedBody();
	$item = new Item();
	//print_r($body);
	return $response->withJson($item->setProducto($body,$token));
	
});
$app->put('/afiliado/cancelar-pedido/{token}', function(Request $request, Response $response){
    $token = $request->getAttribute("token");
	$body = $request->getParsedBody();
	$afiliado = new Afiliado();
	return $response->withJson($afiliado->cancelOrder($body,$token));
	
});




//------------ LISTA DE PRODUCTOS------------

$app->get('/afiliado/productos/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute("token");
	$item = new Item();
	return $response->withJson($item->getItems($token));
});



// ------------- ELIMINAR PRODUCTO
$app->put('/afiliado/eliminar-producto/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body  = $request->getParsedBody();
	$afiliados = new Afiliado();
	return $response->withJson($afiliados->removeItem($body,$token));
});



//-------------------- 
$app->put('/afiliado/cambiar-telefonos/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body  = $request->getParsedBody();
	$afiliados = new Afiliado();
	return $response->withJson($afiliados->updatePhones($body,$token));
});




$app->get('/afiliado/notificar/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute("token");
	$afiliado = new Afiliado();
	return $response->withJson($afiliado->notificationPush($token));
	
});

$app->get('/afiliado/pedidosAtendidos/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute("token");
	$afiliado = new Afiliado();
	return $response->withJson($afiliado->pedidosTerminados($token));
	
});


$app->get('/afiliado/resumen/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute("token");
	$afiliado = new Afiliado();
	return $response->withJson($afiliado->resumen($token));
	
});













/* ------------------------------------- PERSONAL-----------------------------*/

$app->post('/personal/nuevaSolicitud', function(Request $request, Response $response){
	$body = $request->getParsedBody();
	//echo print_r($body);
	$personal = new Personal();
	return $response->withJson($personal->nuevaSolicitud($body));
});

$app->post('/personal/nuevo', function(Request $request, Response $response){
	$body = $request->getParsedBody();
	//echo print_r($body);
	$personal = new Personal();
	return $response->withJson($personal->nuevo($body));
});


$app->post('/personal/nuevoTaxi', function(Request $request, Response $response){
	$body = $request->getParsedBody();
	$personal = new Personal();
	return $response->withJson($personal->nuevoTaxi($body));
});




/**
 *  -------- solicitudes ADMIN ----------------------
 */
 
 
$app->post('/admin/login', function(Request $request, Response $response){
	$server = 	$request->getParam("server");
	$afiliado = $request->getParam("afiliado");
	$user = 	$request->getParam("email");
	$password = $request->getParam("password");
	
	        //$password = base64_decode($password);
	$usuario = new UsuarioAdmin();
	return $response->withJson($usuario->login(["ruc"=> $afiliado,"email"=>$user,"password"=>$password,"server"=>$server]));
});

$app->post('/admin/setItem/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body = $request->getParsedBody();//$request->getBody()->getContents();//
	$items = new AdminItems();
	return $response->withJson($items->setProducto($body,$token));
	//echo $token;
		
});



$app->post('/recibo/generar/{token}', function(Request $request, Response $response){
    $token = $request->getAttribute('token');
	$body = $request->getParsedBody();
	//print_r($body);
	$adicionales = new AdminAdicionales();
	return $response->withJson($adicionales->generarRecibo($body, $token));
	
});

$app->post('/recibo/confirmar/{token}', function(Request $request, Response $response){
    $token = $request->getAttribute('token');
	$body = $request->getParsedBody();
	//print_r($body);
	$adicionales = new AdminAdicionales();
	//return json_encode($body);
	return $response->withJson($adicionales->guardarRecibo($body, $token));
	
});

$app->post('/recibo/guardarPdf/{token}', function(Request $request, Response $response){
    $token = $request->getAttribute('token');
	$body = $request->getParsedBody();
	
	$adicionales = new AdminAdicionales();
	
	return $response->withJson($adicionales->almacenarRecibo($body, $token));
	
});



$app->post('/contacto/nuevo', function(Request $request, Response $response){
	$body = $request->getParsedBody();
	//print_r($body);
	$adicionales = new AdminAdicionales();
	return $response->withJson($adicionales->contacto($body));
	
});
$app->get('/contacto/solicitudes/{token}', function(Request $request, Response $response){
    $token = $request->getAttribute('token');
	$adicionales = new AdminAdicionales();
	return $response->withJson($adicionales->getContacto($body));
});

$app->post('/contacto/respuesta/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body = $request->getParsedBody();//$request->getBody()->getContents();//
	$adicionales = new AdminAdicionales();
	return $response->withJson($adicionales->contactoRespuesta($body,$token));
});






$app->post('/reclamo/nuevo', function(Request $request, Response $response){
	//$token = $request->getAttribute('token');
	$body = $request->getParsedBody();//$request->getBody()->getContents();//
	$adicionales = new AdminAdicionales();
	return $response->withJson($adicionales->reclamoNuevo($body));
	//echo $token;
		
});
$app->get('/reclamo/lista/{token}', function(Request $request, Response $response){
    $token = $request->getAttribute('token');
	$adicionales = new AdminAdicionales();
	return $response->withJson($adicionales->getReclamos($token));
});
$app->post('/reclamo/respuesta/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body = $request->getParsedBody();//$request->getBody()->getContents();//
	$adicionales = new AdminAdicionales();
	return $response->withJson($adicionales->reclamoRespuesta($body,$token));
});




$app->get('/admin/resumen/{token}', function(Request $request, Response $response){
    $token = $request->getAttribute('token');
	$adicionales = new AdminAdicionales();
	return $response->withJson($adicionales->resumen($token));
});




/** 
 * inserta producto desde la web, solo pagina web
 * 
 */
$app->post('/admin/setItemW/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body = $request->getParsedBody();//$request->getBody()->getContents();//
	$items = new AdminItems();
	return $response->withJson($items->setProductoWeb($body,$token));
	//echo $token;
		
});


$app->put('/admin/updateItem/{token}', function(Request $request, Response $response){
    $token = $request->getAttribute('token');
	$body = $request->getParsedBody();
	$items = new AdminItems();
	return $response->withJson($items->putProducto($body,$token));
});

$app->post('/admin/setCategoria/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body = $request->getParsedBody();
	$items = new AdminItems();
	return $response->withJson($items->setCategoria($body,$token));	
});

$app->post('/admin/setMejorValorados/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body = $request->getParsedBody();
	$items = new AdminItems();
	return $response->withJson($items->setMejorValorados($body,$token));	
});

$app->post('/admin/setBanner/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body = $request->getParsedBody();
	$adicionales = new AdminAdicionales();
	return $response->withJson($adicionales->setBannerImg($body,$token));	
});

$app->post('/admin/setPrincipalesAfiliados/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body = $request->getParsedBody();
	$afiliado = new Afiliado();
	return $response->withJson($afiliado->setPrincipales($body,$token));	
});

$app->put('/admin/updateCategoria/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body = $request->getParsedBody();
	$items = new AdminItems();
	return $response->withJson($items->putCategoria($body,$token));
	
	
});

$app->post('/admin/setSubcategoria/{token}', function(Request $request, Response $response){
    $token = $request->getAttribute('token');
	$body = $request->getParsedBody();
	$items = new AdminItems();
	return $response->withJson($items->setSubcategoria($body,$token));	
		//echo $items->setSubcategoria($body);
	
});

$app->put('/admin/updateSubcategoria/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body = $request->getParsedBody();
	//print_r($body);
	$items = new AdminItems();
	return $response->withJson($items->putSubcategoria($body,$token));
});

$app->post('/admin/validar', function(Request $request, Response $response){
	$server = 			$request->getParam("server");
	$token = 			$request->getParam("token");
	$items = new AdminAdicionales();
	echo $items->validarToken(["server"=> $server,"token"=> $token]);
});

$app->get('/admin/getItemsByAfiliado/{idAfiliado}/{token}', function(Request $request, Response $response){
	$token = 		$request->getAttribute('token');
	$afiliado = 	$request->getAttribute("idAfiliado");
	$items = new AdminItems();
	//return "aaaaaaaaaaaaaaaaaaaaaaaaaa";
	return $response->withJson($items->getItemsByAfiliado(["idProveedor"=>$afiliado,"token"=>$token]));
});

$app->get('/admin/items/{token}', function(Request $request, Response $response){
	$token = 		$request->getAttribute('token');
	$items = new AdminItems();
	return $response->withJson($items->getItems($token));
});



$app->get('/admin/itemsAfiliado/{idAfiliado}/{token}', function(Request $request, Response $response){
	$token = 		$request->getAttribute('token');
	$afiliado = 	$request->getAttribute("idAfiliado");
	$items = new AdminItems();
	//return "aaaaaaaaaaaaaaaaaaaaaaaaaa";
	return $response->withJson($items->getItemsByAfiliado(["idProveedor"=>$afiliado,"token"=>$token]));
});

$app->get('/admin/getItem/{idItem}', function(Request $request, Response $response){
	$idItem = $request->getAttribute("idItem");
	$items = new AdminItems();
	return $response->withJson($items->getItem(["id"=> $idItem]));
	//echo ( $items->getItem(["id"=> $idItem]));
});











$app->get('/admin/solicitudesPersonal/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute("token");
	$adi = new AdminAdicionales();
	//print_r($adi->solicitudesPersonal($token));
	return $response->withJson($adi->solicitudesPersonal($token));
	//echo ( $items->getItem(["id"=> $idItem]));
});

$app->get('/admin/solicitudesPersonal2/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute("token");
	$adi = new AdminAdicionales();
	return $response->withJson($adi->solicitudesPersonal2($token));
});

$app->get('/admin/solicitudesPersonal3/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute("token");
	$adi = new AdminAdicionales();
	return $response->withJson($adi->solicitudesPersonal3($token));
});

$app->put('/admin/ocultarSolicitud/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body = $request->getParsedBody();
	//print_r($body);
	$adi = new AdminAdicionales();
	return $response->withJson($adi->ocultarSolicitud($body,$token));
});



$app->get('/admin/getCategorias', function(Request $request, Response $response){
	//echo  AdminAdicionales()->getCategorias();
	$adi = new AdminAdicionales();
	return $response->withJson($adi->getCategorias());
	//echo $adi->getCategorias();
});


$app->get('/admin/getSubcategorias/{idCategoria}', function(Request $request, Response $response){
	$id = $request->getAttribute("idCategoria");
	$adi = new AdminAdicionales();
	return $response->withJson($adi->getSubcategorias($id));
	//echo $adi->getSubcategorias($id);
});
$app->get('/admin/getSubcategorias', function(Request $request, Response $response){
	$adi = new AdminAdicionales();
	return $response->withJson($adi->getSubcategorias());
	//echo $adi->getSubcategorias();
});


$app->get('/admin/getUnidadesMedidas', function(Request $request, Response $response){
	$adi = new AdminAdicionales();
	//echo "sdfsdfsdfsfdssdf";
	return $response->withJson($adi->getUnidadesMedidas());
	//echo $adi->getUnidadesMedidas();
});



/*------------------- PEDIDOS -----------------------------------------------------*/



$app->get('/admin/notificacionRepartidor/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$pedidos = new AdminPedidos();
	return $response->withJson($pedidos->repartidoresPorNotificar($token));
});

$app->get('/admin/notificacionAfiliado/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$pedidos = new AdminPedidos();
	return $response->withJson($pedidos->afiliadosPorNotificar($token));
});

$app->get('/pedidos/pendientesPago/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$pedidos = new AdminPedidos();
	return $response->withJson($pedidos->getPendientesPago($token));
	
});

$app->post('/pedidos/confirmacionPago/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$idPedido = $request->getParam("idPedido");
	$usuario =  $request->getParam("usuario");
	//echo $idPedido.$usuario;
	$pedidos = new AdminPedidos();
	return $response->withJson($pedidos->confirmacionPago($idPedido,$usuario, $token));
	
});


$app->get('/pedidos/pendientesNotificacion/{token}', function(Request $request, Response $response){
	$token =    $request->getAttribute('token');
	$pedidos = new AdminPedidos();
	return $response->withJson($pedidos->getPendientesNotificacion($token));
	
});







/* ------------------ AFILIADOS ------------------------------------------------  */



$app->get('/admin/getAfiliados/{token}', function(Request $request, Response $response){
	$token = 			$request->getAttribute('token');
	$afiliados = new AdminAfiliados();
	return $response->withJson($afiliados->getAfiliados($token));
});


$app->get('/admin/getAfiliadosMin/{token}', function(Request $request, Response $response){
	$token = 			$request->getAttribute('token');
	$afiliados = new AdminAfiliados();
	return $response->withJson($afiliados->getAfiliadosMin($token));
});



$app->post('/admin/cambiarEstadoAfiliado/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body  = $request->getParsedBody();
	$afiliados = new AdminAfiliados();
	return $response->withJson($afiliados->changeState($body,$token));
});

$app->put('/admin/actualizarAfiliado/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body  = $request->getParsedBody();
	$afiliados = new AdminAfiliados();
	//print_r($body);
	return $response->withJson($afiliados->updateAff($body,$token));
});


// CAMBIAR LOGO
$app->put('/admin/afiliadoLogo/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body  = $request->getParsedBody();
	$afiliados = new AdminAfiliados();
	//print_r($body);
	return $response->withJson($afiliados->changeLogo($body,$token));
});



// CAMBIAR BANNER
$app->put('/admin/afiliadoBanner/{token}', function(Request $request, Response $response){
	$token = $request->getAttribute('token');
	$body  = $request->getParsedBody();
	$afiliados = new AdminAfiliados();
	//print_r($body);
	return $response->withJson($afiliados->changeBanner($body,$token));
});



$app->get('/admin/afiliado/{id}/{token}', function(Request $request, Response $response){
	$token = 		$request->getAttribute('token');
    $id = 			$request->getAttribute('id');
	$afiliados = new AdminAfiliados();
	return $response->withJson($afiliados->getAfiliadoMin($id,$token));
});



$app->put('/admin/actualizarDireccion/{token}', function(Request $request, Response $response){
	$token =$request->getAttribute('token');
	$body = $request->getParsedBody();
	$afiliados = new AdminAfiliados();
	//print_r($body);
	return $response->withJson($afiliados->updateAddress($body, $token));
});
//updateDireccion

$app->get('/admin/getAfiliadosPendientes/{token}', function(Request $request, Response $response){
	$token = 			$request->getAttribute('token');
	$afiliados = new AdminAfiliados();
	return $response->withJson($afiliados->getAfiliadosSolicitud($token));
});

$app->post('/admin/confirmarAfiliado/{token}', function(Request $request, Response $response){
	$token = 			$request->getAttribute('token');
	$body = 			$request->getParsedBody();
	$afiliados = new AdminAfiliados();
	return $response->withJson($afiliados->confirmar($body,$token));
	//echo $token;
	//print_r($body);
	
});


/*$app->get('/admin/testToken/{token}', function(Request $request, Response $response){
	//$server = 			$request->getHeader('server');
	$token = 			$request->getAttribute('token');
	$afiliados = new AdminAfiliados();
	print_r($afiliados->testVerify($token));
	//echo $token;
	
});*/





/*** ----------------------------------------- INDICENDIAS -------------------------------------------**/

$app->post('/adi/incidencia', function(Request $request, Response $response){
	$body = 			$request->getParsedBody();
	$afiliado = new Afiliado();
	//print_r($body);
	return $response->withJson($afiliado->incidencia($body));
});

$app->get('/test/mail', function(Request $request, Response $response){
	$afiliados = new Test2();
	return $response->withJson($afiliados->sendmail());
});

 ?>
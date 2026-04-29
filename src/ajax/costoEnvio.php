<?php
require_once("../../config/setting.php");
if (isset($_POST['idDireccion']) && isset($_POST['key'])) {
	require_once('../class/encriptar.php');
	$key = ($_POST['key']);
	$idDireccion = $_POST['idDireccion'];
	$idAfiliados = $desencriptar($key);
	$listaAfiliados = explode('-',$idAfiliados);
	$direccionDestino = json_decode(file_get_contents(constant("PATHAPI")."v1/usuarios/direccion/".$idDireccion),true);
	$destino = urlencode($direccionDestino['data'][0]['coordenadas']);
	//var_dump($listaAfiliados);
	//echo "<br>";
	
	$costo = 0;
	$mensaje = '';
	try {
		for ($i=0; $i < count($listaAfiliados)-1; $i++) { 
			$direccionOrigen = json_decode(file_get_contents(constant("PATHAPI")."v1/afiliado/direccion/".$listaAfiliados[$i]),true);
			if ($direccionOrigen['error'] === true) throw new Exception("Error en direccion de afiliado");
			$origen = urlencode($direccionOrigen['data'][0]['coordenadas']);
			$url = 'https://maps.googleapis.com/maps/api/distancematrix/json?destinations='.$destino.'&origins='.$origen.'&key=AIzaSyCb1ZcOVurhP3JrQCIz6_tcW_nxDonRGR8';
			//echo $url;
			$response =(json_decode(file_get_contents($url),true));
			//$responseJ = json_encode($idAfiliados);
			//$costo=0; $mensaje='';		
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
			$dataEnc = json_encode(['idDireccion'=>$idDireccion,'coordenadas'=>$direccionDestino['data'][0]['coordenadas'],'costoEnvio'=>$costo]);
			$keyDataSend = $encriptar($dataEnc);
			echo json_encode(['error'=>false,'message'=>'','costo_envio'=>$costo,'key'=>$keyDataSend]);
		}else{
			echo json_encode(['error'=>true,'message'=>$mensaje,'costo_envio'=>0]);
		}
		//print_r($costos);
	} catch(Exception $e) {
		echo json_encode(['error'=>true,'message'=>'No se pudo calcular costo de envio, error en direccion','costo_envio'=>'']);
	}
	
		//if ($distancia)
		//echo '<br>'.$coordenadas;
	
	//costo;

	//echo $idAfiliados;

	/*$origen=urlencode(trim());
	$destino=urlencode(trim());
	$urlMaps = 'https://maps.googleapis.com/maps/api/distancematrix/json?destinations='.$origen.'&origins='.$destino.'&key=AIzaSyCb1ZcOVurhP3JrQCIz6_tcW_nxDonRGR8'
*/
	//$$_POST['idDireccion']

}



?>
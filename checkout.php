<?php

if (!isset($_SESSION)) {
	session_start();
}
include("config/setting.php");
require_once('src/class/encriptar.php');
require_once('src/class/curl.php');

if (isset($_POST) && isset($_POST['key3']) && isset($_POST['key2'])) {
	//$direccionEntrega =

		//key3=afiliados-;total;
		$key3 = $desencriptar($_POST['key3']);
	$key3 = explode(';', $key3);
	$idProveedores = explode('-', $key3[0]);
	//key2=direccion coordenadas, costoENvio json
	$key2 = json_decode($desencriptar($_POST['key2']), true);
	$estado;
	$historial = "";
	$idMedioPago;

	switch ($_POST['medioPago']) {
		case 'yape':
			$estado = 1;
			$historial .= 'generado|' . $_SESSION['user'] . '|Pedido generado desde pagina web' . PHP_EOL;
			$idMedioPago = 2;
			break;
		case 'efectivo':
			$estado = 2;
			$historial .= 'contraEntrega|' . $_SESSION['user'] . '|Pedido hecho desde pagina web' . PHP_EOL;
			$idMedioPago = 1;
			break;
	}

	$detalle = $_SESSION['carrito'];
	$detalle = json_encode($_SESSION['carrito']);
	$total = ($key3[1] + $key2['costoEnvio']);
	$header = array('Content-Type: application/x-www-form-urlencoded');
	$body = array("idUsuario" => $_SESSION['idUser'], "idDireccion" => $key2['idDireccion'], "adicionales" => '', "montoPago" => $total, "costoDelivery" => $key2['costoEnvio'], "descuento" => '', "estado" => $estado, "historial" => $historial, "idMedioPago" => $idMedioPago, "idAfiliados" => $idProveedores, 'detalle' => $detalle);
	$curl = new newCurl();
	$response = $curl->curlPost(constant("PATHAPI") . 'v1/pedidos/nuevo/' . $_SESSION['token'], $header, $body);
	unset($_SESSION['carrito']);
	unset($_SESSION["idSession"]);
	if ($response['error']) return header('location: carrito.php'); //print_r($response); //
	else return header('location: confirmacion.php?medioPago=' . $_POST['medioPago'] . '&pedido=' . urlencode($response['data']) . '&key2=' . "key2" . '&coo=' . urlencode($key2['coordenadas']));

	//-16.413878,-071.5566
}
if (!isset($_GET) || !isset($_GET['key3']) || !isset($_GET['key2']) || $_GET['key3'] == '' || $_GET['key2'] == '') {
	//return header('location: ./');
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="keywords" content="transaccion, confirmacion, pago">
	<meta name="description" content="verificacion de pago">
	<meta http-equiv="Content-Language" content="es">
	<meta name="robots" content="noindex">
	<meta name="googlebot-news" content="noindex">

	<title>Seleccion de metodo de pago</title>
	<link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

	<meta property="og:title" content="Verificación">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?php echo $_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"]; ?>">
	<meta property="og:image" content="https://www.aqupe.com/assets/aqupe-logo.png">
	<meta property="og:description" content="Selección y confirmación de pago">

	<script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js"></script>
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
	<link rel="stylesheet" type="text/css" href="public/css/custom-page-checkout.css">
</head>

<body>
	<?php
	include_once("views/menuLateral.php");
	?>
	<header>
		<?php
		include_once("views/header.php");
		?>
	</header>

	<div class="pusher">
		<content>
			<div class="checkout">
				<div class="container wrapper">
					<section class="checkout__payment-methods">
						<form id="formPedido" method="POST" action="checkout.php">
							<input type="hidden" name="medioPago" id="medioPago" />
							<input type="hidden" name="key3" id="key3" value="<?php echo $_GET['key3']; ?>" />
							<input type="hidden" name="key2" id="key2" value="<?php echo $_GET['key2'] ?>" />
							<div class="mediosPago">
						</form>

						<div id="yape" class="mediopago Yape">
							<div class="titlePago">
								<h3>Yape - BCP</h3>

							</div>
							<div style="display: flex; flex-flow: row wrap;justify-content: center; align-items: center; align-content: center;">
								<div>
									<img src="public/img/Yape aqupe icon.png" width="150px" alt="qr yape aqupe">
								</div>
								<div>
									<div class="" style="background-color: #00e8b4;border-radius: 0.5rem; font-size: 1.2rem; color:#fff; text-align: center;padding: 2rem; margin:1rem">PAGA AQUI CON YAPE <br> ESCANEA EL CODIGO QR</div>
								</div>
								<div>
									<img src="public/img/qr yape aqupe.png" width="150px" alt="qr yape aqupe" style="border: solid 1px; border-radius: 0.5rem;">
								</div>
								<div style='padding:1rem'>
									<h4>Una vez realizado el pago comunicarse al <i class="inverted whatsapp green icon"> </i> 954444444</h4>
								</div>
							</div>
							<div>
								<a id="pagoYape" class="ui blue button pagoQr btnMedioPago">Seleccionar</a>
							</div>
						</div>
						<div id="efectivo" class="mediopago efectivo">
							<div style="display: flex; flex-flow: row wrap;">
								<div style="padding: 1rem;">
									<h3>Pago contra entrega</h3>
									<h4>Paga al momento de recibir tu pedido <br>-Sin cobro de comisiones o recargos adicionales</h4>

								</div>
								<div style="padding: 1rem;">
									<img src="public/img/pago contra entrega.png" width="250px" alt="">
								</div>
							</div>
							<div>
								<a id="pagoEfectivo" class="ui blue button  pagoEfectivo btnMedioPago ">Seleccionar</a>
							</div>
						</div>
					</section>

					<section class="confirmar">
						<div class="totales">

						</div>
						<div class="ui btn">
							<button class="ui basic button">Cancelar</button>
							<button id="btnConfirmar" class="ui red disabled button">Confirmar pedido</button>
						</div>
					</section>
				</div>
			</div>
		</content>
	</div>

	<footer>
		<?php include_once("./views/footer.php"); ?>
	</footer>

	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>

	<script>
		document.querySelector(".btnMedioPago").addEventListener("click", mediopago(event));

		function mediopago() {
			//alert(event);
		}
		$(document).ready(function() {
			$('.btnMedioPago').click(function() {
				$('.mediopago').css('opacity', '0.7');
				$(this).closest('.mediopago').css('opacity', '1');
				var element = document.getElementById("btnConfirmar");
				element.classList.remove("disabled");
				//document.querySelector('.mediopago').classList.add("selected");
				let medio = $(this).closest('.mediopago').attr('id');
				$('#medioPago').val(medio);
			})
		})
	</script>
	<script>
		$(document).ready(function() {
			$('#btnConfirmar').click(function() {
				document.getElementById('formPedido').submit();

			})
		})
	</script>
</body>

</html>
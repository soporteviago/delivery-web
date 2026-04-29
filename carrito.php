<?php
//error_reporting(E_ALL);
//ini_set('display_errors', '1');
if (!isset($_SESSION)) {
	session_start();
}
include("config/setting.php");
require_once('src/class/encriptar.php');
if (isset($_POST['key2']) && strlen($_POST['key2']) > 0) {
	$token = $_SESSION["token"];
	$key3 = $_POST["key3"];
	$key2 = $_POST["key2"];
	$usuario = $_SESSION["user"];
	$idPedido = $_SESSION['idSession'] . '&' . time();
	//$_SESSION["carrito"]=;

	header('location: checkout.php?usuario=' . urlencode($usuario) . '&id=' . urlencode($idPedido) . '&key3=' . urlencode($key3) . '&key2=' . urlencode($key2) . '&token=' . $token);
}
?>

<!DOCTYPE html>
<html lang="es-PE">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="keywords" content="Productos, comida, pedidos, envios">
	<meta name="description" content="Carrito de compras">
	<meta http-equiv="Content-Language" content="es">
	<meta name="robots" content="noindex">
	<meta name="googlebot-news" content="noindex">
	<title>Mi Carrito - AQUPE</title>
	<link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

	<meta property="og:title" content="Carrito de compras">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?php echo $_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"]; ?>">
	<meta property="og:image" content="https://www.aqupe.com/assets/aqupe-logo.png">
	<meta property="og:description" content="Productos seleccionados para realizar el pedido">

	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
	<link rel="stylesheet" type="text/css" href="public/css/custom-page-cart.css">
	<script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js"></script>
	
</head>

<body>
	<?php
	include_once("views/menuLateral.php");
	?>
	<div class="pusher">
		<header>
			<?php
			include_once("views/header.php");
			?>
		</header>
		<content>
			<form action="carrito.php" method="POST" name="formCarrito" id="formCarrito">
				<section class="carrito">
					<div class="container wrapper container--flex">
						<?php
						$direcciones = [];

						//echo $_SESSION["token"];
						if (isset($_SESSION["state"]) && $_SESSION["state"] == true && strlen($_SESSION["user"]) > 5) {
							$responseDir = json_decode(file_get_contents('http://api.aqupe.com/v1/usuarios/direcciones/' . $_SESSION["token"]), true);
							if ($responseDir['error'] === false) $direcciones = $responseDir['data'];
							//else $direcciones = $_SESSION["dataUser"][0]['direcciones'];

						?>

							<div class="column column__cliente">
								<div class="carrito__info">
									<h4><?php echo ucfirst(strtolower($_SESSION["dataUser"][0]['nombres'])); ?></h4>
									Revisa los producto de tu pedido antes de pagar

									<?php if ($_SESSION["dataUser"][0]['celular'] == "") {
										echo '<label for="celular">Ingrese numero de telefono o celular</label>
										<input type="number" id="celular" name="celular" placeholder="Celular" required>';
									} ?>

								</div>
								<div class="direcciones">
									<h3>Selecciona la direccion de entrega</h3>
									<input type="hidden" id="key2" value="" name="key2">
									<div class="carrito__lista-direcciones">
										<?php
										if (count($direcciones) > 0) {
											echo '<div class="direccion ui grid addAddress">' . '<div class="row"><a class="ui blue button" id="nuevaDireccion">Nueva direccion</a></div>' . '</div>';
											for ($i = 0; $i < count($direcciones); $i++) {
												echo '<div class="direccion ui grid">';
													echo '<div class="row" for="radio' . ($i + 1) . '">';
													    echo '<label for="radio' . ($i + 1) . '"> Seleccionar</label>';
													    echo '<input type="radio" class="radioDireccion" style="" name="direccion" value="' . $direcciones[$i]['idDireccion'] . '" id="radio' . ($i + 1) . '">';
											        echo '</div>';
													echo '<div class="row"><h4>' . ucfirst($direcciones[$i]['nombre']) . '</h4></div>' .
													'<div class="row">' .
													    '<p>'.$direcciones[$i]['direccion'].'</p><br/>' . 
													    '<p><b>Ref.</b>'.$direcciones[$i]['referencia'].'</p>' . 
													'</div>' .
													
													'</div>';
											}
										} else {
											echo '<div class="direccion ui grid addAddress">' . '<div class="row"><a class="ui blue button" id="nuevaDireccion">Nueva direccion</a></div>' . '</div>';
										}
										?>
									</div>
								</div>
							</div>

						<?php } else { ?>
							<div class="column column__cliente">
								<div class="ui cards">
									<div class="card">
										<div class="content">
											<div class="header">
												<br>
												Inicia sesion para continuar con el pago.
												<br>
											</div>

											<div class="description">
												<br>
												<a class="ui red button " href="./login.php?return=carrito.php">Iniciar sesión</a>
												<br><br>
												<a class="ui green inverted button " href="./registrarse.php">Registrarse</a>
											</div>
										</div>
									</div>
								</div>
								<script>
									$(document).ready(function() {
										$(".totales").hide();
										$(".pagar").hide();
									})
								</script>
							</div>

						<?php } ?>

						<div class="column column__resumen">
							<div class="productos">
								<h3>Productos</h3>

								<?php
								$idPedido = 0;
								//echo 'session';
								//var_dump($_SESSION);
								//var_dump($_COOKIE);
								?>

								<div class="listaCarrito" style="border:solid 1px #909090; padding: 1rem; border-radius: .4rem;">
									<?php

									//echo $_COOKIE["idSession"];
									//if(isset($_COOKIE["idSession"]) && is_numeric($_COOKIE['idSession'])) $idPedido=$_COOKIE['idSession'];
									//else
									$idPedido = $_SESSION["idSession"];
									$response = json_decode(file_get_contents(constant("PATHAPI") . 'v1/pedidos/pedidoTemp/' . $idPedido), true);
									$total = 0;
									echo '<input type="hidden" id="idPedidoTemporal" value="' . $idPedido . '" name="idPedidoTemporal">';

									$detalle = json_decode($response['data'][0]['detallePedido'], true);
									//echo '<br>';
									//print_r($detalle);
									$afiliados = '';
									if (isset($detalle) && count($detalle) > 0) {
										$_SESSION['carrito'] = $detalle;
										$listaAfiliados = [];
										foreach ($detalle as $key => $val) {

											if (!in_array($val['idAfiliado'], $listaAfiliados)) {
												$listaAfiliados[] = $val['idAfiliado'];
												$afiliados .= $val['idAfiliado'] . '-';
											}
										}
										usort($detalle, function ($item1, $item2) {
											return $item1['idAfiliado'] < $item2['idAfiliado'];
										});
										//print_r($detalle);
										$orderAfiliado = 0;
										foreach ($detalle as $key => $val) {
											// '.   servicios/consultaimg.php?imagen='.$val['imagen'].'&tipo=producto"
											if ($val['idAfiliado'] != $orderAfiliado) {
												echo '<div style="border:solid 1px #fff;margin-top:0.4rem; border-radius:8px 8px 0px 0px; background-color:#b8c609; padding:0.3rem 0.7rem; color:#2dd2d2d"><h5 style="font-weight:bold">' . $val['afiliado'] . '</h5></div>';
											}
											$orderAfiliado = $val['idAfiliado'];
											echo '<div class="detalle" id="' . $val['idProducto'] . '" style="display: flex; flex-flow: row nowrap;width: 100%; justify-content: space-between;border-bottom:solid 1px #999999; padding-top: 0.3rem;">
										<div class="mini" style="width:80px; height:70px; background-image: url(\'servicios/consultaimg.php?imagen=' . $val['imagen'] . '&tipo=producto\');background-repeat:no-repeat;background-position: center center;background-size: cover;"></div>
										<div class="Descripcion" style="flex-grow: 8;padding: 0px 0.8rem;font-weight: bold;">
											' . $val['descripcion'] . '
											<br>
											S/ ' . number_format($val['precioUnitario'], 2) . '
											<br>
											<div style="display: flex;flex-flow: row nowrap;">
												Cantidad: <h4 id="cantidad" class="cantidad" style="padding:0rem; margin: 0px;"> ' . $val['cantidad'] . '</h4>
											</div>
										</div>
										<div><br><br><i id="' . $val['idProducto'] . '" style="cursor:pointer;" class="ui trash red alternate outline icon icon-delete"></i></div>
									</div>';
											$subtotal = $val['cantidad'] * $val['precioUnitario'];
											$total += $subtotal;
											/*if(!in_array($val['idAfiliado'],$afiliados)){
										$afiliados[] = $val['idAfiliado'];
									}*/
										}
									} else {
										echo '<script>window.location.href = "./";</script>';
										//header("Location: index.php"); 
									}
									//var_dump($afiliados);
									//$afiliadosStr = implode('-',$afiliados);
									//echo $afiliadosStr.'<br>';
									//print_r($afiliados);
									$key3 = $encriptar($afiliados . ';' . $total);
									//$dato = "Esta es información importante";
									$dato_encriptado = $encriptar($afiliados);
									//echo $dato_encriptado.'<br>';
									/*$dato_desencriptado = $desencriptar($dato_encriptado);
							echo $dato_desencriptado;*/
									//$afiliadosEncr = $encriptar($afiliadosStr);
									echo '<input type="hidden" name="key3" id="key3" value="' . $key3 . '">';
									echo '<input type="hidden" name="key" id="key" value="' . $dato_encriptado . '">';
									//echo trim(' -16.429783, -71.526721 ');
									?>


								</div>

							</div>
							<div class="totales">
								<hr>
								<h3>Resumen de pago</h3>
								<table class="table ">
									<tr>
										<td>
											<h5>Sub total</h5>
										</td>
										<td><b class="subtotal"><?php echo number_format($total, 2) ?></b></td>
									</tr>
									<tr>
										<td>
											<h5>Descuentos</h5>
										</td>
										<td><b>-</b></td>
									</tr>
									<tr>
										<td>
											<h5>Envio</h5>
										</td>
										<td><b class="envio">--</b></td>
									</tr>
									<tr>
										<td>
											<h5>Total</h5>
										</td>
										<td><b class="total"></b></td>
									</tr>
								</table>
								<hr>
							</div>
							<div class="pagar ">
								<a id="continuar" class="fluid ui red big disabled  button">Continuar</a>
							</div>

						</div>
					</div>
				</section>

				<aside id="modalLoading" class="ui mini modal  loading-calculo">
					<center>
						<i class="notched circle loading massive icon"></i>
					</center>
				</aside>

				<aside id="modalErrorCalculo" class="ui tiny modal error-calculo">
					<div class="header">
						No se pudo calcular costo de envio
					</div>
					<div class="descriptionError" style="text-align: center; padding: 1rem auto">
						<p style="padding: 1rem !important;"></p>
					</div>
					<div class="actions">
						<div class="ui negative right  labeled icon button">
							Aceptar
							<i class="checkmark icon"></i>
						</div>

					</div>
				</aside>
			</form>
		</content>

		<?php require 'views/address.php' ?>
		<footer>
			<?php include_once("./views/footer.php"); ?>
		</footer>
	</div>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>
	<script>
		$(document).ready(function() {
			$('#continuar').click(function() {
				let direcciones = document.querySelectorAll("input[name='direccion']") //
				let check;
				for (const direccion of direcciones) {
					if (direccion.checked) {
						check = direccion.value;
						break;
					}
				}
				if (check != undefined && !isNaN(check)) {
					document.getElementById('formCarrito').submit();
				} else {
					alert('No tiene una direccion seleccionada' + idDireccion);
				}
			});
		})
	</script>
	<script>
		$(document).ready(function() {
			$(".icon-delete").click(function() {
				let idItem = $(this).attr("id");
				let idPedidoTemporal = $("#idPedidoTemporal").val();
				let rpta = confirm("Desea quitar este producto");
				if (rpta == false) return false;
				dataPost = {
					idProducto: idItem,
					eliminar: 'eliminar',
					idPedidoTemporal: idPedidoTemporal
				};
				var jqxhr = $.ajax({
						type: "POST",
						url: "views/formCart.php",
						data: dataPost,
						beforeSend: function(xhr) {
							//ui segment
							const loading = '<div class="ui active inverted dimmer"><div class="ui text loader">Loading</div></div><p></p>';
							//$(this).closest("#"+idItem).addClass('ui segment')
							//$(this).closest("#"+idItem).append(loading);
						}
					})
					.done(function(res) {
						console.log(res);
						var dataRes = JSON.parse(res);
						if (dataRes["error"] === false) {
							location.reload();
							window.location.reload()
							//console.log($(this).closest(".detalle"));//.remove()
							//window.location.href = "carrito.php";
						} else {
							alert("No se puedo eliminar");
						}
						//updateOrderTemp();
					})


					.fail(function() {
						alert("error");
					})
					.always(function() {
						window.location.reload()
						/*var html = 'Anadir<i class="check icon"></i>';
						$(this).html(html);*/
						//alert( "complete" );
					});

				jqxhr.always(function() {
					location.reload();
					window.location.reload()
				});
			})
		})
	</script>
	<script>
		$(document).ready(function() {
			//let aaa = '<div class="header">No se pudo calcular costo de envio</div>
			//<div class="descriptionError" style="text-align: center; padding: 1rem auto"><p style="padding: 1rem !important;"></p></div>
			//<div class="actions"><div class="ui negative right  labeled icon button">Aceptar<i class="checkmark icon"></i></div></div>';
			$('input[type=radio][name=direccion]').change(function() {

				let idDireccion = $(this).val();
				let key = $('#key').val();
				dataPost = {
					idDireccion: idDireccion,
					key: key
				};
				var jqxhr = $.ajax({
						type: "POST",
						url: "src/ajax/costoEnvio.php",
						data: dataPost,
						beforeSend: function(xhr) {
							$('.mini.loading-calculo').modal('show');
						}
					})
					.done(function(res) {

						console.log(res); //alert(res);
						let dataRes = JSON.parse(res);
						if (dataRes["error"] === false) {
							$('.envio').html(dataRes['costo_envio']);
							let subtotal = $('.subtotal').html();
							let total = parseFloat(dataRes['costo_envio']) + parseFloat(subtotal);
							$('.total').html(total);
							var element = document.getElementById("continuar");
							element.classList.remove("disabled");
							document.getElementById('key2').value = dataRes["key"];
							$('.mini.loading-calculo').modal('hide');
						} else {
							var element = document.getElementById("continuar");
							element.classList.add('disabled');
							$('.envio').html('0.00');
							$('.total').html('0.00');
							//alert(dataRes["message"]);
							//this.checked = false;
							$(".radioDireccion").prop('checked', false);

							//$('.descriptionError p').html(dataRes["message"]);
							$('.descriptionError p').text(dataRes["message"]);
							setTimeout(showModal, 500);
						}

						//updateOrderTemp();
					})


					.fail(function() {
						//alert( "error" );
					})
					.always(function() {
						/*var html = 'Anadir<i class="check icon"></i>';
						$(this).html(html);*/
						//alert( "complete" );
					});

				jqxhr.always(function() {
					//$('.loading-calculo').modal('hide');
				});

			});
		})

		function showModal() {
			$('.error-calculo').modal('show');
		}
	</script>
	<script>
		function continuarPago() {
			let total = document.querySelector('.total').innerHTML;
			let envio = document.querySelector('.envio').innerHTML;
			let subtotal = document.querySelector('.subtotal').innerHTML;
			if (total = '' || envio == '' || parseFloat(subtotal) == 0) {
				return false;
			} else {

			}
		}
	</script>
</body>

</html>
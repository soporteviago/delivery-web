<?php

//error_reporting('E_ALL');
if (!isset($_SESSION)) {
	session_start();
}
include("config/setting.php");


?>
<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="keywords" content="información, acerca de AQUPE, mision, vision">
	<meta name="description" content="Información sobre AQUPE, dedicación ">
	<meta http-equiv="Content-Language" content="es">
	<meta name="robots" content="index">
	<meta name="googlebot-news" content="index">

	<script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

	<meta property="og:title" content="¿Quienes somos? - AQUPE">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?php echo $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]; ?>">
	<meta property="og:image" content="https://www.aqupe.com/assets/aqupe-logo.png">
	<meta property="og:description" content="Historia de AQUPE y los objetivos de la organización para con nuestros clientes">

	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/short.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/styleWow.css" />
	<link rel="stylesheet" type="text/css" href="/public/css/custom-page-about-us.css">
	<title>¿Quienes somos? - AQUPE</title>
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
			<div class="about-us">
				<div class="container wrapper">
					<section class="ui centered grid">
						<div class="row">
							<h1>¿Quienes somos?</h1>
						</div>
						<div class="row banner">
							<div class="imgLiquidFill img-content">
								<img src="public/img/aqupe nosotros.jpg">
							</div>
						</div>
						<div class="row" style="padding:2rem 1rem !important;">
							<br>
							<p>Somos una empresa dedicada al servicio delivery en comidas rápidas, productos de consumo masivo trabajamos con los mejores restaurantes y tiendas ahorrándole el tiempo al consumidor de realizar una cola y de espera para pagar y para la entrega de su comida preferida o producto.</p>
							<p>Nuestra empresa brinda el servicio practico y cómodo, con la finalidad de satisfacer la necesidad de una compra rápida de productos que usted requiera en cualquier momento, sin salir de casa puede realizar sus compras con tan solo un clic. </p>
						</div>
						<div class="row">
							<div class="ui two column stackable centered grid">

								<div class="seven wide column ">

									<center>
										<h3>Mision</h3>
									</center>
									<br>
									Brindar a nuestros clientes la mejor experiencia de Delivery de comidas, bebidas, medicamentos y otros. con variedad de productos de buena calidad y tiempo rápido de entrega.
								</div>
								<div class="seven wide column">
									<center>
										<h3>Vision</h3>
									</center>
									<br>
									Consolidarnos como la mejor empresa en Delivery de la región, con una gama de diversos productos y un alto grado de satisfacción de nuestros clientes. Contar con diversos puntos estratégicos de distribución de nuestros productos.
								</div>
							</div>
						</div>
						<div>
							<h3>Valores</h3>
							<b>Transparencia</b> Somos una empresa sólida que asegura un servicio de manera ética y profesional, nos acogemos a la mejora continua para afianzar su confianza. <br>
							<b>Responsabilidad</b> Cumplir con nuestros compromisos, proponiendo soluciones o alternativas siempre. <br>
							<b>Puntualidad</b> Cumplimos los tiempos de recepción y entrega establecidas de acuerdo con el servicio que son requeridos. <br>
							<br>
						</div>

					</section>
				</div>
			</div>
		</content>


		<footer>
			<?php include_once("./views/footer.php"); ?>
		</footer>
	</div>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/wowslider.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/scriptWow.js"></script>

	<script>
		$(document).ready(function() {
			$(".imgLiquidFill").imgLiquid();
		});
	</script>
</body>

</html>
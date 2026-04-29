<?php
if (!isset($_SESSION)) {
	session_start();
}

include("config/setting.php");

$categorias = [];
if (!defined("CATEGORIAS")) {
	$resCategorias = json_decode(file_get_contents(constant("PATHAPI") . "v1/public/categorias"), true);
	//$resProveedor = json_decode(file_get_contents(constant("PATHAPI")."v1/public/getAfiliado/".$idProveedor),true);

	if (isset($resCategorias["error"]) && $resCategorias["error"] == false) {
		$categorias = $resCategorias["data"];
		define("CATEGORIAS", $categorias);
	}
} else $categorias = constant("CATEGORIAS");


$banners = [];
$resBanners = json_decode(file_get_contents(constant("PATHAPI") . "v1/public/portada"), true);
//$resProveedor = json_decode(file_get_contents(constant("PATHAPI")."v1/public/getAfiliado/".$idProveedor),true);

if (isset($resBanners["error"]) && $resBanners["error"] === false) {
	$banners = $resBanners["data"];
}


$masVendidos = [];
if (!defined("MASVENDIDOS")) {
	$resMasVendidos = json_decode(file_get_contents(constant("PATHAPI") . "v1/public/masVendidos"), true);
	if ($resMasVendidos["error"] == false) {
		$masVendidos = $resMasVendidos["data"];
		define("MASVENDIDOS", $masVendidos);
	}
} else $masVendidos = constant("MASVENDIDOS");


$principales = [];
//if (!defined("MASVENDIDOS")) {
	$resMasVendidos = json_decode(file_get_contents(constant("PATHAPI") . "v1/public/principalesAfiliados"), true);
	if (!$resMasVendidos["error"]) {
		$principales = $resMasVendidos["data"];
		//define("MASVENDIDOS", $masVendidos);
	}
//} else $principales = constant("MASVENDIDOS");

?>
<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="keywords" content="categorias, afiliados, registro, variedad, tipo, comida, empleo, ofertas">
	<meta name="description" content="Aqupe es una empresas Peruana, se dedica a la intermediacion entre negocios y clientes mediante una plataforma, hace recogos y envios de productos">
	<meta http-equiv="Content-Language" content="es">
	<meta name="robots" content="index">
	<meta name="googlebot-news" content="index">
    
    <meta name="theme-color" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: light)" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#EC2A1A" />
	
	<script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

	<meta property="og:title" content="AQUPE - delivery en arequipa">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?php echo $_SERVER["HTTP_HOST"] ?>">
	<meta property="og:image" content="https://www.aqupe.com/assets/aqupe-logo.png">
	<meta property="og:description" content="Aqupe es una empresas Peruana, se dedica a la intermediacion entre negocios y clientes mediante una plataforma, hace recogos y envios de productos">

	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/short.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/styleWow.css" />
	<link rel="stylesheet" type="text/css" href="public/css/custom-page-index.css">
	<title>AQUPE - delivery en arequipa</title>
</head>

<body>

	<?php
	include_once("views/menuLateral.php");
	?>
	<div class="pusher header--before">
		<header>
			<?php
			include_once("views/header.php");
			?>
		</header>

		<content>
			<div class="index-page">
				<div class="container wrapper">
					<section class="slider">
						<div id="wowslider-container1">
							<div class="ws_images">

								<ul>
									<?php
									if (count($banners) > 0) {
										foreach ($banners as $val) {
											echo "<li><a href='" . $val["url"] . "'><img src='https://www.aqupe.com/lib/images/slider/" . $val["imagen"] . "'></a></li>";
										}
									} else {
									?>
										<li><a href="aasdd.com"><img src="<?php echo constant("PATH"); ?>public/img/R2myBPA0-fastfoodindubai_1.jpg" alt="20170131_075622" title="20170131_075622" id="wows1_0" /></a></li>
										<li><a href="aasdd.com"><img src="<?php echo constant("PATH"); ?>public/img/banner comida rapida.jpg" alt="20170131_075622" title="20170131_075622" id="wows1_0" /></a></li>
										<li><a href="asaf.asd"><img src="<?php echo constant("PATH"); ?>public/img/food-or-culinary-ads-banner-template-illustration-with-realistic-burger-chilli-plate-and-cover-food-vector.jpg" alt="20170201_145828" title="20170201_145828" id="wows1_1" /></a></li>
									<?php
									}
									?>
								</ul>
							</div>
						</div>
					</section>

					<section class="shortcuts">
						<div class="slider-cat">
							<a class="" href="categoria/1/COMIDAS">
								<div class="shortcut">
									<div class="back comidas"></div>
									<div class="cat">COMIDAS</div>
								</div>
							</a>
							<a href="categoria/5/MARKET">
								<div class="shortcut">
									<div class="back market"></div>
									<div class="cat">MARKET</div>
								</div>
							</a>
							<a href="categoria/2/REPOSTERIA">
								<div class="shortcut">
									<div class="back reposteria"></div>
									<div class="cat">REPOSTERIA</div>
								</div>
							</a>
							<a href="categoria/10/FARMACIA">
								<div class="shortcut">
									<div class="back farmacias"></div>
									<div class="cat">FARMACIAS</div>
								</div>
							</a>
							<a href="categoria/22/LICORES">
								<div class="shortcut">
									<div class="back licoreria"></div>
									<div class="cat">LICORES</div>
								</div>
							</a>
							<a href="categoria/9/FLORES%20Y%20REGALOS">
								<div class="shortcut short-floreria">
									<div class="back floreria"></div>
									<div class="cat">FLORERIA</div>
								</div>
							</a>
							<a class="hide-cat" href="categoria/1/COMIDAS">
								<div class="shortcut">
									<div class="back comidas"></div>
									<div class="cat">COMIDAS</div>
								</div>
							</a>
							<a class="hide-cat" href="categoria/5/MARKET">
								<div class="shortcut">
									<div class="back market"></div>
									<div class="cat">MARKET</div>
								</div>
							</a>
							<a class="hide-cat" href="categoria/2/REPOSTERIA">
								<div class="shortcut">
									<div class="back reposteria"></div>
									<div class="cat">REPOSTERIA</div>
								</div>
							</a>
							<a class="hide-cat" href="categoria/10/FARMACIA">
								<div class="shortcut">
									<div class="back farmacias"></div>
									<div class="cat">FARMACIAS</div>
								</div>
							</a>
							<a class="hide-cat" href="categoria/22/LICORES">
								<div class="shortcut">
									<div class="back licoreria"></div>
									<div class="cat">LICORES</div>
								</div>
							</a>
							<a class="hide-cat" href="categoria/9/FLORES%20Y%20REGALOS">
								<div class="shortcut short-floreria">
									<div class="back floreria"></div>
									<div class="cat">FLORERIA</div>
								</div>
							</a>
						</div>
						
					</section>

					<section class="categories">
						<?php
						/*if (count($categorias) > 0) {
							foreach ($categorias as $val) {*/
								echo '<div class="categorie">';

								echo '<div class="titleCat"><div class="tLeft "><h2>Mejores restaurantes</h2></div><div class="aTitle tRight"></div></div>';
								echo '<div class="catList">';
								//$proveedores = $val["proveedores"];
								foreach ($principales as $it => $val) {
									echo '<div class="subCat"><a class="subCat-link" href="'.constant("PATH").'./afiliado/' . $val["id"] . '/' . $val["nombre"] . '"><div class="subCatImage imgLiquidFill"><img src="https://www.aqupe.com/lib/images/joinet/' . $val["logo"] . '"></div>
						<div class="subCatTitle">' . $val["nombre"] . '</div></a></div>';
								}
								echo '<div class="subCat"><a href="https://www.aqupe.com/afiliarse/"><div class="subCatImage imgLiquidFill"><img src="./public/img/aqupe-2.gif"></div>
						<div class="subCatTitle"></div></a></div>';
								echo "</div>";
								echo "</div>";
							/*}
						} else echo '<h2>No se encontraron Categorias</h2>';
						*/
						?>
					</section>
					<section class="masValorados">
						<?php
						/*$tagMasValorados = "";
						if (count($masVendidos) > 0) {
							echo '<br>
						<h2>Mejor valorados</h2><br>
						<div class="ui link cards centered listaItems">';

							foreach ($masVendidos as $key => $item) {
								echo '<div class="card itemCard" id="' . $item['idProducto'] . '"><div class="image imgLiquidFill"><a class="link" href="/producto/' . $item['idProducto'] . '/' . $item["titulo"] . '"><img src="https://www.aqupe.com/lib/images/product/' . $item["img"] . '"></a></div>
							<div class="content itemTitle"><div class="header">' . $item["titulo"] . '</div><div class="meta"><a href="' . constant("PATH") . 'afiliado.php?afiliado=' . $item["nombreComercial"] . '&id=' . $item["idProveedor"] . '">  ' . $item["nombreComercial"] . '</a></div></div>
							<div class="extra content"><span class=" right floated active">S/' . number_format($item['precioUnitario'], 2) . '</span><span><button class="mini ui olive active button btnAddCart" onClick="AddToCart(' . $item['idProducto'] . ')"><i class="cart plus  icon"></i> Añadir </button>
							</span></div>
							</div>';
							}
						}
						echo '</div>';*/
						?>
					</section>
				</div>
			</div>
			<!---<div style="padding: 0rem 3rem">
			    <section class="categories">
						<?php
							/*	echo '<div class="categorie">';

								echo '<div class="titleCat"><div class="tLeft "><h2>Mejores restaurantes</h2></div><div class="aTitle tRight"></div></div>';
								echo '<div class="catList">';
								//$proveedores = $val["proveedores"];
								foreach ($principales as $it => $val) {
									echo '<div class="subCat"><a class="subCat-link" href="./afiliado.php?afiliado=' . $val["nombre"] . '&id=' . $val["id"] . '"><div class="subCatImage imgLiquidFill"><img src="https://www.aqupe.com/lib/images/joinet/' . $val["logo"] . '"></div>
						<div class="subCatTitle">' . $val["nombre"] . '</div></a></div>';
								}
								echo '<div class="subCat"><a href="https://www.aqupe.com/afiliarse/"><div class="subCatImage imgLiquidFill"><img src="./public/img/aqupe-2.gif"></div>
						<div class="subCatTitle"></div></a></div>';
								echo "</div>";
								echo "</div>";*/
						?>-->
					</section>
			</div>

			<?php include_once("views/section-join-us.php") ?>
			<?php //include_once("views/section-promo.php") ?>
			<?php include_once("snippets/popup-highlights.php") ?>
		</content>

		<footer style="position:relative">
			<?php include_once("./views/footer.php"); ?>
			<?php include_once("./views/item.php"); ?>
		</footer>
	</div>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/wowslider.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/scriptWow.js"></script>
	<script type="text/javascript" src="public/js/lazy-loading.js"></script>

	<script>
		document.querySelector('.short-floreria').addEventListener('click', function() {
			location.href = 'https://www.aqupe.com/categoria.php?idCategoria=1'
		}, false);
	</script>

	<script>
		$(document).ready(function() {
			$(".imgLiquidFill").imgLiquid();
		});
	</script>
</body>

</html>
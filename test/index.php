<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Inicio - AQUPE</title>
	<script src="public/js/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<link rel="stylesheet" type="text/css" href="public/semantic/semantic.min.css">
</head>

<body>
	<div class="pusher">
		<header>
			<!-- <?php
			include_once("views/header.php");
			?> -->
		</header>

		<content>
			<?php include_once("views/section-slider.php") ?>
			<!-- <div class="slider">
				<div id="wowslider-container1">
					<div class="ws_images">
						<ul>
							<?php
							if (count($banners) > 0) {
								foreach ($banners as $val) {
									echo "<li><a href='" . $val["url"] . "'><img src='public/img/" . $val["imagen"] . "'></a></li>";
								}
							} else {
								echo '<li><a href="aasdd.com"><img src="<?php echo constant("PATH"); ?>public/img/R2myBPA0-fastfoodindubai_1.jpg" alt="20170131_075622" title="20170131_075622" id="wows1_0" /></a></li>
								<li><a href="aasdd.com"><img src="<?php echo constant("PATH"); ?>public/img/banner comida rapida.jpg" alt="20170131_075622" title="20170131_075622" id="wows1_0" /></a></li>
								<li><a href="asaf.asd"><img src="<?php echo constant("PATH"); ?>public/img/food-or-culinary-ads-banner-template-illustration-with-realistic-burger-chilli-plate-and-cover-food-vector.jpg" alt="20170201_145828" title="20170201_145828" id="wows1_1" /></a></li>';
							}
							?>
						</ul>
					</div>
				</div>
			</div> -->
			<!-- <div class="shortcuts">
				<a href="categoria.php?idCategoria=1&categoria=COMIDAS">
					<div class="shortcut">
						<div class="back comidas"></div>
						<div class="cat">COMIDAS</div>
					</div>
				</a>
				<a href="categoria.php?idCategoria=5&categoria=MARKET">
					<div class="shortcut">
						<div class="back market"></div>
						<div class="cat">
							MARKET
						</div>
					</div>
				</a>
				<a href="categoria.php?idCategoria=2&categoria=REPOSTERIA">
					<div class="shortcut">
						<div class="back reposteria"></div>
						<div class="cat">
							REPOSTERIA
						</div>
					</div>
				</a>
				<a href="categoria.php?idCategoria=10&categoria=FARMACIA">
					<div class="shortcut">
						<div class="back farmacias"></div>
						<div class="cat">
							FARMACIAS
						</div>
					</div>
				</a>
				<a href="categoria.php?idCategoria=22&categoria=LICORES">
					<div class="shortcut">
						<div class="back licoreria"></div>
						<div class="cat">
							LICORES
						</div>
					</div>
				</a>
				<a href="categoria.php?idCategoria=9&categoria=FLORES%20Y%20REGALOS">
					<div class="shortcut short-floreria">
						<div class="back floreria"></div>
						<div class="cat">FLORERIA</div>
					</div>
				</a>
			</div> -->
			<!-- <div class="benefits">
			<div>
				<i class="huge cc visa icon"></i>
			</div>
			<div>
				<i class="huge cc mastercard icon"></i>
			</div>
			<div>
				<i class="huge cc handshake outline  icon"></i>
			</div>
			<div>
				<i class="huge cc home icon"></i>
			</div>
				
		</div> -->
			<!-- <div class="categories">
				<?php
				if (count($categorias) > 0) {
					foreach ($categorias as $val) {
						echo '<div class="categorie">';

						echo '<div class="titleCat"><div class="tLeft color1"><h2>' . ucfirst(strtolower($val["categoria"])) . '</h2></div><div class="aTitle tRight"><a href="categoria.php?idCategoria=' . $val["idCategoria"] . '"><button class="ui basic active icon button red"><i class="plus icon"></i>Ver mas</button></a></div></div>';
						echo '<div class="catList">';
						$proveedores = $val["proveedores"];
						foreach ($proveedores as $proveedor) {
							echo '<div class="subCat"><a class="subCat-link" href="./afiliado.php?afiliado=' . $proveedor["nombreComercial"] . '&id=' . $proveedor["idProveedor"] . '"><div class="subCatImage imgLiquidFill"><img src="' . constant("PATH") . 'data/image/afiliados/' . $proveedor["img"] . '"></div>
						<div class="subCatTitle">' . $proveedor["nombreComercial"] . '</div></a></div>';
						}
						echo '<div class="subCat"><a href="https://www.aqupe.com/afiliarse/"><div class="subCatImage imgLiquidFill"><img src="./public/img/aqupe -2.gif"></div>
						<div class="subCatTitle"></div></a></div>';
						echo "</div>";
						//echo'<div class="ui grid  centered"></div>';
						echo "</div>";
					}
				} else echo '<h2>No se encontraron Categorias</h2>';
				?>


			</div>
			<div class="masValorados">
				<?php
				$tagMasValorados = "";
				if (count($masVendidos) > 0) {
					echo '<br>
						<h2>Mejor valorados</h2><br>
						<div class="ui link cards centered listaItems">';

					foreach ($masVendidos as $key => $item) {
						echo '<div class="card itemCard" id="' . $item['idProducto'] . '"><div class="image imgLiquidFill"><a class="link" href="/producto/' . $item['idProducto'] . '/' . $item["titulo"] . '"><img src="' . constant("PATH") . 'data/image/' . $item["img"] . '"></a></div>
							<div class="content itemTitle"><div class="header">' . $item["titulo"] . '</div><div class="meta"><a href="' . constant("PATH") . 'afiliado.php?afiliado=' . $item["nombreComercial"] . '&id=' . $item["idProveedor"] . '">  ' . $item["nombreComercial"] . '</a></div></div>
							<div class="extra content"><span class=" right floated active">S/' . number_format($item['precioUnitario'], 2) . '</span><span><button class="mini ui olive active button btnAddCart"><i class="cart plus  icon"></i> Añadir </button>
							</span></div>
							</div>';
					}
				}
				echo '</div>';
				?>
			</div>
			<br> -->
			<?php include_once("views/section-join-us.php") ?>
			<?php include_once("views/section-promo.php") ?>
			<?php include_once("snippets/popup-highlights.php") ?>
		</content>

		<footer style="position:relative">

			<!-- <?php include_once("./views/footer.php"); ?>
			<?php include_once("./views/item.php"); ?> -->
		</footer>
	</div>

	<script type="text/javascript" src="public/semantic/semantic.min.js"></script>
	<script type="text/javascript" src="public/js/imgLiquid-min.js"></script>
	<script type="text/javascript" src="public/js/all.js"></script>
	<script type="text/javascript" src="public/js/wowslider.js"></script>
	<script type="text/javascript" src="public/js/scriptWow.js"></script>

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

	<script type="text/javascript">
		$(document).ready(function() {
			$(".btnAddCart").click(function() {
				var id = ($(this).closest(".itemCard").attr("id"));
				var url = 'https://api.aqupe.com/v1/public/getItemDetalle/' + id;
				$.get(url, function(res, status) {
					var dataRes = JSON.parse(res);
					if (status == "success" && dataRes["error"] === false) {
						var data = dataRes["data"];
						$(".itemModalTitle").html(data[0]["titulo"]);
						$(".itemModalImage").attr("src", "data/image/" + data[0]["img"]);
						$(".itemModalDescription").text(data[0]["descripcion"]);
						$("#cantidad").val("1");
						$(".itemModal").attr("id", data[0]["idProducto"]);
						$(".itemModalAfiliado").html(data[0]["afiliado"]);
						$(".itemModalPrice").html('<b>Precio: </b> ' + data[0]["precioUnitario"]);
						$("#precioUnitarioModal").val(data[0]["precioUnitario"]);
						$(".itemModalTotal").html('<b>Total : </b> ' + data[0]["precioUnitario"]);
						$("#total").val(data[0]["precioUnitario"]);
						$('.ui.longer.modal').modal('show');
					}
				});
				//$('.ui.longer.modal').modal('show');
			});
		})
	</script>

</body>

</html>
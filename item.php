<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
//var_dump($_SESSION);
include("config/setting.php");

$url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$param = explode('/', trim($url));

//var_dump($param);

$idProducto = $param[4]; //trim($_GET["id"]);
$producto = $param[5]; //trim($_GET["producto"]);
$resProveedor = json_decode(file_get_contents(constant("PATHAPI") . "v1/public/getAfiliado/1"), true); //********************************************
$resItem = json_decode(file_get_contents(constant("PATHAPI") . "v1/public/getItemDetalle/" . $idProducto), true);
$item = $resItem['data'];
//$resProveedorDir = json_decode(file_get_contents(constant("PATHAPI")."v1/afiliado/direccion/".$idProveedor),true);
//print_r($resProveedorDir);
$proveedor = "";
if ($resProveedor["error"] == false) {
	$proveedor = $resProveedor["data"];
} else {
	echo constant("PATHAPI") . "v1/public/getAfiliado/" . $idProveedor;
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="keywords" content="restaurante, producto, comida, pedido">
    <meta name="description" content="Producto">
    <meta http-equiv="Content-Language" content="es">
    <meta name="robots" content="index">
    <meta name="googlebot-news" content="index">

	<title><?php echo ($item[0]["titulo"]); ?> - AQUPE</title>
	<link rel="shortcut icon" href="/assets/icon-logo.png" type="image/x-icon">
	
	<meta name="theme-color" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: light)" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#EC2A1A" />

	<meta property="og:title" content="Producto">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?php echo $_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"]; ?>">
	<meta property="og:image" content="https://www.aqupe.com/assets/aqupe-logo.png">
	<meta property="og:description" content="Descripción y detalle del producto">
	
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
	<script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/custom-snippet-item.css">
	<script>
    var viewport = document.querySelector("meta[name=viewport]");
    if (screen.width < 415) {
      viewport.setAttribute("content", "width=device-width, initial-scale=0.9");
    } 
  </script>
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
			<section class="productoThis" id="<?php echo ($item[0]["idProducto"]); ?>">
				<div class="image imgLiquidFill">
					<img class="" style="width: 100%; height: 100%; margin: 0 auto" src="<?php echo "https://www.aqupe.com/lib/images/product/".($item[0]["img"])?>" alt="">
				</div>
				<div class="ui form datos">
					<div class="row">
						<h2 id="producto-titleThis"><?php echo ($item[0]["titulo"]); ?></h2>
					</div>
					<div class="row">
						<a href="<?php echo '/afiliado.php?id=' . $item[0]["idProveedor"] . '&afiliado=' . $item[0]["afiliado"]; ?>">
							<h4 style="color:#c5c5c5;text-decoratio: underline"><?php echo ($item[0]["afiliado"]); ?></h4>
						</a>
					</div>
					<div class="row">
						<p><b>Descripcion:</b> <?php echo $item[0]["descripcion"]; ?> </p><br>
					</div>
					<div class="row" style="display:flex; flex-wrap:row nowrap">
						<div class="column" style="width:150px"><b>Precio unitario s/.:</b> </div>
						<div class="column" style="width:80px" id="precioUnitarioThis"> <?php echo number_format($item[0]["precioUnitario"], 2); ?></div>

					</div>
					<div class="row">
						<label for=""><b>Cantidad</b></label>
						<button class="ui compact icon button btnRestarThis btnCantidad">
							<i class="minus icon"></i>
						</button>
						<div class="ui mini input" style="width: 2.3rem; text-align:center;">
							<input type="text" name="cantidadItem" id="cantidadItemThis" readonly value="1" min="1" max="20" placeholder="Buscar..." pattern="[0-9]" style="text-align: center !important;border-radius: 0px;padding: 0.6rem 0.3rem 0.5rem">
						</div>
						<button class="ui compact icon button btnSumarThis btnCantidad">
							<i class="plus icon"></i>
						</button>
						<!--<p><b>Cantidad:<b>  <?php echo 'S/. ' . $item[0]["precioUnitario"]; ?> </p><br>-->
					</div>
					<div class="row" style="display:flex; flex-wrap:row nowrap">
						<div class="column" style="width:150px"><b>Subtotal s/.:</b> </div>
						<div class="column" style="width:80px" id="subtotalThis"> <?php echo number_format($item[0]["precioUnitario"], 2); ?></div>

					</div>
					<div class="row">
						<b>Nota adicional:</b><br>
						<textarea maxlength="50" rows="2" id="adicionalThis" placeholder="caracteres maximos: 50"></textarea>
						</br>
					</div>
					<div class="row" style="display:flex;flex-flow:row nowrap; justify-content: space-around">
						<div class="ui olive button btnAgregarThis">
							Añadir<i class="right cart plus icon"></i>
						</div>
						<div class="ui red  button btnPagarThis">
							Pagar<i class="right check icon"></i>
						</div>
					</div>

				</div>
			</section>

			<section>
				<div class="ui link centered cards listItems">
					<?php

					foreach ($proveedor[0]["listaItems"] as $key => $item) {
						echo '<div class="card itemCard" id="' . $item['idProducto'] . '"><div class="image imgLiquidFill"><a class="link" href="/producto/' . $item['idProducto'] . '/' . $item["titulo"] . '"><img src="https://www.aqupe.com/lib/images/product/'.$item["img"].'"></a></div>
					<div class="content itemTitle"><div class="header">' . $item["titulo"] . '</div><div class="meta"><a href="' . constant("PATH") . 'afiliado.php?id=' . $item["idProveedor"] . '&afiliado=' . $item["afiliado"] . '">  ' . $item["afiliado"] . '</a></div></div>
					<div class="extra content"><span class=" right floated active">S/' . number_format($item['precioUnitario'], 2) . '</span><span><button class="mini ui olive active button btnAddCart" onClick="AddToCart('.$item['idProducto'].')"><i class="cart plus  icon"></i> Añadir </button>
					</span></div>
					</div>';
					}

					?>

				</div>
			</section>
		</content>
		<footer>
			<?php include_once("./views/footer.php"); ?>
			<?php include_once("views/item.php"); ?>
		</footer>
	</div>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>

	<script>
		$(document).ready(function() {
			$(".imgLiquidFill").imgLiquid();
		});
	</script>

	<script>
		function updQuant() {
			let price = $("#precioUnitarioThis").html();
			let quantity = $("#cantidadItemThis").val();
			let subtotal = parseFloat(price) * parseFloat(quantity);
			document.getElementById('subtotalThis').innerHTML = parseFloat(subtotal).toFixed(2);
		}
		$(document).ready(function() {
			$(".btnRestarThis").click(function() {
				let cantidad = $("#cantidadItemThis").val();
				//alert(cantidad);
				if (cantidad > 1) {
					cantidad = parseFloat(cantidad) - 1;
					$("#cantidadItemThis").val(cantidad);
				}
				updQuant();
			});
			$(".btnSumarThis").click(function() {
				let cantidad = $("#cantidadItemThis").val();
				if (cantidad <= 19) {
					cantidad = parseInt(cantidad) + parseInt(1);
					$("#cantidadItemThis").val(cantidad);
				}
				//alert(cantidad);
				updQuant();
			});
		})
	</script>

	<script>
		$(document).ready(function() {
			$(".btnAgregarThis").click(function() {
				const idItem = $(".productoThis").attr("id");
				const description = $("#producto-titleThis").html();
				const quantity = $("#cantidadItemThis").val();
				const price = $("#precioUnitarioThis").html();
				const subtotal = $("#subtotalThis").html();
				dataPost = {
					id: idItem,
					descripcion: description,
					cantidad: quantity,
					precioUnitario: price,
					total: subtotal
				};
				var jqxhr = $.ajax({
						type: "POST",
						url: "/views/formCart.php",
						data: dataPost,
						beforeSend: function(xhr) {
							var html = 'Añadir<i class="notched circle loading icon"></i>';
							$(".btnAgregarThis").html('Añadir <i class="notched circle loading icon"></i>');
						}
					})
					.done(function(res) {
						//console.log(dataPost);
						console.log(res); //alert(res);
						var dataRes = JSON.parse(res);
						if (dataRes["error"] === false) {
							if (dataRes["message"] == 'success, new') document.cookie = "idSession=" + dataRes["idSession"] + '; max-age=80600';
							var html = 'Añadir <i class="check icon"></i>';
							$(".btnAgregarThis").html(html);

						} else {
							alert("No se pudo agregar, " + dataRes["message"]);
						}
						UpdateOrderTemp();
					})

					.fail(function() {
						alert("error");
					})


			});
		})
	</script>
	<script>
		$(document).ready(function() {
			$(".btnPagarThis").click(function() {
				const idItem = $(".productoThis").attr("id");
				const description = $(".producto-titleThis").html();
				const quantity = $("#cantidadItemThis").val();
				const price = $("#precioUnitarioThis").html();
				const subtotal = $("#subtotalThis").html();
				dataPost = {
					id: idItem,
					descripcion: description,
					cantidad: quantity,
					precioUnitario: price,
					total: subtotal
				};
				var jqxhr = $.ajax({
						type: "POST",
						url: "/views/formCart.php",
						data: dataPost,
						beforeSend: function(xhr) {
							var html = 'Anadir<i class="notched circle loading icon"></i>';
							$(".btnPagarThis").html('Añadir <i class="notched circle loading icon"></i>');
						}
					})
					.done(function(res) {
						console.log(dataPost);
						console.log(res); //alert(res);
						var dataRes = JSON.parse(res);
						if (dataRes["error"] === false) {
							UpdateOrderTemp();
							if (dataRes["message"] == 'success, new') document.cookie = "idSession=" + dataRes["idSession"] + '; max-age=80600';
							var html = 'Añadir <i class="check icon"></i>';
							$(".btnAgregarThis").html(html);

							window.location.href = "/carrito.php";
						} else {
							alert("No se pudo agregar," + dataRes["message"]);
						}
						UpdateOrderTemp();
					})


					.fail(function() {
						alert("error");
					})

			});
		})
	</script>
</body>

</html>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
include("config/setting.php");
$idProveedor = trim($_GET["id"]);
$resProveedor = json_decode(file_get_contents(constant("PATHAPI") . "v1/public/getAfiliado/" . $idProveedor), true);
$resProveedorDir = json_decode(file_get_contents(constant("PATHAPI") . "v1/afiliado/direccion/" . $idProveedor), true);
//print_r($resProveedorDir);
$afiliado;
if (isset($resProveedor["error"]) && $resProveedor["error"] == false) {
	$afiliado = $resProveedor["data"];
} else {
	echo constant("PATHAPI") . "v1/public/getAfiliado/" . $idProveedor;
}

?>
<!DOCTYPE html>
<html lang="es-PE">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="keywords" content="afiliados, comidas, informacion,  confianza, rapido">
	<meta name="description" content="Afiliados, <?php echo $afiliado[0]["nombreComercial"]; ?>">
	<meta http-equiv="Content-Language" content="es">
	<meta name="robots" content="index">
	<meta name="googlebot-news" content="index">
	
	<meta name="theme-color" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: light)" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#EC2A1A" />

	<script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<link rel="shortcut icon" href="<?php echo constant("PATH"); ?>assets/icon-logo.png" type="image/x-icon">

	<meta property="og:title" content="Afiliados">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?php echo $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]; ?>">
	<meta property="og:image" content="https://www.aqupe.com/assets/aqupe-logo.png">
	<meta property="og:description" content="Empresas, comercios y negocios afiliados">

	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/custom-page-joined.css">
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/tiny-slider.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/carousel.css">
	
	<title><?php echo ($afiliado[0]["nombreComercial"]); ?> - AQUPE</title>
	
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
			<div class="joined">
				<div class="container wrapper">
					<section class="centered" style="display: flex; justify-content:center; flex-flow: column nowrap">
						<div class="afiliado imgLiquidFill">
							<img class="" style="position:absolute; width: 100%; height: auto; margin: 0 auto" src="<?php echo constant("PATH") . "data/image/afiliados/" . ($afiliado[0]["fondo"]); ?>" alt="">
							<div class="logoAfiliado imgLiquidFill">
								<img class="image imgLiquidFill" src="<?php echo constant("PATH") . "data/image/afiliados/" . ($afiliado[0]["img"]); ?>" alt="">
							</div>
							<div class="ui grid datosAfiliado">
								<div class="row">
									<center>
										<h3><?php echo ($afiliado[0]["nombreComercial"]); ?></h3>
									</center>
								</div>
								<div class="row">
									<h4><i class="map calendar alternate outline icon"></i>Horario de atencion: <?php echo ($afiliado[0]["horarioApertura"]); ?> - <?php echo ($afiliado[0]["horarioCierre"]); ?></h4>
								</div>
								<div class="row">
									<h4><i class="map marker alternate icon"></i>Direccion: <?php if (isset($resProveedorDir["data"][0]["direccion"])) echo ($resProveedorDir["data"][0]["direccion"]); ?></h4>
								</div>
							</div>
						</div>
						
					</section>
				</div>
				
               <?php
               $destacados = array_filter($afiliado[0]["listaItems"], function ($e) {
                  return $e['destacado'] == 1;
               });
               if (is_array($destacados) && count($destacados)>0) {
               ?>
               <section class="carrusel-container anchoLimitado p-1">
                  <h3 class="tituloCarrusel">Productos Destacados</h3>

                  <div class="carrusel-controls" id="" aria-label="Carousel Navigation" tabindex="0">
                     <button type="button" class="prev">
                     </button>
                     <button type="button" class="next">
                     </button>
                  </div>

                  <div id="" class="carrusel">
                     <?php
                     foreach ($destacados as $key => $item) {
                        echo '<div>';
                        echo '<div class="card itemCard" id="' . $item['idProducto'] . '">';
                           echo '<div class="image imgLiquidFill"><a class="link" href="/producto/'.$item['idProducto'].'/'.$item["titulo"] . '"><img src="' . constant("PATH") . 'data/image/' . $item["img"] . '"></a></div>';
                           echo '<div class="text-bold"><div class="card-title">' . $item["titulo"] . '</div><div class="card-subtitle"><a href="' . constant("PATH") . 'afiliado.php?id=' . $item["idProveedor"] . '">  ' . $item["afiliado"] . '</a></div></div>';
                           echo '<div class="spaced-between">';
                              echo '<b>S/' . number_format($item['precioUnitario'], 2) . '</b>';
                              echo '<button class="mini ui olive active button btnAddCart" onClick="AddToCart('.$item['idProducto'] . ')"><i class="cart plus  icon"></i> Añadir </button>';
                           echo '</div>';
                        echo '</div>';
                        echo '</div>';
                     }
                     ?>
                  </div>
               </section>
               <?php } ?>
    
                <section>
                    <h3 class="tituloCarrusel ">Todos sus productos</h3>
				    <div class="ui link centered cards listItems">
							<?php

							foreach ($afiliado[0]["listaItems"] as $key => $item) {
							    echo '<div>';
                                echo '<div class="card itemCard" id="' . $item['idProducto'] . '">';
                                   echo '<div class="image imgLiquidFill"><a class="link" href="/producto/'.$item['idProducto'].'/'.$item["titulo"] . '"><img src="' . constant("PATH") . 'data/image/' . $item["img"] . '"></a></div>';
                                   echo '<div class="text-bold"><div class="card-title">' . $item["titulo"] . '</div><div class="card-subtitle"><a href="' . constant("PATH") . 'afiliado.php?id=' . $item["idProveedor"] . '">  ' . $item["afiliado"] . '</a></div></div>';
                                   echo '<div class="spaced-between">';
                                      echo '<b>S/' . number_format($item['precioUnitario'], 2) . '</b>';
                                      echo '<button class="mini ui olive active button btnAddCart" onClick="AddToCart('.$item['idProducto'] . ')"><i class="cart plus  icon"></i> Añadir </button>';
                                   echo '</div>';
                                echo '</div>';
                                echo '</div>';
                        /*
								echo '<div class="card itemCard" id="' . $item['idProducto'] . '">
								    <div class="image imgLiquidFill">
								        <a class="link" href="/producto/' . $item['idProducto'] . '/' . $item["titulo"] . '"><img src="' . constant("PATH") . 'data/image/' . $item["img"] . '"></a>
								    </div>
    								<div class="content itemTitle">
    								    <div class="header">' . $item["titulo"] . '</div>
    								    <div class="meta"><a href="' . constant("PATH") . 'afiliado.php?id=' . $item["idProveedor"] . '">  ' . $item["afiliado"] . '</a></div>
    								</div>
    								<div class="extra content">
    								    <span class=" right floated active">S/' . number_format($item['precioUnitario'], 2) . '</span>
    								    <span><button class="mini ui olive active button btnAddCart" onClick="AddToCart(' . $item['idProducto'] . ')"><i class="cart plus  icon"></i> Añadir </button></span>
    								</div>
								</div>';*/
							}
							?>
				    </div>
				</section>
			</div>
		</content>

		<footer>
			<?php include_once("./views/footer.php"); ?>
			<?php include_once("./views/item.php"); ?>
		</footer>
	</div>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
	
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.2/min/tiny-slider.js"></script>
    <script type="text/javascript" src="<?php echo PATH; ?>public/js/launchTinySlider.js"></script>
    <script>
        if (document.querySelectorAll('.carrusel-container')) {
           launchCarrusel('.carrusel-container');
        }
    </script>
</body>

</html>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
include("config/setting.php");
//$idProducto = trim($_GET["id"]);
//$producto = trim($_GET["producto"]);
//$resProveedor = json_decode(file_get_contents(constant("PATHAPI")."v1/public/getAfiliado/1"),true);
//$resItem = json_decode(file_get_contents(constant("PATHAPI")."v1/public/getItemDetalle/".$idProducto),true);
//$item = $resItem['data'];
//$resProveedorDir = json_decode(file_get_contents(constant("PATHAPI")."v1/afiliado/direccion/".$idProveedor),true);
//print_r($resProveedorDir);
/*$proveedor = "";
    if($resProveedor["error"] == false){
        $proveedor = $resProveedor["data"];
    }else{
        echo constant("PATHAPI")."v1/public/getAfiliado/".$idProveedor;
    }*/

?>
<!DOCTYPE html>
<html lang="es-PE">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="keywords" content="información, preguntas, comunes, frecuentes">
	<meta name="description" content="Preguntas frecuentes">
	<meta http-equiv="Content-Language" content="es">
	<meta name="robots" content="index">
	<meta name="googlebot-news" content="index">

	<script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

	<meta property="og:title" content="Preguntas frecuentes">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?php echo $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]; ?>">
	<meta property="og:image" content="https://www.aqupe.com/assets/aqupe-logo.png">
	<meta property="og:description" content="Preguntas frecuentes sobre la aplicación web o sobre los pedidos.">

	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
	<link rel="stylesheet" type="text/css" href="public/css/custom-page-frequent-questions.css">
	<title>Preguntas frecuentes - AQUPE</title>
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
			<div class="frequent-questions">
				<div class="container wrapper">
					<section class="list">
						<div class="ui styled accordion preguntas-frecuentes">
							<h2 style="color:#f50101">Preguntas frecuentes</h2>
							<div class="title active">
								<i class="dropdown icon"></i>
								¿Qué métodos de pago son aceptados?
							</div>
							<div class="content active">
								<p class="transition visible" style="display: block !important;">Aceptamos todas las tarjetas de crédito y débito. Yape, plin. <br> Ahora solo estamos aceptando Yape y contra entrega</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿De cuánto es el cargo por servicio de AQUPE?
							</div>
							<div class="content">
								<p>El cargo por servicio se mostrará al realizar el pago final de tu pedido; estos cargos varían entre 5% y 10%, dependiendo del restaurante o establecimiento en donde realices tu pedido.</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿Cuándo llegará mi pedido y cuáles son los horarios de entrega?
							</div>
							<div class="content">
								<p>El horario lo eliges tú, puede ser desde 30 minutos hasta 1 hora en alimentos, en otros productos desde 30 minutos hasta las siguientes 72 horas. Una vez que completes el pedido, al momento de pagar verás una lista con los horarios disponibles. Las alternativas de horarios de entrega dependen de la hora en que hagas el pedido, el tamaño, la demanda y otras variables. Solo te mostramos las opciones de entrega en las cuales podamos estar seguros de entregar tu pedido a tiempo.</p>
								<p>El tiempo de entrega varía dependiendo la distancia entre nuestros Afiliados y el domicilio de entrega, adicional a esto se debe considerar el tiempo de preparación en caso de que el producto lo necesite</p>
							</div>

							<div class="title">
								<i class="dropdown icon"></i>
								¿Qué es AQUPE?
							</div>
							<div class="content">
								<p>AQUPE es una forma rápida y conveniente de hacer tus compras sin moverte de donde sea que estés. Simplemente escoge tu RESTAURANTE o tienda favorita ya sea en nuestro sitio web o app, llena tu carrito, y deja que un repartidor recoja tu pedido y después los lleve donde tú quieras.</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿Tienes algún reclamo?
							</div>
							<div class="content">
								<p>Escríbenos al chat, envíanos un correo a info@aqupe.com, o llámanos a nuestro número de atención rápida</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿Qué restaurantes, tiendas y supermercados puedo encontrar en AQUPE?
							</div>
							<div class="content">
								<p>Actualmente puedes encontrarnos en Arequipa. constantemente estamos agregando nuevos Afiliados a la lista.</p>
								<p>Recuerda que puedes agregar más de una dirección de entrega; por ejemplo, tu casa, la oficina, la casa de tu mejor amigo.</p>
								<p>La forma más rápida de conocer los restaurantes, tiendas y supermercados que tienes a tu disposición, es agregando tu dirección de entrega en la web o app y te mostraremos cuáles son los locales mas cercanos.</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿Debería darle propina a mi Repartidor?
							</div>
							<div class="content">
								<p>Las propinas son voluntarias y siempre bien recibidas.</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿AQUPE incluye descuentos y promociones de las tiendas?
							</div>
							<div class="content">
								<p>En AQUPE aplicamos los descuentos y promociones que se muestran en los restaurantes o tiendas. Los precios que cobramos son los que publicamos. Sin embargo, siempre tenemos promociones con diferentes marcas, lo que significa que puedes ahorrar en tus productos favoritos.</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿Usarán mi teléfono para contactarme?
							</div>
							<div class="content">
								<p>Sí, tu Repartidor te llamará o contactará por el chat en caso de que no haya productos disponibles y tenga que ofrecerte reemplazos. También lo hará al momento de estar terminando de hacer tu pedido, para saber si quieres agregar algo más. En algunas ocasiones, también podría hacerlo en caso de necesitar información adicional para encontrar tu dirección.</p>
								<p>Si, Nuestro equipo te contactara vía telefónica o mediante mensajería instantánea, para informarte alguna noticia de tu pedido</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿Cómo cobramos tu pedido?
							</div>
							<div class="content">
								<p>Cobramos del total del valor de tu pedido. Por el medio de pago que elijas.</p>
								<p>Incluye el costo del producto y el costo de repartir.</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿Puedo pedir factura por mis pedidos?
							</div>
							<div class="content">
								<p>Por supuesto. En caso de que desees una factura, solo debes indicar tu RUC y Razón Social.</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿Qué hago si necesito un producto que no está disponible en AQUPE?
							</div>
							<div class="content">
								<p>Puedes escribirnos en la sección de comentarios de la Web o app; nos ayudarías a mejorar y mantener actualizados nuestros catálogos.</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿Puedo recibir mi pedido en una dirección distinta a la usual?
							</div>
							<div class="content">
								<p>¡Por supuesto! Puedes agregar diferentes direcciones de entrega a tu cuenta. El pedido será entregado a la dirección que escojas, solo asegúrate de verificar que la dirección es la correcta antes de confirmar tu pedido.</p>
							</div>

							<div class="title">
								<i class="dropdown icon"></i>
								¿Qué pasa si no puedo recibir mi pedido? ¿Puede recibirlo alguien más?
							</div>
							<div class="content">
								<p>No hay problema. Cuando confirmes tu pedido, indícanos en la sección "Instrucciones de entrega" o directo en el chat con tu Repartidor, el nombre de la persona que recibirá tu compra.</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿Qué hago si llegó algo mal en mi pedido?
							</div>
							<div class="content">
								<p>Puedes escribirnos a AQUPE.com y te ayudaremos a buscar la mejor solución. También puedes contactarte con nosotros a través de nuestra app, en la sección 'Ayuda' dentro de tu 'Cuenta'</p>
								<p>Puedes comunicarte con nosotros desde la página de contacto, teléfono o WhatsApp, desde ahí te ayudaremos a resolver los inconveniente que se tuviesen.</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿Cómo actualizo mi método de pago?
							</div>
							<div class="content">
								<p>Puedes tener más de un método de pago. Te pediremos que selecciones el que prefieras antes de confirmar tu pedido.</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿Cómo puedo saber el status de mi pedido?
							</div>
							<div class="content">
								<p>Cuando confirmes tu compra, te mandaremos un email con el título "Confirmación de tu pedido" en el cual puedes verificar la información de tu compra.</p>

								<p><b>Compra en proceso:</b>
									Puedes monitorear el status de tu pedido dentro de la app; puedes saber si el Repartidor asignado a tu pedido ya está en el restaurante o tienda, o camino a tu casa, o si ya llegó. También puedes monitorear en tiempo real el camino del repartidor a tu casa en el mapa de aqupe; solamente de clic en "Rastrear mi pedido".</p>

								<p><b>Pedidos entregados:</b>
									Puedes revisar el historial de tus pedido, en donde podrás calificar tu compra , Además desde la página o app, ingresando a ‘mi cuenta’ puedes visualizar el estado de tus pedidos en tiempo real</p>
							</div>
							<div class="title">
								<i class="dropdown icon"></i>
								¿Cómo funciona la entrega de bebidas alcohólicas y/o cigarros?
							</div>
							<div class="content">
								<p>Para que podamos entregar un pedido que incluya bebidas alcohólicas y/o cigarros, una persona mayor de edad debe estar presente cuando el delivery llegue.</p>
							</div>

						</div>
					</section>
				</div>
			</div>
		</content>
		<footer>
			<?php include_once("./views/footer.php"); ?>
			<?php //include_once("./views/item.php"); 
			?>
		</footer>
	</div>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
	<script type="text/javascript">
		$('.preguntas-frecuentes').accordion();
	</script>
</body>

</html>
<?php
if (!isset($_SESSION)) {
	session_start();
}

include('config/setting.php');
include('src/class/curl.php');
include('src/class/client.php');
include('src/class/mailer.php');
require './vendor/autoload.php';


if (isset($_POST['submit'])) {
	$recaptcha_secret = constant('reCAPTCHA_key');
	$recaptcha_response = ($_REQUEST['recaptcha_response']);
	$url = 'https://www.google.com/recaptcha/api/siteverify?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response;
	$curl = new newCurl();
	$responseGoogle = $curl->post($url, '', FALSE);
	//print_r($responseGoogle);

	//if($response["success"]==true){
	$header = array('Content-Type: application/x-www-form-urlencoded');
	//CLient::getUserIP();
	$request = $_REQUEST;
	$name = $_REQUEST["nombres"];

	unset($request["recaptcha_response"]);
	unset($request["submit"]);
	//$body = array("nombres"=> $_REQUEST["nombres"],"apellidos"=>$_REQUEST["apellidos"],"numeroDocumento"=>$_REQUEST["numeroDocumento"],"tipoDocumento"=>$_REQUEST["tipoDocumento"],"email"=>$_REQUEST["email"],"celular"=>$_REQUEST["celular"],"password"=>$_REQUEST["password"]);
	//$curl = new newCurl();
	$response = $curl->curlPost(constant("PATHAPI") . 'v1/usuarios/nuevo', $header, $request);
	//var_dump($response);
	if (!$response["error"]) {
		$code = $response["data"]["codigo_verif"];
		$name = $response["data"]["nombres"];
		$to = $response["data"]["usuario"];
		$token = $response["token"];
		return header("location: confirmacion.usuario.php?success=true&token=" . $response["token"] . '&usuario=' . $to);
	} else {
		//print_r($response);
		//echo "-------------------------------------------------------<br>";
		//print_r($request);
		return header("location: registrarse.php?res=Error al registar usuario <br> Recuerde que el correo electronico y el numero de celular no deben estar registrados con anterioridad");
	}
}


?>

<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="keywords" content="pedidos, solicitud, formularios, rapidez, registro, correo, beneficio">
	<meta name="description" content="Registro">
	<meta http-equiv="Content-Language" content="es">
	<meta name="robots" content="index">
	<meta name="googlebot-news" content="index">

	<script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">
	
	<meta name="theme-color" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: light)" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#EC2A1A" />

	<meta property="og:title" content="Registro">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?php echo $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]; ?>">
	<meta property="og:image" content="https://www.aqupe.com/assets/aqupe-logo.png">
	<meta property="og:description" content="Registro de usuario">

	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
	<link rel="stylesheet" type="text/css" href="/public/css/custom-page-sign-in.css">
	<title>Registrarse</title>
</head>

<body>
	<?php
	include_once("views/menuLateral.php");
	?>
	<div class="pusher">
		<?php if (isset($_GET["res"])) echo '<div id="respuesta" class="respuesta">' . "<i>" . $_GET["res"] . "</i></div>"; ?>
		<header>
			<?php
			include_once("views/header.php");
			?>
		</header>
		<content>
			<div class="sign-in">
				<div class="container wrapper">
					<section class="formLogin">
						<div class="formulario column centered">
							<h2>Registro de usuario</h2><br>
							<form id="formUsuarioNuevo" class="ui form centered" method="POST" action="registrarse.php">
								<div class="field">
									<div class="two fields">
										<div class="required field">
											<label>Nombres</label>
											<input type="text" name="nombres" id="nombres" placeholder="Nombre Completo" required pattern="<?php echo constant("letrasEspacioES") . '{50}'; ?>">
										</div>
										<div class="required field">
											<label>Apellidos</label>
											<input type="text" name="apellidos" placeholder="Apellidos Completo" required pattern="<?php echo constant("letrasEspacioES") . '{50}'; ?>">
										</div>
									</div>
								</div>
								<div class="field">
									<div class="two fields">
										<div class="six wide field">
											<label>Tipo Documento</label>
											<div class="ui selection dropdown field" style="min-width:10rem; margin-right:1rem; border-radius: 20px !important;">
												<input type="hidden" name="tipoDocumento">
												<i class="dropdown icon"></i>
												<div class="default text">Tipo</div>
												<div class="menu">
													<div class="item" data-value="1">DNI</div>
													<div class="item" data-value="0">Carnet</div>
												</div>
											</div>
										</div>
										<div class="required ten wide field">
											<label>Numero Documento</label>
											<input type="number" placeholder="Numero documento" name="numeroDocumento" step="1" minlength="8" maxlength="12">
										</div>
									</div>
								</div>
								<div class="required field">
									<label>Email</label>
									<input type="email" name="email" id="email" placeholder="Email" required pattern="[A-Za-z0-9._%+-]{3,}@[A-Za-z0-9.-]+\.[A-Za-z]{1,4}$">
								</div>
								<div class="required field">
									<label>Celular</label>
									<div class="ui left labeled input">
										<div class="ui dropdown label" style="border-top-left-radius: 20px !important;border-bottom-left-radius: 20px !important;">

											<div class="text">+51</div>
											<i class="dropdown icon"></i>
											<div class="menu">
												<div class="item">+51</div>
											</div>
										</div>
										<input type="text" name="celular" id="celular" required placeholder="Celular" pattern="[9]{1}[0-9]{8}" style="border-bottom-left-radius:0px !important; border-top-left-radius: 0px !important;">
									</div>
								</div>

								<div class="required field">
									<label>Contraseña</label>
									<input type="password" placeholder="Contraseña" name="password" id="password" minlength="5" required>
								</div>
								<div class="required field">
									<label>Repita Contraseña</label>
									<input type="password" placeholder="Repita contraseña" name="pass2" id="pass2" required><i id="infoPass" style="color:red;"></i>
								</div>
								<br>
								<div class="ui grid centered field">
									<input type="submit" class="ui red button" value="Registarse" name="submit">
									<!-- <button class="ui red button">Registarse</button>	 -->
									<input type="hidden" name="recaptcha_response" id="recaptchaResponse">
								</div>
							</form>
							<?php if (isset($_GET["message"])) echo '<i style="color:red; text-align: left;">' . $_GET["message"] . "</i>"; ?>
							<i></i>
							<br>
							<p>¿Olvidaste la contraseña? <a href="<?php echo constant("PATH"); ?>recuperar.cuenta.php">recuperala aquí</a></p><br>
							<button class="ui inverted green button ">Iniciar sesión</button>
						</div>
					</section>
				</div>
			</div>
		</content>
		<footer>
			<?php include_once("./views/footer.php"); ?>
		</footer>
	</div>

	<script src='https://www.google.com/recaptcha/api.js?render=6LflCaUdAAAAABKzhLq68ph4_IsQ7X9CZc94fmXS'> </script>
	<!--<script src='https://www.google.com/recaptcha/api.js?render=6LduUz4dAAAAAGy7amr95XCaQX0VBu1mIRr3LnNy'> </script>-->
	<script>
		grecaptcha.ready(function() {
			grecaptcha.execute('6LduUz4dAAAAAGy7amr95XCaQX0VBu1mIRr3LnNy', {
					action: 'formulario'
				})
				.then(function(token) {
					var recaptchaResponse = document.getElementById('recaptchaResponse');
					recaptchaResponse.value = token;
				});
		});
	</script>
	<script>
		let pass2 = document.getElementById("pass2");
		let pass = document.getElementById("password");
		pass2.addEventListener("blur", function(event) {
			if (pass.value != pass2.value) {
				document.getElementById('infoPass').innerHTML = "Las contraseñas no coinciden";
				pass2.style.border = "solid 1px red";
				pass2.value = '';

			} else {
				document.getElementById('infoPass').innerHTML = '';
				pass2.style.border = "solid 1px #c1c1c1";
			}
		}, true);
	</script>
</body>

</html>
<?php
if (!isset($_SESSION)) {
	session_start();
}

include('config/setting.php');
include('src/class/curl.php');
include('src/class/client.php');

require './vendor/autoload.php';


if (isset($_POST['submit'])) {
	//var_dump($_POST);
	$curl = new newCurl();

	//if($response["success"]==true){
	$header = array('Content-Type: application/x-www-form-urlencoded');
	//CLient::getUserIP();
	$request = $_REQUEST;

	unset($request["submit"]);
	unset($request["token"]);
	//$body = array("nombres"=> $_REQUEST["nombres"],"apellidos"=>$_REQUEST["apellidos"],"numeroDocumento"=>$_REQUEST["numeroDocumento"],"tipoDocumento"=>$_REQUEST["tipoDocumento"],"email"=>$_REQUEST["email"],"celular"=>$_REQUEST["celular"],"password"=>$_REQUEST["password"]);
	//$curl = new newCurl();
	$uri = constant("PATHAPI") . 'v1/usuarios/recuperar-clave/' . $_POST['token'];
	$response = $curl->curlPost($uri, $header, $request);
	//var_dump($response);
	if ($response["error"] === false) {
		return header("location: login.php");
	} else {
		return header("location: recuperar-clave.php?res=" . $response["message"]);
	}
}


?>

<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Recuperar contraseña</title>
	<script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">

	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>

	<style>
		.formLogin {
			width: 100%;
			padding: 1rem !important;
			display: flex;
			flex-direction: column;
			justify-content: center;
			align-content: space-between;
		}

		.formulario {
			background-color: #fff;
			margin: 0 auto;
			min-width: 28.3rem !important;
			width: 40rem !important;
			border-radius: 0.3rem;
			padding: 1.3rem;
			display: flex;
			flex-direction: column;
			justify-content: center;
		}
	</style>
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
			<section class="formLogin">
				<div class="formulario column centered">

					<h2>Recuperar cuenta</h2>
					<img src="public/img/recuperar clave.png" width="60px" alt="">
					<h3>Cambiar contraseña</h3><br>
					<form id="formUsuarioNuevo" class="ui form centered" method="POST" action="recuperar-clave.php">
						<div class="required field">
							<label>Contraseña</label>
							<input type="hidden" name="token" value="<?php if (isset($_GET['token'])) echo $_GET['token']; ?>">
							<input type="password" placeholder="Contraseña" name="password" id="password" minlength="5" required>
						</div>
						<div class="required field">
							<label>Repita Contraseña</label>
							<input type="password" placeholder="Repita contraseña" name="pass2" id="pass2" required><i id="infoPass" style="color:red;"></i>
						</div>
						<br>
						<div class="ui grid centered field">
							<?php if (isset($_GET['token'])) { ?>
								<input type="submit" class="ui red button" value="Cambiar contraseña" name="submit">
								<!-- <button class="ui red button">Registarse</button>	 -->
							<?php } ?>
						</div>
					</form>
					<?php if (isset($_GET["message"])) echo '<i style="color:red; text-align: left;">' . $_GET["message"] . "</i>"; ?>
					<i></i>
					<br>
				</div>
			</section>
		</content>

		<footer>
			<?php include_once("./views/footer.php"); ?>
		</footer>
	</div>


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
	<script type="text/javascript">
		function menu() {
			$('#menuSidebar').sidebar('setting', 'transition', 'push')
				.sidebar('toggle');
		}
	</script>
</body>

</html>
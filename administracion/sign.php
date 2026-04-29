<?php 
if (!isset($_SESSION)) {
	session_start();
}

include("../config/setting.php");
if(isset($_POST["login"])){
		$curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => constant("PATHAPI").'v1/admin/login',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'{
                "afiliado" : "'.$_POST["numeroDocumento"].'",
                "email" : "'.$_POST["usuario"].'",
                "password" : "'.$_POST["password"].'",
                "server" : "'.$_SERVER["SERVER_NAME"].'"
            }',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
        ));
        $response = curl_exec($curl);
        //var_dump($responde);
        curl_close($curl);
		$dataRes = json_decode($response,true);
		if ($dataRes["error"] === false && $dataRes["message"] === 'logged'){
			$data = $dataRes["data"];
			$_SESSION["adminToken"] = $dataRes["token"];
			$_SESSION["adminRol"] = $data[0]["idTipoUsuario"];
			$_SESSION["adminData"] = $data;
			$_SESSION["adminState"] = true;
			header("location: index.php");
		}else{
			header('location: sign.php?res="Error, verique los datos."');
		}
}


?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Inicio sesion - Area de administracion</title>
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH");?>public/semantic/semantic.min.css">
	<link rel="stylesheet" href="./public/style.css">
	<style>
	body{background-color: #ebebeb;}
		input, button{border-radius: 20px !important;}
	.contentSign{display: flex;align-items: center;justify-content: center;width:100%;height:100%}
	.sign{ width: 35rem; height: 35rem;  display: flex; flex-direction: row; border-radius: 5px; overflow: hidden;}/* display: flex; flex-flow: row nowrap; background-color:#fff ; width: 50em; height: 40rem; */
		.sign>div{width: 50%;padding: 1em; }
		
		.image{display: flex;align-items: center;justify-content: center;width:100%;height:100%;background-image: url("public/img/banner login.jpg"); background-repeat: no-repeat; position: relative;}
		.trans{background-color: rgba(0, 0, 0, 0.7); width: 100%; height: 100%; position: absolute;}
			.imageLogo{width: 200px; z-index: 10; }
		.formulario{background-color: silver; padding: 2rem;}
	</style>
</head>
<body>
	<div class="contentSign">
		<div  class="sign">
			<div class="image">
				<div class="trans"></div>
				<div class="imageLogo">
					<img style="width:100%" src="<?php echo constant("PATH");?>public/img/logo aqupe.png" alt="">
				</div>
			</div>
			<div class="formulario">
				<form action="sign.php" method="POST">
					<h3>Bienvenido. <br>Area de administracion</h3>
					<br>
					<h4>Iniciar sesión</h4>

					<div class="ui  form">
						<div class="field">
							<label for="usuario">Numero de documento</label>
							<div class="ui left icon input">
								<input type="text" name="numeroDocumento" id="numeroDocumento" placeholder="Numero de documento" autofocus  required>
								<i class="building icon"></i>
							</div>
						</div>
						<div class="field">
							<label for="usuario">Correo electronico</label>
							<div class="ui left icon input">
								<input type="email" name="usuario" id="usuario" placeholder="Usuario" required >
								<i class="user icon"></i>
							</div>
						</div>
						<div class="field">
							<label for="usuario">Contraseña</label>
							<div class="ui left icon input">
								<input type="password" name="password" id="password" required>
								<i class="lock icon"></i>
							</div>
						</div>
						<div class="field ui relaxed">
							<input type="submit" class="button ui red" value="Iniciar sesion" name="login">
							<a href="<?php echo constant("PATH");?>" class="ui  basic relaxed button ">Ir a AQUPE</a>
							
						</div>
						
					</div>
				</form>
			</div>
		</div>
	</div>
</body>
</html>